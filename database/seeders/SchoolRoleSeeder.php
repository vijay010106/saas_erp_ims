<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

/**
 * School-level Roles & Permissions Seeder
 * ─────────────────────────────────────────
 * These roles are ONLY for school staff/users.
 * Super Admin uses GlobalRoleSeeder (separate).
 * All permissions here are prefixed with "school."
 * to distinguish from system-level permissions.
 */
class SchoolRoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ─── GRANULAR SCHOOL PERMISSIONS ─────────────────────────────────────
        $allPermissions = [

            // ── STUDENTS ──────────────────────────────────────────────────────
            'school.students.view',
            'school.students.create',
            'school.students.edit',
            'school.students.delete',
            'school.students.import',
            'school.students.export',
            'school.students.promote',
            'school.students.id_card',

            // ── ATTENDANCE ─────────────────────────────────────────────────────
            'school.attendance.view',
            'school.attendance.mark',
            'school.attendance.edit',
            'school.attendance.export',
            'school.attendance.reports',

            // ── ACADEMICS / CLASSES ────────────────────────────────────────────
            'school.academics.view',
            'school.academics.create',
            'school.academics.edit',
            'school.academics.delete',
            'school.timetable.view',
            'school.timetable.create',
            'school.timetable.edit',

            // ── HOMEWORK ───────────────────────────────────────────────────────
            'school.homework.view',
            'school.homework.create',
            'school.homework.edit',
            'school.homework.delete',
            'school.homework.grade',

            // ── EXAMS & RESULTS ────────────────────────────────────────────────
            'school.exams.view',
            'school.exams.create',
            'school.exams.edit',
            'school.exams.delete',
            'school.exams.marks_entry',
            'school.exams.publish_results',
            'school.exams.report_card',

            // ── FEE MANAGEMENT ─────────────────────────────────────────────────
            'school.fees.view',
            'school.fees.collect',
            'school.fees.create_structure',
            'school.fees.edit_structure',
            'school.fees.delete_structure',
            'school.fees.concession',
            'school.fees.export',
            'school.fees.reports',
            'school.fees.refund',

            // ── HR & STAFF ─────────────────────────────────────────────────────
            'school.hr.view',
            'school.hr.create_staff',
            'school.hr.edit_staff',
            'school.hr.delete_staff',
            'school.hr.attendance',
            'school.hr.leaves',
            'school.hr.payroll.view',
            'school.hr.payroll.process',
            'school.hr.performance',

            // ── EVENTS & CALENDAR ──────────────────────────────────────────────
            'school.events.view',
            'school.events.create',
            'school.events.edit',
            'school.events.delete',
            'school.events.gallery',
            'school.notices.view',
            'school.notices.create',
            'school.notices.edit',
            'school.notices.delete',

            // ── REPORTS ───────────────────────────────────────────────────────
            'school.reports.attendance',
            'school.reports.fees',
            'school.reports.results',
            'school.reports.students',
            'school.reports.staff',

            // ── SETTINGS ──────────────────────────────────────────────────────
            'school.settings.view',
            'school.settings.edit',
            'school.settings.language',

            // ── SECURITY ──────────────────────────────────────────────────────
            'school.security.view_logs',
            'school.security.manage_roles',
            'school.security.ip_restrictions',
            'school.security.settings',
        ];

        foreach ($allPermissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // ─── SCHOOL ROLES ─────────────────────────────────────────────────────

        // 1. SCHOOL ADMIN — full access to everything school-related
        $schoolAdmin = Role::firstOrCreate(['name' => 'school_admin', 'guard_name' => 'web']);
        $schoolAdmin->syncPermissions($allPermissions);

        // 2. TEACHER — academics, homework, attendance, exams (entry only)
        $teacher = Role::firstOrCreate(['name' => 'teacher', 'guard_name' => 'web']);
        $teacher->syncPermissions([
            'school.students.view',
            'school.attendance.view',
            'school.attendance.mark',
            'school.attendance.edit',
            'school.attendance.reports',
            'school.academics.view',
            'school.timetable.view',
            'school.homework.view',
            'school.homework.create',
            'school.homework.edit',
            'school.homework.grade',
            'school.exams.view',
            'school.exams.marks_entry',
            'school.exams.report_card',
            'school.events.view',
            'school.notices.view',
            'school.reports.attendance',
            'school.reports.results',
        ]);

        // 3. FEE ACCOUNTANT — fee collection, structure, reports
        $feeAccountant = Role::firstOrCreate(['name' => 'fee_accountant', 'guard_name' => 'web']);
        $feeAccountant->syncPermissions([
            'school.students.view',
            'school.students.export',
            'school.fees.view',
            'school.fees.collect',
            'school.fees.create_structure',
            'school.fees.edit_structure',
            'school.fees.concession',
            'school.fees.export',
            'school.fees.reports',
            'school.fees.refund',
            'school.reports.fees',
            'school.events.view',
            'school.notices.view',
        ]);

        // 4. DATA ENTRY CLERK — student entry, attendance, limited access
        $clerk = Role::firstOrCreate(['name' => 'clerk', 'guard_name' => 'web']);
        $clerk->syncPermissions([
            'school.students.view',
            'school.students.create',
            'school.students.edit',
            'school.students.import',
            'school.students.export',
            'school.attendance.view',
            'school.attendance.mark',
            'school.events.view',
            'school.notices.view',
            'school.notices.create',
        ]);

        // 5. LIBRARIAN — read-only academics, no finance
        $librarian = Role::firstOrCreate(['name' => 'librarian', 'guard_name' => 'web']);
        $librarian->syncPermissions([
            'school.students.view',
            'school.academics.view',
            'school.events.view',
            'school.notices.view',
        ]);

        // 6. RECEPTIONIST — students/events/notices, no finance/marks
        $receptionist = Role::firstOrCreate(['name' => 'receptionist', 'guard_name' => 'web']);
        $receptionist->syncPermissions([
            'school.students.view',
            'school.students.create',
            'school.attendance.view',
            'school.events.view',
            'school.events.create',
            'school.notices.view',
            'school.notices.create',
            'school.fees.view',
        ]);

        // 7. PRINCIPAL — all school data, view-only finance
        $principal = Role::firstOrCreate(['name' => 'principal', 'guard_name' => 'web']);
        $principal->syncPermissions([
            'school.students.view',
            'school.students.export',
            'school.attendance.view',
            'school.attendance.reports',
            'school.academics.view',
            'school.timetable.view',
            'school.homework.view',
            'school.exams.view',
            'school.exams.report_card',
            'school.fees.view',
            'school.fees.reports',
            'school.hr.view',
            'school.hr.attendance',
            'school.hr.performance',
            'school.events.view',
            'school.events.create',
            'school.notices.view',
            'school.notices.create',
            'school.reports.attendance',
            'school.reports.fees',
            'school.reports.results',
            'school.reports.students',
            'school.reports.staff',
            'school.security.view_logs',
        ]);

        $this->command->info('✅ School roles & permissions seeded successfully!');
        $this->command->table(
            ['Role', 'Permissions'],
            [
                ['school_admin',   count($allPermissions) . ' (all)'],
                ['principal',      '28'],
                ['teacher',        '16'],
                ['fee_accountant', '13'],
                ['receptionist',   '8'],
                ['clerk',          '9'],
                ['librarian',      '4'],
            ]
        );
    }
}
