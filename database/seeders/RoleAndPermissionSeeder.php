<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'super_admin',
                'label_ar' => 'المدير العام للنظام',
                'label_en' => 'Super Administrator',
                'description_ar' => 'صلاحيات كاملة تشمل إدارة النظام والمستخدمين والبيانات والسجلات.',
                'description_en' => 'Full system access including configuration, users, and audit logs.',
            ],
            [
                'name' => 'faculty_affairs',
                'label_ar' => 'مسؤول شؤون الأساتذة',
                'label_en' => 'Faculty Affairs Administrator',
                'description_ar' => 'إنشاء حسابات الأساتذة، مراجعة وتحديث الملفات، وإدارة التعيينات.',
                'description_en' => 'Manage faculty accounts, review profile changes, and handle employment status.',
            ],
            [
                'name' => 'department_manager',
                'label_ar' => 'رئيس القسم الأكاديمي',
                'label_en' => 'Department Manager',
                'description_ar' => 'متابعة أعضاء هيئة التدريس بالقسم ومراجعة التعديلات وإبداء الملاحظات.',
                'description_en' => 'Oversee department faculty, review submitted profile changes, and add comments.',
            ],
            [
                'name' => 'research_admin',
                'label_ar' => 'مسؤول البحث العلمي',
                'label_en' => 'Research Administrator',
                'description_ar' => 'مراجعة وتوثيق الأبحاث والمشاريع البحثية والتحقق من المعرفات الرقمية.',
                'description_en' => 'Review publications, verify DOIs, manage research projects and identifiers.',
            ],
            [
                'name' => 'faculty_member',
                'label_ar' => 'عضو هيئة تدريس',
                'label_en' => 'Faculty Member',
                'description_ar' => 'إدارة الملف الأكاديمي الشخصي، إضافة الأبحاث، وإرسال التحديثات للاعتماد.',
                'description_en' => 'Manage own academic profile, submit changes for review, add publications.',
            ],
        ];

        foreach ($roles as $roleData) {
            Role::firstOrCreate(['name' => $roleData['name']], $roleData);
        }

        $permissions = [
            ['name' => 'manage_users', 'label_ar' => 'إدارة المستخدمين', 'label_en' => 'Manage Users', 'module' => 'core'],
            ['name' => 'manage_structure', 'label_ar' => 'إدارة الهيكل الأكاديمي', 'label_en' => 'Manage Academic Structure', 'module' => 'academic'],
            ['name' => 'create_faculty', 'label_ar' => 'إنشاء حسابات الأساتذة', 'label_en' => 'Create Faculty Accounts', 'module' => 'faculty'],
            ['name' => 'review_profiles', 'label_ar' => 'مراجعة طلبات التحديث', 'label_en' => 'Review Profile Updates', 'module' => 'approvals'],
            ['name' => 'approve_profiles', 'label_ar' => 'اعتماد ونشر الملفات', 'label_en' => 'Approve and Publish Profiles', 'module' => 'approvals'],
            ['name' => 'verify_publications', 'label_ar' => 'توثيق الأبحاث العلمية', 'label_en' => 'Verify Research Publications', 'module' => 'research'],
            ['name' => 'manage_research', 'label_ar' => 'إدارة المشاريع البحثية', 'label_en' => 'Manage Research Projects', 'module' => 'research'],
            ['name' => 'edit_own_profile', 'label_ar' => 'تعديل الملف الشخصي', 'label_en' => 'Edit Own Profile', 'module' => 'faculty'],
            ['name' => 'view_audit_logs', 'label_ar' => 'عرض سجل التدقيق', 'label_en' => 'View Audit Logs', 'module' => 'core'],
        ];

        foreach ($permissions as $permData) {
            Permission::firstOrCreate(['name' => $permData['name']], $permData);
        }

        // Assign permissions to roles
        $superAdmin = Role::where('name', 'super_admin')->first();
        $superAdmin->permissions()->sync(Permission::all());

        $affairsRole = Role::where('name', 'faculty_affairs')->first();
        $affairsRole->permissions()->sync(
            Permission::whereIn('name', ['create_faculty', 'review_profiles', 'approve_profiles', 'manage_structure'])->pluck('id')
        );

        $deptRole = Role::where('name', 'department_manager')->first();
        $deptRole->permissions()->sync(
            Permission::whereIn('name', ['review_profiles'])->pluck('id')
        );

        $researchRole = Role::where('name', 'research_admin')->first();
        $researchRole->permissions()->sync(
            Permission::whereIn('name', ['verify_publications', 'manage_research'])->pluck('id')
        );

        $facultyRole = Role::where('name', 'faculty_member')->first();
        $facultyRole->permissions()->sync(
            Permission::whereIn('name', ['edit_own_profile'])->pluck('id')
        );
    }
}
