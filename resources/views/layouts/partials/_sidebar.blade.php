<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>

                {{-- ═══════════════════════════════════════ --}}
                {{-- SCHOOL ADMIN SECTION                    --}}
                {{-- ═══════════════════════════════════════ --}}
                @unlessrole('super-admin')
                <li class="menu-title"><span>Main Menu</span></li>

                {{-- Dashboard --}}
                <li class="submenu {{ request()->is('dashboard*') || request()->is('central/dashboard*') ? 'active' : '' }}">
                    <a href="#"><i class="feather-grid"></i> <span> Dashboard</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard*') ? 'active' : '' }}">Overview</a></li>
                    </ul>
                </li>

                {{-- Academics --}}
                <li class="submenu {{ request()->is('academics*') ? 'active' : '' }}">
                    <a href="#"><i class="fas fa-book-reader"></i> <span> Academics</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li class="submenu {{ request()->routeIs('school.academics.years*') ? 'active' : '' }}">
                            <a href="#"><span>Academic Year</span> <span class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="{{ route('school.academics.years.index') }}" class="{{ request()->routeIs('school.academics.years.index') ? 'active' : '' }}">Sessions</a></li>
                            </ul>
                        </li>
                        <li class="submenu {{ request()->routeIs('school.academics.classes*') || request()->routeIs('school.academics.sections*') ? 'active' : '' }}">
                            <a href="#"><span>Class & Section</span> <span class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="{{ route('school.academics.classes.index') }}" class="{{ request()->routeIs('school.academics.classes.index') ? 'active' : '' }}">Manage Classes</a></li>
                                <li><a href="{{ route('school.academics.sections.index') }}" class="{{ request()->routeIs('school.academics.sections.index') ? 'active' : '' }}">Sections & Teachers</a></li>
                            </ul>
                        </li>
                        <li class="submenu {{ request()->routeIs('school.academics.subjects*') ? 'active' : '' }}">
                            <a href="#"><span>Subjects</span> <span class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="{{ route('school.academics.subjects.index') }}" class="{{ request()->routeIs('school.academics.subjects.index') ? 'active' : '' }}">Subject Management</a></li>
                            </ul>
                        </li>
                        <li class="submenu {{ request()->routeIs('school.academics.timetable*') || request()->routeIs('school.academics.periods*') ? 'active' : '' }}">
                            <a href="#"><span>Timetable</span> <span class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="{{ route('school.academics.periods.index') }}" class="{{ request()->routeIs('school.academics.periods.index') ? 'active' : '' }}">Period Setup</a></li>
                                <li><a href="{{ route('school.academics.timetable.index') }}" class="{{ request()->routeIs('school.academics.timetable.index') ? 'active' : '' }}">Timetable Grid</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>

                {{-- Students --}}
                <li class="submenu {{ request()->is('students*') || request()->is('student-promotion*') ? 'active' : '' }}">
                    <a href="#"><i class="fas fa-graduation-cap"></i> <span> Students</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.index') ? 'active' : '' }}">Student List</a></li>
                        <li><a href="{{ route('students.create') }}" class="{{ request()->routeIs('students.create') ? 'active' : '' }}">New Admission</a></li>
                        <li><a href="{{ route('students.promotion') }}" class="{{ request()->routeIs('students.promotion') ? 'active' : '' }}">Promotion</a></li>
                    </ul>
                </li>

                {{-- Analytics & Reports --}}
                <li class="submenu {{ request()->is('analytics*') ? 'active' : '' }}">
                    <a href="#"><i class="fas fa-chart-pie"></i> <span> Analytics</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ route('analytics.index') }}"      class="{{ request()->routeIs('analytics.index') ? 'active' : '' }}">📊 Overview</a></li>
                        <li><a href="{{ route('analytics.academic') }}"   class="{{ request()->routeIs('analytics.academic') ? 'active' : '' }}">🎓 Academic Performance</a></li>
                        <li><a href="{{ route('analytics.fees') }}"       class="{{ request()->routeIs('analytics.fees') ? 'active' : '' }}">💰 Fee Analytics</a></li>
                        <li><a href="{{ route('analytics.attendance') }}" class="{{ request()->routeIs('analytics.attendance') ? 'active' : '' }}">📅 Attendance Analytics</a></li>
                        <li><a href="{{ route('analytics.teachers') }}"   class="{{ request()->routeIs('analytics.teachers') ? 'active' : '' }}">👩‍🏫 Teacher Performance</a></li>
                        <li><a href="{{ route('analytics.expenses') }}"   class="{{ request()->routeIs('analytics.expenses') ? 'active' : '' }}">💳 Expense Report</a></li>
                    </ul>
                </li>

                {{-- Attendance --}}

                <li class="submenu {{ request()->is('attendance*') ? 'active' : '' }}">
                    <a href="#"><i class="fas fa-calendar-check"></i> <span> Attendance</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ route('attendance.index') }}" class="{{ request()->routeIs('attendance.index') ? 'active' : '' }}">Daily Attendance</a></li>
                        <li><a href="{{ route('attendance.report') }}" class="{{ request()->routeIs('attendance.report') ? 'active' : '' }}">Monthly Report</a></li>
                        <li><a href="{{ route('attendance.leaves') }}" class="{{ request()->routeIs('attendance.leaves') ? 'active' : '' }}">Leave Applications</a></li>
                        <li><a href="{{ route('attendance.qr') }}" class="{{ request()->routeIs('attendance.qr') ? 'active' : '' }}">QR Attendance</a></li>
                        <li><a href="{{ route('attendance.biometric') }}" class="{{ request()->routeIs('attendance.biometric') ? 'active' : '' }}">Biometric Integration</a></li>
                    </ul>
                </li>

                {{-- Examinations --}}
                <li class="submenu {{ request()->is('exams*') ? 'active' : '' }}">
                    <a href="#"><i class="fas fa-clipboard-list"></i> <span> Examinations</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ route('school.exams.index') }}" class="{{ request()->routeIs('school.exams.index') ? 'active' : '' }}">Exam List</a></li>
                        <li><a href="{{ route('school.exams.types') }}" class="{{ request()->routeIs('school.exams.types') ? 'active' : '' }}">Exam Types</a></li>
                        <li><a href="{{ route('school.exams.marks_entry') }}" class="{{ request()->routeIs('school.exams.marks_entry') ? 'active' : '' }}">Marks Entry</a></li>
                        <li><a href="{{ route('school.exams.grading') }}" class="{{ request()->routeIs('school.exams.grading') ? 'active' : '' }}">Grading System</a></li>
                        <li><a href="{{ route('school.exams.results') }}" class="{{ request()->routeIs('school.exams.results') ? 'active' : '' }}">Results</a></li>
                    </ul>
                </li>
                {{-- Events & Calendar --}}
                <li class="submenu {{ request()->is('events*') ? 'active' : '' }}">
                    <a href="#"><i class="fas fa-calendar-alt"></i> <span> Events & Calendar</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ route('events.calendar') }}"  class="{{ request()->routeIs('events.calendar') ? 'active' : '' }}">📅 Calendar</a></li>
                        <li><a href="{{ route('events.holidays') }}"  class="{{ request()->routeIs('events.holidays') ? 'active' : '' }}">🎉 Holiday List</a></li>
                        <li><a href="{{ route('events.index') }}"     class="{{ request()->routeIs('events.index') ? 'active' : '' }}">🎭 All Events</a></li>
                        <li><a href="{{ route('events.gallery') }}"   class="{{ request()->routeIs('events.gallery') ? 'active' : '' }}">📸 Photo Gallery</a></li>
                        <li><a href="{{ route('events.notices') }}"   class="{{ request()->routeIs('events.notices') ? 'active' : '' }}">📢 Notice Board</a></li>
                    </ul>
                </li>
                {{-- Homework & Assignments --}}

                <li class="submenu {{ request()->is('homework*') ? 'active' : '' }}">
                    <a href="#"><i class="fas fa-book-open"></i> <span> Homework</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ route('homework.index') }}" class="{{ request()->routeIs('homework.index') ? 'active' : '' }}">All Homework</a></li>
                        <li><a href="{{ route('homework.create') }}" class="{{ request()->routeIs('homework.create') ? 'active' : '' }}">Assign New</a></li>
                        <li><a href="{{ route('homework.submissions') }}" class="{{ request()->routeIs('homework.submissions') ? 'active' : '' }}">All Submissions</a></li>
                    </ul>
                </li>
                {{-- HR & Staff Management --}}

                <li class="submenu {{ request()->is('hr*') ? 'active' : '' }}">
                    <a href="#"><i class="fas fa-users-cog"></i> <span> HR & Staff</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ route('hr.staff.index') }}" class="{{ request()->routeIs('hr.staff.*') ? 'active' : '' }}">Staff Directory</a></li>
                        <li><a href="{{ route('hr.attendance') }}" class="{{ request()->routeIs('hr.attendance') ? 'active' : '' }}">Attendance</a></li>
                        <li><a href="{{ route('hr.leaves') }}" class="{{ request()->routeIs('hr.leaves') ? 'active' : '' }}">Leave Approval</a></li>
                        <li><a href="{{ route('hr.payroll') }}" class="{{ request()->routeIs('hr.payroll') ? 'active' : '' }}">Payroll</a></li>
                        <li><a href="{{ route('hr.salary.components') }}" class="{{ request()->routeIs('hr.salary.*') ? 'active' : '' }}">Salary Structure</a></li>
                        <li><a href="{{ route('hr.performance') }}" class="{{ request()->routeIs('hr.performance') ? 'active' : '' }}">Performance</a></li>
                    </ul>
                </li>

                {{-- Language & Translations --}}
                <li class="{{ request()->is('language*') ? 'active' : '' }}">
                    <a href="{{ route('language.index') }}" class="{{ request()->routeIs('language.*') ? 'active' : '' }}">
                        <i class="fas fa-language"></i> <span> {{ __('Language') }}</span>
                        @if(isset($currentLocale) && $currentLocale !== 'en')
                        <span class="badge ms-auto" style="background:#3D5EE1;font-size:.65rem">{{ strtoupper($currentLocale) }}</span>
                        @endif
                    </a>
                </li>

                {{-- Security Layer --}}
                <li class="submenu {{ request()->is('security*') ? 'active' : '' }}">
                    <a href="#"><i class="fas fa-shield-alt"></i> <span> Security</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ route('security.dashboard') }}"     class="{{ request()->routeIs('security.dashboard') ? 'active' : '' }}">🛡️ Dashboard</a></li>
                        <li><a href="{{ route('security.roles') }}"         class="{{ request()->routeIs('security.roles') ? 'active' : '' }}">👤 Roles & Permissions</a></li>
                        <li><a href="{{ route('security.login_history') }}" class="{{ request()->routeIs('security.login_history') ? 'active' : '' }}">🕐 Login History</a></li>
                        <li><a href="{{ route('security.activity_log') }}"  class="{{ request()->routeIs('security.activity_log') ? 'active' : '' }}">📋 Activity Log</a></li>
                        <li><a href="{{ route('security.ip_restrictions') }}" class="{{ request()->routeIs('security.ip_restrictions') ? 'active' : '' }}">🌐 IP Rules</a></li>
                        <li><a href="{{ route('security.two_factor') }}"    class="{{ request()->routeIs('security.two_factor') ? 'active' : '' }}">🔐 2FA Setup</a></li>
                        <li><a href="{{ route('security.settings') }}"      class="{{ request()->routeIs('security.settings') ? 'active' : '' }}">⚙️ Security Settings</a></li>
                    </ul>
                </li>

                {{-- Fee Management --}}


                <li class="submenu {{ request()->is('fees*') ? 'active' : '' }}">
                    <a href="#"><i class="fas fa-file-invoice-dollar"></i> <span> Fee Management</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li class="submenu">
                            <a href="#">⚙️ Structure <span class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="{{ route('fees.structures.index') }}" class="{{ request()->routeIs('fees.structures.index') ? 'active' : '' }}">Fee Structure</a></li>
                                <li><a href="{{ route('fees.types.index') }}" class="{{ request()->routeIs('fees.types.index') ? 'active' : '' }}">Fee Types</a></li>
                                <li><a href="{{ route('fees.scholarships.index') }}" class="{{ request()->routeIs('fees.scholarships.index') ? 'active' : '' }}">Scholarships</a></li>
                                <li><a href="{{ route('fees.allocations.create') }}" class="{{ request()->routeIs('fees.allocations.create') ? 'active' : '' }}">Assign Fees</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#">💳 Collection <span class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="{{ route('fees.collections.index') }}" class="{{ request()->routeIs('fees.collections.index') ? 'active' : '' }}">Collect Payment</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#">📊 Reports <span class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="{{ route('fees.reports.pending') }}" class="{{ request()->routeIs('fees.reports.pending') ? 'active' : '' }}">Pending Fees</a></li>
                                <li><a href="{{ route('fees.reports.daily') }}" class="{{ request()->routeIs('fees.reports.daily') ? 'active' : '' }}">Daily Collection</a></li>
                                <li><a href="{{ route('fees.reports.defaulters') }}" class="{{ request()->routeIs('fees.reports.defaulters') ? 'active' : '' }}">Defaulters List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>


                {{-- Reports --}}
                <li class="submenu {{ request()->is('reports*') ? 'active' : '' }}">
                    <a href="#"><i class="fas fa-chart-line"></i> <span> Reports</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ route('reports.fees') }}" class="{{ request()->routeIs('reports.fees') ? 'active' : '' }}">Fee Reports</a></li>
                        <li><a href="{{ route('reports.attendance') }}" class="{{ request()->routeIs('reports.attendance') ? 'active' : '' }}">Attendance Report</a></li>
                        <li><a href="{{ route('reports.results') }}" class="{{ request()->routeIs('reports.results') ? 'active' : '' }}">Exam Results</a></li>
                    </ul>
                </li>

                {{-- Accounts Management --}}
                <li class="submenu {{ request()->is('accounts*') ? 'active' : '' }}">
                    <a href="#"><i class="fas fa-calculator"></i> <span> Accounts</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ route('accounts.dashboard') }}" class="{{ request()->routeIs('accounts.dashboard') ? 'active' : '' }}">Dashboard</a></li>
                        <li><a href="{{ route('accounts.income.index') }}" class="{{ request()->routeIs('accounts.income.*') ? 'active' : '' }}">Income Register</a></li>
                        <li><a href="{{ route('accounts.expense.index') }}" class="{{ request()->routeIs('accounts.expense.*') ? 'active' : '' }}">Expense Register</a></li>
                        <li><a href="{{ route('accounts.ledger') }}" class="{{ request()->routeIs('accounts.ledger') ? 'active' : '' }}">General Ledger</a></li>
                        <li><a href="{{ route('accounts.heads.index') }}" class="{{ request()->routeIs('accounts.heads.*') ? 'active' : '' }}">Chart of Accounts</a></li>
                        <li><a href="{{ route('accounts.budget.index') }}" class="{{ request()->routeIs('accounts.budget.*') ? 'active' : '' }}">Budget vs Actual</a></li>
                        <li><a href="{{ route('accounts.gst_report') }}" class="{{ request()->routeIs('accounts.gst_report') ? 'active' : '' }}">GST Report</a></li>
                        <li><a href="{{ route('accounts.balance_sheet') }}" class="{{ request()->routeIs('accounts.balance_sheet') ? 'active' : '' }}">Balance Sheet</a></li>
                    </ul>
                </li>

                {{-- Settings --}}
                <li class="{{ request()->routeIs('school.settings.index') ? 'active' : '' }}">
                    <a href="{{ route('school.settings.index') }}"><i class="fas fa-cog"></i> <span>Settings</span></a>
                </li>

                @endunlessrole

                {{-- ═══════════════════════════════════════ --}}
                {{-- SUPER ADMIN SECTION                     --}}
                {{-- ═══════════════════════════════════════ --}}
                @hasrole('super-admin')
                <li class="menu-title"><span>Super Admin Control</span></li>

                {{-- Dashboard --}}
                <li class="{{ request()->routeIs('superadmin.dashboard.index') ? 'active' : '' }}">
                    <a href="{{ route('superadmin.dashboard.index') }}"><i class="fas fa-tachometer-alt"></i> <span>Dashboard Overview</span></a>
                </li>

                <li class="menu-title"><span>SaaS Management</span></li>

                {{-- School Management --}}
                <li class="submenu {{ request()->is('superadmin/schools*') ? 'active' : '' }}">
                    <a href="#"><i class="fas fa-university"></i> <span> School Management</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ route('superadmin.schools.index') }}" class="{{ request()->routeIs('superadmin.schools.index') ? 'active' : '' }}">All Schools</a></li>
                        <li><a href="{{ route('superadmin.schools.create') }}" class="{{ request()->routeIs('superadmin.schools.create') ? 'active' : '' }}">Add New School</a></li>
                        <li><a href="{{ route('superadmin.schools.status') }}" class="{{ request()->routeIs('superadmin.schools.status') ? 'active' : '' }}">Status Control</a></li>
                    </ul>
                </li>

                {{-- Subscriptions & Billing --}}
                <li class="submenu {{ request()->is('superadmin/subscriptions*') || request()->is('superadmin/plans*') || request()->is('superadmin/invoices*') || request()->is('superadmin/coupons*') ? 'active' : '' }}">
                    <a href="#"><i class="fas fa-file-invoice-dollar"></i> <span> Subscriptions & Billing</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ route('superadmin.plans.index') }}" class="{{ request()->routeIs('superadmin.plans.*') ? 'active' : '' }}">Subscription Plans</a></li>
                        <li><a href="{{ route('superadmin.subscriptions.index') }}" class="{{ request()->routeIs('superadmin.subscriptions.*') ? 'active' : '' }}">Active Subscriptions</a></li>
                        <li><a href="{{ route('superadmin.invoices.index') }}" class="{{ request()->routeIs('superadmin.invoices.*') ? 'active' : '' }}">Invoices & GST</a></li>
                        <li><a href="{{ route('superadmin.coupons.index') }}" class="{{ request()->routeIs('superadmin.coupons.*') ? 'active' : '' }}">Discount Coupons</a></li>
                    </ul>
                </li>

                {{-- Module Management --}}
                <li class="submenu {{ request()->is('superadmin/modules*') ? 'active' : '' }}">
                    <a href="#"><i class="fas fa-cubes"></i> <span> Module Management</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ route('superadmin.modules.index') }}" class="{{ request()->routeIs('superadmin.modules.index') ? 'active' : '' }}">Global Toggles</a></li>
                        <li><a href="{{ route('superadmin.modules.store') }}" class="{{ request()->routeIs('superadmin.modules.store') ? 'active' : '' }}">Add-on Store</a></li>
                    </ul>
                </li>

                {{-- Access & Roles --}}
                <li class="submenu {{ request()->is('superadmin/staff*') ? 'active' : '' }}">
                    <a href="#"><i class="fas fa-user-shield"></i> <span> Access & Roles</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ route('superadmin.staff.index') }}" class="{{ request()->routeIs('superadmin.staff.*') ? 'active' : '' }}">Manage Staff</a></li>
                        <li><a href="{{ route('superadmin.roles.matrix') }}" class="{{ request()->routeIs('superadmin.roles.matrix') ? 'active' : '' }}">Permission Matrix</a></li>
                    </ul>
                </li>

                {{-- CRM & Support --}}
                <li class="{{ request()->routeIs('superadmin.leads.*') ? 'active' : '' }}">
                    <a href="{{ route('superadmin.leads.index') }}"><i class="fas fa-bullseye"></i> <span>Sales & CRM</span></a>
                </li>
                <li class="{{ request()->routeIs('superadmin.tickets.*') ? 'active' : '' }}">
                    <a href="{{ route('superadmin.tickets.index') }}"><i class="fas fa-life-ring"></i> <span>Support Tickets</span></a>
                </li>
                <li class="{{ request()->routeIs('superadmin.communication.*') ? 'active' : '' }}">
                    <a href="{{ route('superadmin.communication.index') }}"><i class="fas fa-envelope-open-text"></i> <span>Communication</span></a>
                </li>
                <li class="{{ request()->routeIs('superadmin.finance.*') ? 'active' : '' }}">
                    <a href="{{ route('superadmin.finance.reports') }}"><i class="fas fa-chart-pie"></i> <span>Financial Reports</span></a>
                </li>

                <li class="menu-title"><span>DevOps & Infrastructure</span></li>

                <li class="{{ request()->routeIs('superadmin.infrastructure.*') ? 'active' : '' }}">
                    <a href="{{ route('superadmin.infrastructure.monitoring') }}"><i class="fas fa-server"></i> <span>Server Monitoring</span></a>
                </li>
                <li class="{{ request()->routeIs('superadmin.security.*') ? 'active' : '' }}">
                    <a href="{{ route('superadmin.security.center') }}"><i class="fas fa-shield-alt"></i> <span>Security Center</span></a>
                </li>
                <li class="{{ request()->routeIs('superadmin.settings.*') ? 'active' : '' }}">
                    <a href="{{ route('superadmin.settings.index') }}"><i class="fas fa-cogs"></i> <span>System Config</span></a>
                </li>
                <li class="{{ request()->routeIs('superadmin.api.*') ? 'active' : '' }}">
                    <a href="{{ route('superadmin.api.webhooks') }}"><i class="fas fa-code-branch"></i> <span>API & Webhooks</span></a>
                </li>
                <li class="{{ request()->routeIs('superadmin.logs.*') ? 'active' : '' }}">
                    <a href="{{ route('superadmin.logs.system') }}"><i class="fas fa-terminal"></i> <span>System Logs</span></a>
                </li>
                <li class="{{ request()->routeIs('superadmin.developer.*') ? 'active' : '' }}">
                    <a href="{{ route('superadmin.developer.tools') }}"><i class="fas fa-laptop-code"></i> <span>Developer Tools</span></a>
                </li>
                <li class="{{ request()->routeIs('superadmin.localization.*') ? 'active' : '' }}">
                    <a href="{{ route('superadmin.localization.index') }}"><i class="fas fa-globe-asia"></i> <span>Localization</span></a>
                </li>

                @endhasrole

            </ul>
        </div>
    </div>
</div>
