<?php

namespace Database\Seeders;

use App\Models\ApprovalComment;
use App\Models\FacultyMember;
use App\Models\ProfileRevision;
use App\Models\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProfileApprovalWorkflowSeeder extends Seeder
{
    public function run(): void
    {
        $yassir = FacultyMember::where('slug', 'yassir-mohamed')->first();
        $deptManager = User::where('email', 'cs.head@fajr.edu.sd')->first();

        if (!$yassir) {
            return;
        }

        // Create a pending profile update request for Yassir
        $request = ProfileUpdateRequest::firstOrCreate(
            ['faculty_member_id' => $yassir->id, 'status' => 'submitted'],
            [
                'request_type' => 'profile_update',
                'submission_notes' => 'يرجى مراجعة وتحديث سيرتي الذاتية وإضافة المكتب وقسم الاتصالات.',
                'submitted_at' => now()->subDays(2),
            ]
        );

        ProfileRevision::firstOrCreate(
            ['profile_update_request_id' => $request->id],
            [
                'faculty_member_id' => $yassir->id,
                'section' => 'full',
                'proposed_data' => [
                    'phone_office' => '+249 183 123456 Ext 315',
                    'office_location' => 'Engineering Hall, Room 302',
                    'biography_ar' => 'د. ياسر محمد أحمد أستاذ مساعد بقسم الهندسة الكهربائية والإلكترونية بكلية الفجر للعلوم والتكنولوجيا. متخصص في شبكات الاستشعار اللاسلكية الذكية وتطبيقات إنترنت الأشياء في إدارة الطاقة والمدن الذكية.',
                    'biography_en' => 'Dr. Yassir Mohamed Ahmed is an Assistant Professor in the Department of Electrical & Electronic Engineering at Al Fajr College of Science and Technology. He specializes in smart wireless sensor networks and IoT applications in energy management.',
                ],
                'original_data' => [
                    'phone_office' => null,
                    'office_location' => null,
                    'biography_ar' => $yassir->biography_ar,
                    'biography_en' => $yassir->biography_en,
                ],
                'status' => 'pending',
            ]
        );

        if ($deptManager) {
            ApprovalComment::firstOrCreate(
                ['profile_update_request_id' => $request->id, 'user_id' => $deptManager->id],
                [
                    'comment' => 'تمت مراجعة البيانات الأولية، السيرة الذاتية متوافقة مع معايير الكلية.',
                    'is_internal' => true,
                ]
            );
        }
    }
}
