<?php

namespace Database\Seeders;

use App\Models\AcademicIdentifier;
use App\Models\AcademicRank;
use App\Models\Degree;
use App\Models\Department;
use App\Models\EmploymentHistory;
use App\Models\EmploymentStatus;
use App\Models\FacultyMember;
use App\Models\FacultyQualification;
use App\Models\ResearchInterest;
use App\Models\Role;
use App\Models\Specialization;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserAndFacultySeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::where('name', 'super_admin')->first();
        $affairsRole = Role::where('name', 'faculty_affairs')->first();
        $deptManagerRole = Role::where('name', 'department_manager')->first();
        $researchRole = Role::where('name', 'research_admin')->first();
        $facultyRole = Role::where('name', 'faculty_member')->first();

        // 1. Super Admin
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@fajr.edu.sd'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password'),
                'phone' => '+249912345678',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->roles()->syncWithoutDetaching([$superAdminRole->id]);

        // 2. Faculty Affairs Admin
        $affairsUser = User::firstOrCreate(
            ['email' => 'affairs@fajr.edu.sd'],
            [
                'name' => 'Faculty Affairs Office',
                'password' => Hash::make('password'),
                'phone' => '+249912345679',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $affairsUser->roles()->syncWithoutDetaching([$affairsRole->id]);

        // 3. Department Manager (CSIT)
        $deptManagerUser = User::firstOrCreate(
            ['email' => 'cs.head@fajr.edu.sd'],
            [
                'name' => 'Dr. Khalid Ibrahim (CS Head)',
                'password' => Hash::make('password'),
                'phone' => '+249912345680',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $deptManagerUser->roles()->syncWithoutDetaching([$deptManagerRole->id, $facultyRole->id]);

        $csDept = Department::where('code', 'CSIT')->first();
        if ($csDept) {
            $csDept->update(['manager_user_id' => $deptManagerUser->id]);
        }

        // 4. Research Administrator
        $researchUser = User::firstOrCreate(
            ['email' => 'research@fajr.edu.sd'],
            [
                'name' => 'Scientific Research Deanship',
                'password' => Hash::make('password'),
                'phone' => '+249912345681',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $researchUser->roles()->syncWithoutDetaching([$researchRole->id]);

        // 5. Faculty Member 1: Dr. Tarig Omer (CSIT)
        $tarigUser = User::firstOrCreate(
            ['email' => 'tarig.omer@fajr.edu.sd'],
            [
                'name' => 'Dr. Tarig Omer',
                'password' => Hash::make('password'),
                'phone' => '+249912345682',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $tarigUser->roles()->syncWithoutDetaching([$facultyRole->id]);

        $asstProf = AcademicRank::where('slug', 'assistant-professor')->first();
        $assocProf = AcademicRank::where('slug', 'associate-professor')->first();
        $lecturer = AcademicRank::where('slug', 'lecturer')->first();
        $fullTime = EmploymentStatus::where('code', 'full_time')->first();
        $csSpec = Specialization::where('department_id', $csDept->id)->first();
        $phd = Degree::where('level', 4)->first();
        $msc = Degree::where('level', 3)->first();
        $bsc = Degree::where('level', 1)->first();

        $tarig = FacultyMember::firstOrCreate(
            ['user_id' => $tarigUser->id],
            [
                'department_id' => $csDept->id,
                'academic_rank_id' => $asstProf->id,
                'specialization_id' => $csSpec?->id,
                'employment_status_id' => $fullTime->id,
                'first_name_ar' => 'طارق',
                'last_name_ar' => 'عمر إبراهيم',
                'first_name_en' => 'Tarig',
                'last_name_en' => 'Omer Ibrahim',
                'slug' => 'tarig-omer',
                'title_ar' => 'د.',
                'title_en' => 'Dr.',
                'gender' => 'male',
                'institutional_email' => 'tarig.omer@fajr.edu.sd',
                'phone_office' => '+249 183 123456 Ext 104',
                'office_location' => 'Building B, 2nd Floor, Room 204',
                'sub_specialization_ar' => 'الحوسبة الموزعة ونظم الذكاء الاصطناعي التطبيقي',
                'sub_specialization_en' => 'Distributed Computing & Applied AI Systems',
                'biography_ar' => 'د. طارق عمر أستاذ مساعد في قسم علوم الحاسوب وتقنية المعلومات بكلية الفجر للعلوم والتكنولوجيا. حاصل على درجة الدكتوراه في هندسة البرمجيات والنظم الموزعة. تشمل اهتماماته البحثية تحليل النظم الذكية، التعلم الآلي، وأمن المنظومات السحابية.',
                'biography_en' => 'Dr. Tarig Omer is an Assistant Professor in the Department of Computer Science & IT at Al Fajr College of Science and Technology. He holds a Ph.D. in Software Engineering and Distributed Systems. His research focuses on applied machine learning, distributed computing, and cloud architectures.',
                'profile_status' => 'published',
                'is_public' => true,
                'published_at' => now()->subMonths(3),
                'completion_percentage' => 95,
            ]
        );

        // Qualifications for Tarig
        FacultyQualification::firstOrCreate(
            ['faculty_member_id' => $tarig->id, 'graduation_year' => 2021],
            [
                'degree_id' => $phd->id,
                'specialization_ar' => 'هندسة البرمجيات والنظم الموزعة',
                'specialization_en' => 'Software Engineering & Distributed Systems',
                'university_ar' => 'جامعة الخرطوم',
                'university_en' => 'University of Khartoum',
                'country_ar' => 'السودان',
                'country_en' => 'Sudan',
                'is_verified' => true,
            ]
        );

        FacultyQualification::firstOrCreate(
            ['faculty_member_id' => $tarig->id, 'graduation_year' => 2016],
            [
                'degree_id' => $msc->id,
                'specialization_ar' => 'علوم الحاسوب',
                'specialization_en' => 'Computer Science',
                'university_ar' => 'جامعة السودان للعلوم والتكنولوجيا',
                'university_en' => 'Sudan University of Science and Technology',
                'country_ar' => 'السودان',
                'country_en' => 'Sudan',
                'is_verified' => true,
            ]
        );

        // Employment History for Tarig
        EmploymentHistory::firstOrCreate(
            ['faculty_member_id' => $tarig->id, 'institution_en' => 'Al Fajr College of Science and Technology'],
            [
                'institution_ar' => 'كلية الفجر للعلوم والتكنولوجيا',
                'position_ar' => 'أستاذ مساعد',
                'position_en' => 'Assistant Professor',
                'department_ar' => 'قسم علوم الحاسوب وتقنية المعلومات',
                'department_en' => 'Department of CS & IT',
                'start_date' => '2021-09-01',
                'is_current' => true,
                'description_ar' => 'تدريس مقررات هندسة البرمجيات وهياكل البيانات والإشراف على مشاريع التخرج والبحوث.',
                'description_en' => 'Teaching software engineering courses and supervising undergraduate capstone research.',
            ]
        );

        // Academic Identifiers for Tarig
        AcademicIdentifier::firstOrCreate(
            ['faculty_member_id' => $tarig->id, 'identifier_type' => 'orcid'],
            [
                'identifier_value' => '0000-0002-1825-0097',
                'url' => 'https://orcid.org/0000-0002-1825-0097',
                'is_verified' => true,
                'verified_by_user_id' => $researchUser->id,
                'verified_at' => now(),
            ]
        );

        AcademicIdentifier::firstOrCreate(
            ['faculty_member_id' => $tarig->id, 'identifier_type' => 'google_scholar'],
            [
                'identifier_value' => 'user=tarig_omer_fajr',
                'url' => 'https://scholar.google.com/citations?user=sample_tarig',
                'is_verified' => true,
                'verified_by_user_id' => $researchUser->id,
                'verified_at' => now(),
            ]
        );

        AcademicIdentifier::firstOrCreate(
            ['faculty_member_id' => $tarig->id, 'identifier_type' => 'scopus'],
            [
                'identifier_value' => '57193245600',
                'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57193245600',
                'is_verified' => true,
                'verified_by_user_id' => $researchUser->id,
                'verified_at' => now(),
            ]
        );

        // Research Interests for Tarig
        $aiInterest = ResearchInterest::firstOrCreate(
            ['slug' => 'artificial-intelligence'],
            ['name_ar' => 'الذكاء الاصطناعي', 'name_en' => 'Artificial Intelligence']
        );
        $seInterest = ResearchInterest::firstOrCreate(
            ['slug' => 'software-engineering'],
            ['name_ar' => 'هندسة البرمجيات', 'name_en' => 'Software Engineering']
        );
        $distInterest = ResearchInterest::firstOrCreate(
            ['slug' => 'cloud-distributed-systems'],
            ['name_ar' => 'الأنظمة الموزعة والسحابية', 'name_en' => 'Distributed and Cloud Systems']
        );

        $tarig->researchInterests()->syncWithoutDetaching([$aiInterest->id, $seInterest->id, $distInterest->id]);

        // 6. Faculty Member 2: Dr. Fatima Al-Zahra (MLS)
        $fatimaUser = User::firstOrCreate(
            ['email' => 'fatima.hassan@fajr.edu.sd'],
            [
                'name' => 'Dr. Fatima Al-Zahra Hassan',
                'password' => Hash::make('password'),
                'phone' => '+249912345683',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $fatimaUser->roles()->syncWithoutDetaching([$facultyRole->id]);

        $mlsDept = Department::where('code', 'MLS')->first();
        $mlsSpec = Specialization::where('department_id', $mlsDept->id)->first();

        $fatima = FacultyMember::firstOrCreate(
            ['user_id' => $fatimaUser->id],
            [
                'department_id' => $mlsDept->id,
                'academic_rank_id' => $assocProf->id,
                'specialization_id' => $mlsSpec?->id,
                'employment_status_id' => $fullTime->id,
                'first_name_ar' => 'فاطمة الزهراء',
                'last_name_ar' => 'حسن مصطفى',
                'first_name_en' => 'Fatima Al-Zahra',
                'last_name_en' => 'Hassan Mustafa',
                'slug' => 'fatima-al-zahra',
                'title_ar' => 'د.',
                'title_en' => 'Dr.',
                'gender' => 'female',
                'institutional_email' => 'fatima.hassan@fajr.edu.sd',
                'phone_office' => '+249 183 123456 Ext 210',
                'office_location' => 'Medical Lab Complex, Room 102',
                'sub_specialization_ar' => 'مقاومة المضادات الحيوية والتشخيص الجزيئي',
                'sub_specialization_en' => 'Antimicrobial Resistance & Molecular Diagnostics',
                'biography_ar' => 'د. فاطمة الزهراء حسن أستاذ مشارك بقسم علوم المختبرات الطبية، حاصلة على الدكتوراه في الأحياء الدقيقة الطبية. باحثة مهتمة بأنماط المقاومة الميكروبية للمضادات والتقنيات الجزيئية الحديثة.',
                'biography_en' => 'Dr. Fatima Al-Zahra Hassan is an Associate Professor in the Department of Medical Laboratory Sciences. She holds a Ph.D. in Medical Microbiology and specializes in antimicrobial resistance profiling and diagnostic assays.',
                'profile_status' => 'published',
                'is_public' => true,
                'published_at' => now()->subMonths(2),
                'completion_percentage' => 90,
            ]
        );

        $microbioInterest = ResearchInterest::firstOrCreate(
            ['slug' => 'antimicrobial-resistance'],
            ['name_ar' => 'مقاومة المضادات الحيوية', 'name_en' => 'Antimicrobial Resistance']
        );
        $fatima->researchInterests()->syncWithoutDetaching([$microbioInterest->id]);

        AcademicIdentifier::firstOrCreate(
            ['faculty_member_id' => $fatima->id, 'identifier_type' => 'orcid'],
            [
                'identifier_value' => '0000-0001-8392-4412',
                'url' => 'https://orcid.org/0000-0001-8392-4412',
                'is_verified' => true,
                'verified_by_user_id' => $researchUser->id,
                'verified_at' => now(),
            ]
        );

        // 7. Faculty Member 3: Dr. Yassir Mohamed (EEE) - Under Review for Workflow testing
        $yassirUser = User::firstOrCreate(
            ['email' => 'yassir.mohamed@fajr.edu.sd'],
            [
                'name' => 'Dr. Yassir Mohamed',
                'password' => Hash::make('password'),
                'phone' => '+249912345684',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $yassirUser->roles()->syncWithoutDetaching([$facultyRole->id]);

        $eeeDept = Department::where('code', 'EEE')->first();
        $eeeSpec = Specialization::where('department_id', $eeeDept->id)->first();

        $yassir = FacultyMember::firstOrCreate(
            ['user_id' => $yassirUser->id],
            [
                'department_id' => $eeeDept->id,
                'academic_rank_id' => $asstProf->id,
                'specialization_id' => $eeeSpec?->id,
                'employment_status_id' => $fullTime->id,
                'first_name_ar' => 'ياسر',
                'last_name_ar' => 'محمد أحمد',
                'first_name_en' => 'Yassir',
                'last_name_en' => 'Mohamed Ahmed',
                'slug' => 'yassir-mohamed',
                'title_ar' => 'د.',
                'title_en' => 'Dr.',
                'gender' => 'male',
                'institutional_email' => 'yassir.mohamed@fajr.edu.sd',
                'sub_specialization_ar' => 'شبكات الاتصالات اللاسلكية والأنظمة المدمجة',
                'sub_specialization_en' => 'Wireless Sensor Networks & Embedded Systems',
                'biography_ar' => 'د. ياسر محمد أستاذ مساعد بقسم الهندسة الكهربائية والإلكترونية، يعمل على بحوث إنترنت الأشياء والشبكات اللاسلكية.',
                'biography_en' => 'Dr. Yassir Mohamed is an Assistant Professor in Electrical & Electronic Engineering focusing on IoT and wireless sensor architectures.',
                'profile_status' => 'under_review',
                'is_public' => false,
                'completion_percentage' => 75,
            ]
        );
    }
}
