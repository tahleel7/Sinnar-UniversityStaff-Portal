<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\FacultyMember;
use App\Models\Publication;
use App\Models\PublicationAuthor;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PublicationService
{
    /**
     * Create a publication with author affiliations and duplicate checking.
     */
    public function createPublication(array $data, array $authors = [], ?User $creator = null): Publication
    {
        // Duplicate check via DOI if present
        if (!empty($data['doi'])) {
            $cleanDoi = trim($data['doi']);
            $existing = Publication::where('doi', $cleanDoi)->first();
            if ($existing) {
                throw ValidationException::withMessages([
                    'doi' => __('A publication with this DOI already exists in the portal.'),
                ]);
            }
        }

        return DB::transaction(function () use ($data, $authors, $creator) {
            $data['created_by_user_id'] = $creator?->id;
            $data['verification_status'] = 'verified';
            $data['verified_at'] = now();

            $publication = Publication::create($data);

            // Add Authors
            foreach ($authors as $index => $authorData) {
                PublicationAuthor::create([
                    'publication_id' => $publication->id,
                    'faculty_member_id' => $authorData['faculty_member_id'] ?? null,
                    'author_name_ar' => $authorData['author_name_ar'] ?? null,
                    'author_name_en' => $authorData['author_name_en'],
                    'author_order' => $authorData['author_order'] ?? ($index + 1),
                    'is_corresponding' => $authorData['is_corresponding'] ?? false,
                    'affiliation_ar' => $authorData['affiliation_ar'] ?? null,
                    'affiliation_en' => $authorData['affiliation_en'] ?? null,
                ]);
            }

            AuditLog::log('create', $publication, [
                'doi' => $publication->doi,
                'title_en' => $publication->title_en,
            ]);

            return $publication;
        });
    }

    /**
     * Verify or reject a publication by Research Administrator.
     */
    public function verifyPublication(Publication $publication, User $reviewer, bool $isVerified, ?string $notes = null): Publication
    {
        $status = $isVerified ? 'verified' : 'rejected';

        $publication->update([
            'verification_status' => $status,
            'verified_by_user_id' => $reviewer->id,
            'verified_at' => now(),
            'verification_notes' => $notes,
        ]);

        AuditLog::log('verify_publication', $publication, [
            'status' => $status,
            'reviewer_id' => $reviewer->id,
            'notes' => $notes,
        ]);

        return $publication;
    }
}
