<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\FacultyMember;
use App\Models\FacultyQualification;
use App\Models\EmploymentHistory;
use App\Models\AcademicIdentifier;
use App\Models\ProfileRevision;
use App\Models\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ProfileApprovalService
{
    /**
     * Submit an update request with proposed revisions.
     */
    public function submitUpdateRequest(FacultyMember $faculty, array $proposedData, ?string $notes = null): ProfileUpdateRequest
    {
        return DB::transaction(function () use ($faculty, $proposedData, $notes) {
            $request = ProfileUpdateRequest::create([
                'faculty_member_id' => $faculty->id,
                'request_type' => 'profile_update',
                'status' => 'submitted',
                'submission_notes' => $notes,
                'submitted_at' => now(),
            ]);

            $originalData = [
                'first_name_ar' => $faculty->first_name_ar,
                'last_name_ar' => $faculty->last_name_ar,
                'first_name_en' => $faculty->first_name_en,
                'last_name_en' => $faculty->last_name_en,
                'title_ar' => $faculty->title_ar,
                'title_en' => $faculty->title_en,
                'gender' => $faculty->gender,
                'institutional_email' => $faculty->institutional_email,
                'phone_office' => $faculty->phone_office,
                'office_location' => $faculty->office_location,
                'sub_specialization_ar' => $faculty->sub_specialization_ar,
                'sub_specialization_en' => $faculty->sub_specialization_en,
                'biography_ar' => $faculty->biography_ar,
                'biography_en' => $faculty->biography_en,
                'photo_path' => $faculty->photo_path,
                'cv_path' => $faculty->cv_path,
                'department_id' => $faculty->department_id,
                'academic_rank_id' => $faculty->academic_rank_id,
                'specialization_id' => $faculty->specialization_id,
            ];

            ProfileRevision::create([
                'profile_update_request_id' => $request->id,
                'faculty_member_id' => $faculty->id,
                'section' => 'full',
                'proposed_data' => $proposedData,
                'original_data' => $originalData,
                'status' => 'pending',
            ]);

            $faculty->update(['profile_status' => 'under_review']);

            AuditLog::log('submit_for_review', $request, [
                'faculty_member_id' => $faculty->id,
                'notes' => $notes,
            ]);

            return $request;
        });
    }

    /**
     * Approve the update request and merge changes into the live faculty profile.
     */
    public function approveRequest(ProfileUpdateRequest $request, User $reviewer, ?string $notes = null): bool
    {
        return DB::transaction(function () use ($request, $reviewer, $notes) {
            $faculty = $request->facultyMember ?? \App\Models\FacultyMember::find($request->faculty_member_id);

            if (! $faculty) {
                throw new \RuntimeException('Faculty member record not found for this request.');
            }

            foreach ($request->revisions()->where('status', 'pending')->get() as $revision) {
                $data = $revision->proposed_data;

                // Apply allowed fields to live FacultyMember
                $allowedFields = [
                    'first_name_ar', 'last_name_ar', 'first_name_en', 'last_name_en',
                    'title_ar', 'title_en', 'gender', 'phone_office', 'office_location',
                    'sub_specialization_ar', 'sub_specialization_en', 'biography_ar', 'biography_en',
                    'department_id', 'academic_rank_id', 'specialization_id', 'employment_status_id',
                    'photo_path', 'cv_path'
                ];

                $fieldsToUpdate = array_intersect_key($data, array_flip($allowedFields));
                // Do not wipe out existing photo if the update request didn't provide a new photo
                if (array_key_exists('photo_path', $fieldsToUpdate) && empty($fieldsToUpdate['photo_path']) && !empty($faculty->photo_path)) {
                    unset($fieldsToUpdate['photo_path']);
                }
                // Do not wipe out existing CV if the update request didn't provide a new CV
                if (array_key_exists('cv_path', $fieldsToUpdate) && empty($fieldsToUpdate['cv_path']) && !empty($faculty->cv_path)) {
                    unset($fieldsToUpdate['cv_path']);
                }
                if (!empty($fieldsToUpdate)) {
                    $faculty->update($fieldsToUpdate);
                }

                $revision->update(['status' => 'applied']);
            }

            // Automatically verify any pending publications submitted by this faculty member
            $faculty->publications()->where('verification_status', 'pending')->update([
                'verification_status' => 'verified',
                'verified_at' => now(),
                'verified_by_user_id' => $reviewer->id,
            ]);

            // Automatically verify any unverified qualifications
            $faculty->qualifications()->where('is_verified', false)->update([
                'is_verified' => true,
            ]);

            // Automatically verify any unverified academic identifiers
            $faculty->academicIdentifiers()->where('is_verified', false)->update([
                'is_verified' => true,
                'verified_at' => now(),
                'verified_by_user_id' => $reviewer->id,
            ]);

            // Automatically verify any unverified research interests
            DB::table('faculty_research_interests')
                ->where('faculty_member_id', $faculty->id)
                ->where('is_verified', false)
                ->update([
                    'is_verified' => true,
                    'verified_at' => now(),
                    'verified_by_user_id' => $reviewer->id,
                ]);

            // Update faculty member status
            $completion = $faculty->calculateCompletionPercentage();
            $faculty->update([
                'profile_status' => 'published',
                'is_public' => true,
                'published_at' => now(),
                'completion_percentage' => $completion,
            ]);

            // Update request
            $request->update([
                'status' => 'approved',
                'reviewed_at' => now(),
                'read_at' => null,
                'reviewed_by_user_id' => $reviewer->id,
                'review_decision_notes' => $notes,
            ]);

            AuditLog::log('approve', $request, [
                'reviewer_id' => $reviewer->id,
                'notes' => $notes,
            ]);

            return true;
        });
    }

    /**
     * Reject the update request with a mandatory reason.
     */
    public function rejectRequest(ProfileUpdateRequest $request, User $reviewer, string $reason): bool
    {
        return DB::transaction(function () use ($request, $reviewer, $reason) {
            $faculty = $request->facultyMember;

            foreach ($request->revisions()->where('status', 'pending')->get() as $revision) {
                $revision->update(['status' => 'rejected']);
            }

            $request->update([
                'status' => 'rejected',
                'reviewed_at' => now(),
                'read_at' => null,
                'reviewed_by_user_id' => $reviewer->id,
                'review_decision_notes' => $reason,
            ]);

            $faculty->update(['profile_status' => 'rejected']);

            AuditLog::log('reject', $request, [
                'reviewer_id' => $reviewer->id,
                'reason' => $reason,
            ]);

            return true;
        });
    }
}
