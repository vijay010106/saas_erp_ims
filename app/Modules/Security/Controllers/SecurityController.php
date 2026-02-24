<?php

namespace App\Modules\Security\Controllers;

use App\Http\Controllers\Controller;
use App\Models\LoginActivity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Carbon\Carbon;

class SecurityController extends Controller
{
    // ─── SECURITY DASHBOARD ──────────────────────────────────────────────────
    public function dashboard()
    {
        $schoolId = session('school_id');
        $now      = now();

        // Login stats
        $loginStats = [
            'today'        => LoginActivity::where('school_id', $schoolId)->whereDate('login_at', today())->count(),
            'failed_today' => LoginActivity::where('school_id', $schoolId)->where('status', 'failed')->whereDate('login_at', today())->count(),
            'blocked'      => LoginActivity::where('school_id', $schoolId)->where('status', 'blocked')->whereDate('login_at', today())->count(),
            'active_now'   => LoginActivity::where('school_id', $schoolId)->where('status', 'success')->whereNull('logout_at')->whereDate('login_at', today())->count(),
        ];

        // Role / permission stats
        $roleStats = [
            'total_roles'       => Role::all()->count(),
            'total_permissions' => Permission::all()->count(),
            'total_users'       => User::where('school_id', $schoolId)->count(),
        ];

        // Recent logins — only school users, never super admin
        $recentLogins = LoginActivity::with(['user' => fn($q) => $q->whereNotNull('school_id')])
            ->where('school_id', $schoolId)
            ->whereHas('user', fn($q) => $q->whereNotNull('school_id')->where('school_id', $schoolId))
            ->latest('login_at')
            ->limit(10)
            ->get();

        // Activity log stats
        $activityStats = DB::table('school_activity_logs')
            ->where('school_id', $schoolId)
            ->select('module', DB::raw('count(*) as count'))
            ->groupBy('module')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        // 2FA stats
        $twoFAStats = [
            'enabled' => DB::table('two_factor_auth')->where('is_enabled', true)
                ->join('users', 'two_factor_auth.user_id', '=', 'users.id')
                ->where('users.school_id', $schoolId)->count(),
        ];
        $twoFAStats['not_enabled'] = $roleStats['total_users'] - $twoFAStats['enabled'];

        // Security settings
        $settings = DB::table('school_security_settings')->where('school_id', $schoolId)->first();

        // IP restrictions
        $ipRestrictions = DB::table('ip_restrictions')
            ->where('school_id', $schoolId)
            ->where('is_active', true)
            ->get();

        // Login activity chart (last 7 days)
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i)->toDateString();
            $chartData[] = [
                'date'    => now()->subDays($i)->format('d M'),
                'success' => LoginActivity::where('school_id', $schoolId)->where('status', 'success')->whereDate('login_at', $d)->count(),
                'failed'  => LoginActivity::where('school_id', $schoolId)->where('status', 'failed')->whereDate('login_at', $d)->count(),
            ];
        }

        return view('modules.security.dashboard', compact(
            'loginStats', 'roleStats', 'recentLogins', 'activityStats',
            'twoFAStats', 'settings', 'ipRestrictions', 'chartData'
        ));
    }

    // ─── ROLES MANAGEMENT ────────────────────────────────────────────────────
    /** School-related roles only — excludes super-admin and all SaaS-level (support-staff, sales-team, etc.) */
    private const SYSTEM_ROLES = ['super-admin', 'super_admin', 'support-staff', 'sales-team', 'developer', 'accountant'];

    public function roles()
    {
        // Only show school-level roles (names starting with 'school_' or known school roles)
        $roles = Role::with('permissions')
            ->withCount('users')
            ->whereNotIn('name', self::SYSTEM_ROLES)
            ->get();

        // Only show school.* permissions (not SaaS-level permissions like 'view-schools')
        $permissions = Permission::where('name', 'like', 'school.%')
            ->get()
            ->groupBy(fn($p) => explode('.', $p->name)[1] ?? 'general');

        return view('modules.security.roles', compact('roles', 'permissions'));
    }

    public function createRole(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'guard_name'  => 'nullable|string',
            'permissions' => 'nullable|array',
        ]);

        // Prevent creating system-level role names from school admin
        if (in_array(strtolower($data['name']), self::SYSTEM_ROLES)) {
            return back()->withErrors(['name' => 'This role name is reserved for system use.']);
        }

        $role = Role::firstOrCreate(['name' => $data['name'], 'guard_name' => 'web']);

        if (!empty($data['permissions'])) {
            // Only allow school.* permissions to be assigned
            $allowed = Permission::where('name', 'like', 'school.%')
                ->whereIn('name', $data['permissions'])
                ->pluck('name')->toArray();
            $role->syncPermissions($allowed);
        }

        return back()->with('success', "Role '{$role->name}' created with " . count($data['permissions'] ?? []) . " permissions.");
    }

    public function updateRole(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        // Prevent editing system roles
        if (in_array($role->name, self::SYSTEM_ROLES)) {
            return back()->with('error', "Role '{$role->name}' is a system role and cannot be modified from school admin.");
        }
        $data = $request->validate([
            'permissions' => 'nullable|array',
        ]);
        // Only allow school.* permissions
        $allowed = Permission::where('name', 'like', 'school.%')
            ->whereIn('name', $data['permissions'] ?? [])
            ->pluck('name')->toArray();
        $role->syncPermissions($allowed);
        return back()->with('success', "Role '{$role->name}' permissions updated.");
    }

    public function deleteRole($id)
    {
        $role = Role::findOrFail($id);
        // Cannot delete system roles
        if (in_array($role->name, self::SYSTEM_ROLES)) {
            return back()->with('error', "Role '{$role->name}' is a system role and cannot be deleted.");
        }
        if ($role->users()->count() > 0) {
            return back()->with('error', "Cannot delete role '{$role->name}' — it has active users.");
        }
        $role->delete();
        return back()->with('success', "Role '{$role->name}' deleted.");
    }

    // ─── USER PERMISSIONS (per-user override) ───────────────────────────────
    public function users()
    {
        $schoolId = session('school_id');
        // Only school's own users — exclude any user without a school_id (super admins have null school_id)
        $users = User::with('roles', 'permissions')
            ->where('school_id', $schoolId)
            ->whereNotNull('school_id')
            ->whereDoesntHave('roles', fn($q) => $q->whereIn('name', ['super-admin', 'super_admin']))
            ->get();
        // Only show non-super-admin roles to assign
        $roles = Role::whereNotIn('name', ['super-admin', 'super_admin'])->get();
        return view('modules.security.users', compact('users', 'roles'));
    }

    public function updateUserRoles(Request $request, $userId)
    {
        $user = User::findOrFail($userId);
        $data = $request->validate([
            'roles'       => 'nullable|array',
            'permissions' => 'nullable|array',
        ]);
        $user->syncRoles($data['roles'] ?? []);
        $user->syncPermissions($data['permissions'] ?? []);
        return back()->with('success', "Roles & permissions updated for {$user->name}.");
    }

    // ─── LOGIN HISTORY ────────────────────────────────────────────────────────
    public function loginHistory(Request $request)
    {
        $schoolId = session('school_id');
        $query = LoginActivity::with('user')
            ->where('school_id', $schoolId)
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id))
            ->when($request->date_from, fn($q) => $q->whereDate('login_at', '>=', $request->date_from))
            ->when($request->date_to, fn($q) => $q->whereDate('login_at', '<=', $request->date_to))
            ->latest('login_at')
            ->paginate(25);

        // Exclude super admin users from filter dropdown
        $users = User::where('school_id', $schoolId)
            ->whereNotNull('school_id')
            ->whereDoesntHave('roles', fn($q) => $q->whereIn('name', ['super-admin', 'super_admin']))
            ->select('id', 'name')->get();
        $stats = [
            'total'   => LoginActivity::where('school_id', $schoolId)->count(),
            'success' => LoginActivity::where('school_id', $schoolId)->where('status', 'success')->count(),
            'failed'  => LoginActivity::where('school_id', $schoolId)->where('status', 'failed')->count(),
            'blocked' => LoginActivity::where('school_id', $schoolId)->where('status', 'blocked')->count(),
        ];

        return view('modules.security.login_history', compact('query', 'users', 'stats'));
    }

    // ─── ACTIVITY LOG ─────────────────────────────────────────────────────────
    public function activityLog(Request $request)
    {
        $schoolId = session('school_id');
        $logs = DB::table('school_activity_logs')
            ->join('users', 'school_activity_logs.user_id', '=', 'users.id')
            ->select('school_activity_logs.*', 'users.name as user_name', 'users.email as user_email')
            ->where('school_activity_logs.school_id', $schoolId)
            ->when($request->module, fn($q) => $q->where('module', $request->module))
            ->when($request->action, fn($q) => $q->where('action', $request->action))
            ->when($request->user_id, fn($q) => $q->where('school_activity_logs.user_id', $request->user_id))
            ->when($request->date_from, fn($q) => $q->whereDate('school_activity_logs.created_at', '>=', $request->date_from))
            ->orderBy('school_activity_logs.created_at', 'desc')
            ->paginate(30);

        $modules = DB::table('school_activity_logs')
            ->where('school_id', $schoolId)->distinct()->pluck('module');

        // Exclude super admin users from activity log filter
        $users = User::where('school_id', $schoolId)
            ->whereNotNull('school_id')
            ->whereDoesntHave('roles', fn($q) => $q->whereIn('name', ['super-admin', 'super_admin']))
            ->select('id', 'name')->get();

        return view('modules.security.activity_log', compact('logs', 'modules', 'users'));
    }

    // ─── IP RESTRICTIONS ──────────────────────────────────────────────────────
    public function ipRestrictions()
    {
        $schoolId     = session('school_id');
        $restrictions = DB::table('ip_restrictions')
            ->where('school_id', $schoolId)
            ->orderBy('rule_type')->orderBy('created_at', 'desc')
            ->get();

        return view('modules.security.ip_restrictions', compact('restrictions'));
    }

    public function storeIpRestriction(Request $request)
    {
        $data = $request->validate([
            'ip_address' => 'required|string|max:45',
            'rule_type'  => 'required|in:whitelist,blacklist',
            'label'      => 'nullable|string|max:100',
            'notes'      => 'nullable|string',
        ]);

        DB::table('ip_restrictions')->insert([
            'id'         => \Illuminate\Support\Str::uuid(),
            'school_id'  => session('school_id'),
            'ip_address' => $data['ip_address'],
            'rule_type'  => $data['rule_type'],
            'label'      => $data['label'] ?? null,
            'notes'      => $data['notes'] ?? null,
            'is_active'  => true,
            'created_by' => auth()->id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', "IP {$data['ip_address']} added to {$data['rule_type']}.");
    }

    public function deleteIpRestriction($id)
    {
        DB::table('ip_restrictions')->where('id', $id)->delete();
        return back()->with('success', 'IP restriction removed.');
    }

    public function toggleIpRestriction($id)
    {
        $rule = DB::table('ip_restrictions')->find($id);
        DB::table('ip_restrictions')->where('id', $id)->update([
            'is_active'  => !$rule->is_active,
            'updated_at' => now(),
        ]);
        return back()->with('success', 'Rule status toggled.');
    }

    // ─── SECURITY SETTINGS ───────────────────────────────────────────────────
    public function settings()
    {
        $schoolId = session('school_id');
        $settings = DB::table('school_security_settings')->where('school_id', $schoolId)->first();
        return view('modules.security.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $schoolId = session('school_id');
        $data = $request->validate([
            'enable_2fa_mandatory'      => 'nullable|boolean',
            'enable_ip_restriction'     => 'nullable|boolean',
            'session_lifetime_minutes'  => 'required|integer|min:15|max:1440',
            'max_login_attempts'        => 'required|integer|min:1|max:20',
            'lockout_duration_minutes'  => 'required|integer|min:1',
            'notify_on_new_login'       => 'nullable|boolean',
            'notify_on_failed_login'    => 'nullable|boolean',
            'password_policy'           => 'required|in:low,medium,strong',
            'force_password_change'     => 'nullable|boolean',
            'password_change_days'      => 'nullable|integer|min:30',
        ]);

        $data['enable_2fa_mandatory']  = $request->boolean('enable_2fa_mandatory');
        $data['enable_ip_restriction'] = $request->boolean('enable_ip_restriction');
        $data['notify_on_new_login']   = $request->boolean('notify_on_new_login');
        $data['notify_on_failed_login']= $request->boolean('notify_on_failed_login');
        $data['force_password_change'] = $request->boolean('force_password_change');

        DB::table('school_security_settings')->updateOrInsert(
            ['school_id' => $schoolId],
            array_merge($data, [
                'id'         => DB::table('school_security_settings')->where('school_id', $schoolId)->value('id') ?? \Illuminate\Support\Str::uuid(),
                'school_id'  => $schoolId,
                'updated_at' => now(),
                'created_at' => now(),
            ])
        );

        return back()->with('success', '✅ Security settings saved successfully.');
    }

    // ─── 2FA SETUP PAGE ──────────────────────────────────────────────────────
    public function twoFactor()
    {
        $user    = auth()->user();
        $twofa   = DB::table('two_factor_auth')->where('user_id', $user->id)->first();
        $schoolId = session('school_id');

        // School-wide 2FA stats — exclude super admins
        $stats = [
            'enabled'     => DB::table('two_factor_auth')->where('is_enabled', true)
                ->join('users', 'two_factor_auth.user_id', '=', 'users.id')
                ->where('users.school_id', $schoolId)
                ->whereNotNull('users.school_id')
                ->count(),
            'total_users' => User::where('school_id', $schoolId)->whereNotNull('school_id')->count(),
        ];

        return view('modules.security.two_factor', compact('user', 'twofa', 'stats'));
    }

    public function enableTwoFactor(Request $request)
    {
        $user   = auth()->user();
        $secret = \Illuminate\Support\Str::random(32);

        // Generate backup codes
        $backupCodes = [];
        for ($i = 0; $i < 8; $i++) {
            $backupCodes[] = strtoupper(\Illuminate\Support\Str::random(4) . '-' . \Illuminate\Support\Str::random(4));
        }

        DB::table('two_factor_auth')->updateOrInsert(
            ['user_id' => $user->id],
            [
                'id'          => DB::table('two_factor_auth')->where('user_id', $user->id)->value('id') ?? \Illuminate\Support\Str::uuid(),
                'is_enabled'  => true,
                'secret'      => $secret,
                'backup_codes'=> json_encode($backupCodes),
                'enabled_at'  => now(),
                'method'      => 'totp',
                'updated_at'  => now(),
                'created_at'  => now(),
            ]
        );

        return back()->with('success', '✅ Two-Factor Authentication enabled. Save your backup codes!');
    }

    public function disableTwoFactor()
    {
        DB::table('two_factor_auth')->where('user_id', auth()->id())->update([
            'is_enabled' => false,
            'updated_at' => now(),
        ]);
        return back()->with('success', '2FA has been disabled.');
    }
}
