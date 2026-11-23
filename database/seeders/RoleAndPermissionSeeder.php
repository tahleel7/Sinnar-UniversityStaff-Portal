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
                'label_ar' => 'مدير النظام',
                'label_en' => 'System Administrator',
                'description_ar' => 'صلاحيات كاملة تشمل إدارة النظام والمستخدمين والبرامج الأكاديمية ومراجعة واعتماد الملفات.',
                'description_en' => 'Full system access including configuration, users, programs, and profile approvals.',
            ],
            [
                'name' => 'program_coordinator',
                'label_ar' => 'منسق البرنامج الأكاديمي',
                'label_en' => 'Program Coordinator',
                'description_ar' => 'إدارة أعضاء هيئة التدريس في البرنامج وإضافة حسابات الأساتذة ومتابعة ملفاتهم.',
                'description_en' => 'Manage academic program faculty members, create accounts, and follow up.',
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
            Role::updateOrCreate(['name' => $roleData['name']], $roleData);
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
        if ($superAdmin) {
            $superAdmin->permissions()->sync(Permission::all());
        }

        $coordinatorRole = Role::where('name', 'program_coordinator')->first();
        if ($coordinatorRole) {
            $coordinatorRole->permissions()->sync(
                Permission::whereIn('name', ['create_faculty', 'edit_own_profile'])->pluck('id')
            );
        }

        $facultyRole = Role::where('name', 'faculty_member')->first();
        if ($facultyRole) {
            $facultyRole->permissions()->sync(
                Permission::whereIn('name', ['edit_own_profile'])->pluck('id')
            );
        }
    }
}
