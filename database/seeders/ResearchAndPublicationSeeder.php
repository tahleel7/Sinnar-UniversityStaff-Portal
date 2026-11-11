<?php

namespace Database\Seeders;

use App\Models\FacultyMember;
use App\Models\Publication;
use App\Models\PublicationAuthor;
use App\Models\ResearchProject;
use App\Models\User;
use Illuminate\Database\Seeder;

class ResearchAndPublicationSeeder extends Seeder
{
    public function run(): void
    {
        $tarig = FacultyMember::where('slug', 'tarig-omer')->first();
        $fatima = FacultyMember::where('slug', 'fatima-al-zahra')->first();
        $researchAdmin = User::where('email', 'research@fajr.edu.sd')->first();

        if (!$tarig) {
            return;
        }

        // 1. Publication 1 (Journal Article - CSIT)
        $pub1 = Publication::firstOrCreate(
            ['doi' => '10.1016/j.jss.2023.111890'],
            [
                'title_ar' => 'نموذج هجين قائم على التعلم العميق لاكتشاف الثغرات الأمنية في معماريات الخدمات المصغرة',
                'title_en' => 'A Hybrid Deep Learning Architecture for Automated Vulnerability Detection in Microservice Ecosystems',
                'publication_type' => 'journal_article',
                'abstract_ar' => 'تقدم هذه الورقة إطار عمل هجين يدمج الشبكات العصبية الالتفافية وتحليل تدفق التحكم البرمجي لاكتشاف الثغرات الأمنية بصورة مبكرة في بيئات النظم السحابية والموزعة.',
                'abstract_en' => 'This paper introduces a hybrid framework combining convolutional neural networks with control-flow analysis for early vulnerability identification in cloud-native microservice deployments.',
                'publication_year' => 2023,
                'publication_date' => '2023-08-15',
                'journal_or_conference_name' => 'Journal of Systems and Software',
                'volume' => '204',
                'issue' => '3',
                'pages' => '111890',
                'publisher_url' => 'https://doi.org/10.1016/j.jss.2023.111890',
                'repository_url' => 'https://repository.fajr.edu.sd/handle/123456789/101',
                'language' => 'en',
                'verification_status' => 'verified',
                'verified_by_user_id' => $researchAdmin?->id,
                'verified_at' => now()->subMonths(6),
                'created_by_user_id' => $tarig->user_id,
            ]
        );

        PublicationAuthor::firstOrCreate(
            ['publication_id' => $pub1->id, 'author_order' => 1],
            [
                'faculty_member_id' => $tarig->id,
                'author_name_ar' => 'د. طارق عمر',
                'author_name_en' => 'Tarig Omer',
                'is_corresponding' => true,
                'affiliation_ar' => 'كلية الفجر للعلوم والتكنولوجيا',
                'affiliation_en' => 'Al Fajr College of Science and Technology',
            ]
        );

        PublicationAuthor::firstOrCreate(
            ['publication_id' => $pub1->id, 'author_order' => 2],
            [
                'faculty_member_id' => null,
                'author_name_ar' => 'بروفيسور علي عثمان',
                'author_name_en' => 'Ali Osman',
                'is_corresponding' => false,
                'affiliation_ar' => 'جامعة الخرطوم',
                'affiliation_en' => 'University of Khartoum',
            ]
        );

        // 2. Publication 2 (Conference Paper - CSIT)
        $pub2 = Publication::firstOrCreate(
            ['doi' => '10.1109/ICCSIT.2024.1045231'],
            [
                'title_ar' => 'تقييم كفاءة معمارية الحوسبة الطرفية لنظم الرعاية الصحية الذكية في البيئات محدودة الموارد',
                'title_en' => 'Benchmarking Edge Computing Topologies for Intelligent Healthcare Systems in Resource-Constrained Environments',
                'publication_type' => 'conference_paper',
                'abstract_ar' => 'دراسة ميدانية وتطبيقية لتقييم أداء معالجة البيانات الطبية الحيوية عند الحافة لتقليل زمن الاستجابة في المنشآت الطبية.',
                'abstract_en' => 'An empirical study evaluating low-latency sensor telemetry processing on edge nodes for vital-signs monitoring in medical clinics.',
                'publication_year' => 2024,
                'publication_date' => '2024-02-20',
                'journal_or_conference_name' => 'IEEE International Conference on Computer Science & Information Technology',
                'volume' => '1',
                'pages' => '45-52',
                'publisher_url' => 'https://doi.org/10.1109/ICCSIT.2024.1045231',
                'repository_url' => 'https://repository.fajr.edu.sd/handle/123456789/102',
                'language' => 'en',
                'verification_status' => 'verified',
                'verified_by_user_id' => $researchAdmin?->id,
                'verified_at' => now()->subMonths(2),
                'created_by_user_id' => $tarig->user_id,
            ]
        );

        PublicationAuthor::firstOrCreate(
            ['publication_id' => $pub2->id, 'author_order' => 1],
            [
                'faculty_member_id' => $tarig->id,
                'author_name_ar' => 'د. طارق عمر',
                'author_name_en' => 'Tarig Omer',
                'is_corresponding' => true,
                'affiliation_ar' => 'كلية الفجر للعلوم والتكنولوجيا',
                'affiliation_en' => 'Al Fajr College of Science and Technology',
            ]
        );

        if ($fatima) {
            PublicationAuthor::firstOrCreate(
                ['publication_id' => $pub2->id, 'author_order' => 2],
                [
                    'faculty_member_id' => $fatima->id,
                    'author_name_ar' => 'د. فاطمة الزهراء حسن',
                    'author_name_en' => 'Fatima Al-Zahra Hassan',
                    'is_corresponding' => false,
                    'affiliation_ar' => 'كلية الفجر للعلوم والتكنولوجيا',
                    'affiliation_en' => 'Al Fajr College of Science and Technology',
                ]
            );
        }

        // 3. Publication 3 (Journal Article - Medical Microbiology)
        if ($fatima) {
            $pub3 = Publication::firstOrCreate(
                ['doi' => '10.1016/j.ijantimicag.2023.106880'],
                [
                    'title_ar' => 'دراسة النمط الجزيئي لمقاومة البكتيريا المعوية للمضادات الحيوية في المستشفيات التعليمية بالخرطوم',
                    'title_en' => 'Molecular Characterization of Multidrug-Resistant Enterobacteriaceae Isolates from Tertiary Hospitals in Khartoum',
                    'publication_type' => 'journal_article',
                    'abstract_ar' => 'هدفت هذه الدراسة إلى تحديد الجينات المسؤولة عن مقاومة الكاربابينيم والإكس إل في العزلات البكتيرية السريرية.',
                    'abstract_en' => 'This investigation examines the prevalence of ESBL and carbapenemase genes among multidrug-resistant clinical isolates.',
                    'publication_year' => 2023,
                    'publication_date' => '2023-11-10',
                    'journal_or_conference_name' => 'International Journal of Antimicrobial Agents',
                    'volume' => '62',
                    'issue' => '5',
                    'pages' => '106880',
                    'publisher_url' => 'https://doi.org/10.1016/j.ijantimicag.2023.106880',
                    'repository_url' => 'https://repository.fajr.edu.sd/handle/123456789/201',
                    'language' => 'en',
                    'verification_status' => 'verified',
                    'verified_by_user_id' => $researchAdmin?->id,
                    'verified_at' => now()->subMonths(4),
                    'created_by_user_id' => $fatima->user_id,
                ]
            );

            PublicationAuthor::firstOrCreate(
                ['publication_id' => $pub3->id, 'author_order' => 1],
                [
                    'faculty_member_id' => $fatima->id,
                    'author_name_ar' => 'د. فاطمة الزهراء حسن',
                    'author_name_en' => 'Fatima Al-Zahra Hassan',
                    'is_corresponding' => true,
                    'affiliation_ar' => 'كلية الفجر للعلوم والتكنولوجيا',
                    'affiliation_en' => 'Al Fajr College of Science and Technology',
                ]
            );
        }

        // 4. Research Project 1
        $project1 = ResearchProject::firstOrCreate(
            ['grant_number' => 'FCST-RG-2023-04'],
            [
                'title_ar' => 'تطوير منصة رقمية موحدة للتشخيص المبكر بالذكاء الاصطناعي للأمراض المتوطنة',
                'title_en' => 'Unified AI-Powered Diagnostic Platform for Endemic Diseases Surveillance',
                'abstract_ar' => 'مشروع بحثي ممول يستهدف بناء نماذج تعلم آلي متطورة تعمل على خوادم محلية لتحليل البيانات المخبرية والصور التشخيصية.',
                'abstract_en' => 'A grant-funded initiative developing offline-capable machine learning architectures for epidemiological data analysis and diagnostic imaging.',
                'start_date' => '2023-06-01',
                'end_date' => '2025-05-31',
                'status' => 'ongoing',
                'funding_source' => 'Al Fajr Scientific Research Fund',
                'budget' => 15000000.00,
                'currency' => 'SDG',
                'project_url' => 'https://fajr.edu.sd/research/ai-diagnostics',
                'verification_status' => 'verified',
                'created_by_user_id' => $tarig->user_id,
            ]
        );

        $project1->facultyMembers()->syncWithoutDetaching([
            $tarig->id => ['role' => 'principal_investigator'],
            $fatima->id => ['role' => 'co_investigator'],
        ]);
    }
}
