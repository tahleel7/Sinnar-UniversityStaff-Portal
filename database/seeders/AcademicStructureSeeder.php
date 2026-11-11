<?php

namespace Database\Seeders;

use App\Models\AcademicRank;
use App\Models\College;
use App\Models\Degree;
use App\Models\Department;
use App\Models\EmploymentStatus;
use App\Models\Specialization;
use Illuminate\Database\Seeder;

class AcademicStructureSeeder extends Seeder
{
    public function run(): void
    {
        // 1. College
        $college = College::firstOrCreate(
            ['code' => 'FCST'],
            [
                'name_ar' => 'كلية الفجر للعلوم والتكنولوجيا',
                'name_en' => 'Al Fajr College of Science and Technology',
                'slug' => 'fajr-college',
                'description_ar' => 'مؤسسة تعليمية وبحثية رائدة في السودان تقدم برامج أكاديمية متميزة في الهندسة، الحاسوب، العلوم الطبية والإدارية.',
                'description_en' => 'A leading higher education institution in Sudan providing distinguished academic programs in engineering, computer science, medical and administrative sciences.',
                'website_url' => 'https://fajr.edu.sd/ar',
                'external_ref_id' => 'CLG-01',
                'is_active' => true,
            ]
        );

        // 2. Academic Ranks
        $ranks = [
            ['name_ar' => 'أستاذ بروفيسور', 'name_en' => 'Professor', 'slug' => 'professor', 'order_level' => 1],
            ['name_ar' => 'أستاذ مشارك', 'name_en' => 'Associate Professor', 'slug' => 'associate-professor', 'order_level' => 2],
            ['name_ar' => 'أستاذ مساعد', 'name_en' => 'Assistant Professor', 'slug' => 'assistant-professor', 'order_level' => 3],
            ['name_ar' => 'محاضر', 'name_en' => 'Lecturer', 'slug' => 'lecturer', 'order_level' => 4],
            ['name_ar' => 'مساعد تدريس (معيد)', 'name_en' => 'Teaching Assistant', 'slug' => 'teaching-assistant', 'order_level' => 5],
        ];

        foreach ($ranks as $rank) {
            AcademicRank::firstOrCreate(['slug' => $rank['slug']], $rank);
        }

        // 3. Degrees
        $degrees = [
            ['name_ar' => 'دكتوراه الفلسفة (Ph.D.)', 'name_en' => 'Doctor of Philosophy (Ph.D.)', 'level' => 4],
            ['name_ar' => 'ماجستير العلوم (M.Sc.)', 'name_en' => 'Master of Science (M.Sc.)', 'level' => 3],
            ['name_ar' => 'دبلوم عالي (Postgraduate Diploma)', 'name_en' => 'Postgraduate Diploma', 'level' => 2],
            ['name_ar' => 'بكالوريوس الشرف (B.Sc. Hons)', 'name_en' => 'Bachelor of Science (B.Sc. Hons)', 'level' => 1],
        ];

        foreach ($degrees as $degree) {
            Degree::firstOrCreate(['name_en' => $degree['name_en']], $degree);
        }

        // 4. Employment Statuses
        $statuses = [
            ['name_ar' => 'دوام كامل (أصيل)', 'name_en' => 'Full-Time Permanent', 'code' => 'full_time'],
            ['name_ar' => 'دوام جزئي (متعاون)', 'name_en' => 'Part-Time Adjunct', 'code' => 'part_time'],
            ['name_ar' => 'عقد سنوي محدد', 'name_en' => 'Fixed-Term Contract', 'code' => 'contracted'],
            ['name_ar' => 'إجازة تفرغ علمي / إعارة', 'name_en' => 'Sabbatical / On Leave', 'code' => 'on_leave'],
        ];

        foreach ($statuses as $status) {
            EmploymentStatus::firstOrCreate(['code' => $status['code']], $status);
        }

        // 5. Departments
        $departments = [
            [
                'name_ar' => 'قسم علوم الحاسوب وتقنية المعلومات',
                'name_en' => 'Department of Computer Science & Information Technology',
                'code' => 'CSIT',
                'slug' => 'computer-science-it',
                'description_ar' => 'يُعنى بتدريس وبحوث هندسة البرمجيات، الذكاء الاصطناعي، الأمن السيبراني وعلم البيانات.',
                'description_en' => 'Dedicated to education and research in Software Engineering, AI, Cybersecurity, and Data Science.',
                'external_ref_id' => 'DEPT-CSIT',
                'specializations' => [
                    ['name_ar' => 'هندسة البرمجيات', 'name_en' => 'Software Engineering'],
                    ['name_ar' => 'الذكاء الاصطناعي وتعلم الآلة', 'name_en' => 'Artificial Intelligence & Machine Learning'],
                    ['name_ar' => 'الأمن السيبراني والشبكات', 'name_en' => 'Cybersecurity & Computer Networks'],
                ],
            ],
            [
                'name_ar' => 'قسم الهندسة الكهربائية والإلكترونية',
                'name_en' => 'Department of Electrical & Electronic Engineering',
                'code' => 'EEE',
                'slug' => 'electrical-engineering',
                'description_ar' => 'يختص بأنظمة الاتصالات، الطاقة المتجددة، وأنظمة التحكم والأجهزة الذكية.',
                'description_en' => 'Specializes in telecommunications, renewable energy systems, and intelligent embedded systems.',
                'external_ref_id' => 'DEPT-EEE',
                'specializations' => [
                    ['name_ar' => 'هندسة الاتصالات والشبكات', 'name_en' => 'Telecommunications & Networks'],
                    ['name_ar' => 'هندسة الطاقة المتجددة والقدرة', 'name_en' => 'Power & Renewable Energy Systems'],
                ],
            ],
            [
                'name_ar' => 'قسم علوم المختبرات الطبية',
                'name_en' => 'Department of Medical Laboratory Sciences',
                'code' => 'MLS',
                'slug' => 'medical-laboratories',
                'description_ar' => 'يغطي الفحوصات الطبية المتقدمة، الأحياء الدقيقة، الكيمياء السريرية وعلم الدم والوراثة الجزيئية.',
                'description_en' => 'Covers diagnostic microbiology, clinical chemistry, hematology, and molecular diagnostics.',
                'external_ref_id' => 'DEPT-MLS',
                'specializations' => [
                    ['name_ar' => 'الأحياء الدقيقة الطبية', 'name_en' => 'Medical Microbiology'],
                    ['name_ar' => 'الكيمياء السريرية وعلم الأمراض', 'name_en' => 'Clinical Chemistry & Pathology'],
                ],
            ],
            [
                'name_ar' => 'قسم العلوم الإدارية والمالية',
                'name_en' => 'Department of Administrative & Financial Sciences',
                'code' => 'AFS',
                'slug' => 'administrative-sciences',
                'description_ar' => 'يقدم برامج في المحاسبة، الإدارة المالية، ريادة الأعمال ونظم المعلومات الإدارية.',
                'description_en' => 'Provides programs in accounting, financial management, entrepreneurship, and MIS.',
                'external_ref_id' => 'DEPT-AFS',
                'specializations' => [
                    ['name_ar' => 'المحاسبة والتمويل', 'name_en' => 'Accounting & Finance'],
                    ['name_ar' => 'إدارة الأعمال الدولية', 'name_en' => 'Business Administration'],
                ],
            ],
            [
                'name_ar' => 'قسم العلوم الأساسية والإنسانية',
                'name_en' => 'Department of Basic & Human Sciences',
                'code' => 'BSC',
                'slug' => 'basic-sciences',
                'description_ar' => 'يقدم المواد التأسيسية في الرياضيات التطبيقية، الفيزياء، واللغات.',
                'description_en' => 'Provides foundational studies in applied mathematics, physics, and technical communications.',
                'external_ref_id' => 'DEPT-BSC',
                'specializations' => [
                    ['name_ar' => 'الرياضيات التطبيقية والإحصاء', 'name_en' => 'Applied Mathematics & Statistics'],
                ],
            ],
        ];

        foreach ($departments as $deptData) {
            $specializations = $deptData['specializations'];
            unset($deptData['specializations']);

            $deptData['college_id'] = $college->id;
            $department = Department::firstOrCreate(['code' => $deptData['code']], $deptData);

            foreach ($specializations as $spec) {
                Specialization::firstOrCreate([
                    'department_id' => $department->id,
                    'name_en' => $spec['name_en'],
                ], [
                    'name_ar' => $spec['name_ar'],
                    'is_active' => true,
                ]);
            }
        }
    }
}
