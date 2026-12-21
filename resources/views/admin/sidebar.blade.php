<!-- Admin navigation -->
@php
    $currentAdmin = Auth('admin')->user();
    $isCommunicationsUser = $currentAdmin->type === 'Client Communications';
    $canManageOperations = in_array($currentAdmin->type, ['Super Admin', 'Admin'], true);
    $isSuperAdmin = $currentAdmin->type === 'Super Admin';
@endphp
<div class="sidebar sidebar-style-2" data-background-color="{{ $currentAdmin->dashboard_style }}">
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <div class="user">
                <div class="info">
                    <a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
                        <span>
                            {{ $currentAdmin->firstName }} {{ $currentAdmin->lastName }}
                            <span class="user-level">{{ $currentAdmin->type }}</span>
                        </span>
                    </a>
                </div>
            </div>

            <ul class="nav nav-primary">
                <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i><p>Dashboard</p></a>
                </li>

                @if ($isCommunicationsUser)
                    <li class="nav-item {{ request()->routeIs('admin.cases', 'admin.cases.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.cases') }}"><i class="fa fa-folder-open"></i><p>Recovery Cases</p></a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('admin.email-inbox.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.email-inbox.index') }}"><i class="fa fa-inbox"></i><p>Mailbox Inbox</p></a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('emailservices') ? 'active' : '' }}">
                        <a href="{{ route('emailservices') }}"><i class="fa fa-paper-plane"></i><p>Email Services</p></a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('admin.support-tickets.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.support-tickets.index') }}">
                            <i class="fa fa-envelope"></i><p>Support Tickets</p>
                            @php $openTickets = \App\Models\SupportTicket::where('status', 'open')->count(); @endphp
                            @if ($openTickets > 0)<span class="badge badge-info float-right">{{ $openTickets }}</span>@endif
                        </a>
                    </li>
                @elseif ($canManageOperations)
                    @php
                        $clientRoutes = ['admin.cases', 'admin.cases.*', 'manageusers', 'viewuser', 'kyc', 'viewkyc', 'admin.team-members.*', 'admin.support-tickets.*'];
                        $financeRoutes = ['plans', 'newplan', 'activeinvestments', 'mdeposits', 'mwithdrawals', 'paymentview'];
                        $crmRoutes = ['calendar', 'task', 'mtask', 'viewtask', 'leads', 'leadsassign', 'customer', 'agents', 'viewagent'];
                        $platformRoutes = ['tsettings', 'tacnts', 'signals', 'signal.subs', 'courses', 'lessons', 'categories'];
                        $contentRoutes = ['frontpage', 'termspolicy'];
                        $settingsRoutes = ['appsettingshow', 'paymentview', 'ipaddress', 'allipaddress', 'refsetshow', 'subview'];
                    @endphp

                    <li class="nav-item {{ request()->routeIs(...$clientRoutes) ? 'active' : '' }}">
                        <a data-toggle="collapse" href="#adminClients" aria-expanded="{{ request()->routeIs(...$clientRoutes) ? 'true' : 'false' }}">
                            <i class="fas fa-users"></i><p>Clients &amp; Cases</p><span class="caret"></span>
                        </a>
                        <div class="collapse {{ request()->routeIs(...$clientRoutes) ? 'show' : '' }}" id="adminClients">
                            <ul class="nav nav-collapse">
                                <li class="{{ request()->routeIs('admin.cases', 'admin.cases.*') ? 'active' : '' }}">
                                    <a href="{{ route('admin.cases') }}"><span class="sub-item">Recovery Cases</span>
                                        @php $newCases = \App\Models\FraudCase::where('status', 'new')->count(); @endphp
                                        @if ($newCases > 0)<span class="badge badge-warning float-right">{{ $newCases }}</span>@endif
                                    </a>
                                </li>
                                <li class="{{ request()->routeIs('manageusers', 'viewuser') ? 'active' : '' }}"><a href="{{ route('manageusers') }}"><span class="sub-item">Manage Clients</span></a></li>
                                <li class="{{ request()->routeIs('kyc', 'viewkyc') ? 'active' : '' }}"><a href="{{ route('kyc') }}"><span class="sub-item">KYC Applications</span></a></li>
                                <li class="{{ request()->routeIs('admin.support-tickets.*') ? 'active' : '' }}">
                                    <a href="{{ route('admin.support-tickets.index') }}"><span class="sub-item">Support Tickets</span>
                                        @php $openTickets = \App\Models\SupportTicket::where('status', 'open')->count(); @endphp
                                        @if ($openTickets > 0)<span class="badge badge-info float-right">{{ $openTickets }}</span>@endif
                                    </a>
                                </li>
                                <li class="{{ request()->routeIs('admin.team-members.*') ? 'active' : '' }}"><a href="{{ route('admin.team-members.index') }}"><span class="sub-item">Team Members</span></a></li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item {{ request()->routeIs('admin.email-inbox.*', 'emailservices') ? 'active' : '' }}">
                        <a data-toggle="collapse" href="#adminCommunications" aria-expanded="{{ request()->routeIs('admin.email-inbox.*', 'emailservices') ? 'true' : 'false' }}">
                            <i class="fas fa-envelope"></i><p>Communications</p><span class="caret"></span>
                        </a>
                        <div class="collapse {{ request()->routeIs('admin.email-inbox.*', 'emailservices') ? 'show' : '' }}" id="adminCommunications">
                            <ul class="nav nav-collapse">
                                <li class="{{ request()->routeIs('admin.email-inbox.*') ? 'active' : '' }}"><a href="{{ route('admin.email-inbox.index') }}"><span class="sub-item">Mailbox Inbox</span></a></li>
                                <li class="{{ request()->routeIs('emailservices') ? 'active' : '' }}"><a href="{{ route('emailservices') }}"><span class="sub-item">Email Services</span></a></li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item {{ request()->routeIs(...$financeRoutes) ? 'active' : '' }}">
                        <a data-toggle="collapse" href="#adminFinance" aria-expanded="{{ request()->routeIs(...$financeRoutes) ? 'true' : 'false' }}">
                            <i class="fas fa-chart-line"></i><p>Finance</p><span class="caret"></span>
                        </a>
                        <div class="collapse {{ request()->routeIs(...$financeRoutes) ? 'show' : '' }}" id="adminFinance">
                            <ul class="nav nav-collapse">
                                <li class="{{ request()->routeIs('plans', 'newplan') ? 'active' : '' }}"><a href="{{ route('plans') }}"><span class="sub-item">Investment Plans</span></a></li>
                                <li class="{{ request()->routeIs('newplan') ? 'active' : '' }}"><a href="{{ route('newplan') }}"><span class="sub-item">Create Investment Plan</span></a></li>
                                <li class="{{ request()->routeIs('activeinvestments') ? 'active' : '' }}"><a href="{{ route('activeinvestments') }}"><span class="sub-item">Active Investments</span></a></li>
                                <li class="{{ request()->routeIs('mdeposits') ? 'active' : '' }}"><a href="{{ route('mdeposits') }}"><span class="sub-item">Deposits</span></a></li>
                                <li class="{{ request()->routeIs('mwithdrawals') ? 'active' : '' }}"><a href="{{ route('mwithdrawals') }}"><span class="sub-item">Withdrawals</span></a></li>
                                <li class="{{ request()->routeIs('paymentview') ? 'active' : '' }}"><a href="{{ route('paymentview') }}"><span class="sub-item">Payment Settings</span></a></li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item {{ request()->routeIs(...$crmRoutes) ? 'active' : '' }}">
                        <a data-toggle="collapse" href="#adminCrm" aria-expanded="{{ request()->routeIs(...$crmRoutes) ? 'true' : 'false' }}">
                            <i class="fas fa-tasks"></i><p>CRM &amp; Team</p><span class="caret"></span>
                        </a>
                        <div class="collapse {{ request()->routeIs(...$crmRoutes) ? 'show' : '' }}" id="adminCrm">
                            <ul class="nav nav-collapse">
                                <li class="{{ request()->routeIs('calendar') ? 'active' : '' }}"><a href="{{ route('calendar') }}"><span class="sub-item">Calendar</span></a></li>
                                <li class="{{ request()->routeIs('task', 'mtask', 'viewtask') ? 'active' : '' }}"><a href="{{ route($isSuperAdmin ? 'task' : 'viewtask') }}"><span class="sub-item">{{ $isSuperAdmin ? 'Tasks' : 'My Tasks' }}</span></a></li>
                                <li class="{{ request()->routeIs('leads', 'leadsassign', 'customer') ? 'active' : '' }}"><a href="{{ route('leads') }}"><span class="sub-item">Leads &amp; Customers</span></a></li>
                                <li class="{{ request()->routeIs('agents', 'viewagent') ? 'active' : '' }}"><a href="{{ route('agents') }}"><span class="sub-item">Agents</span></a></li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item {{ request()->routeIs(...$platformRoutes) ? 'active' : '' }}">
                        <a data-toggle="collapse" href="#adminPlatform" aria-expanded="{{ request()->routeIs(...$platformRoutes) ? 'true' : 'false' }}">
                            <i class="fas fa-layer-group"></i><p>Platform Tools</p><span class="caret"></span>
                        </a>
                        <div class="collapse {{ request()->routeIs(...$platformRoutes) ? 'show' : '' }}" id="adminPlatform">
                            <ul class="nav nav-collapse">
                                <li class="{{ request()->routeIs('tsettings') ? 'active' : '' }}"><a href="{{ route('tsettings') }}"><span class="sub-item">Trading Settings</span></a></li>
                                <li class="{{ request()->routeIs('tacnts') ? 'active' : '' }}"><a href="{{ route('tacnts') }}"><span class="sub-item">Trading Accounts</span></a></li>
                                <li class="{{ request()->routeIs('signals', 'signal.subs') ? 'active' : '' }}"><a href="{{ route('signals') }}"><span class="sub-item">Trading Signals</span></a></li>
                                <li class="{{ request()->routeIs('courses', 'lessons', 'categories') ? 'active' : '' }}"><a href="{{ route('courses') }}"><span class="sub-item">Courses &amp; Learning</span></a></li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item {{ request()->routeIs(...$contentRoutes) ? 'active' : '' }}">
                        <a data-toggle="collapse" href="#adminContent" aria-expanded="{{ request()->routeIs(...$contentRoutes) ? 'true' : 'false' }}">
                            <i class="fas fa-pencil-alt"></i><p>Website Content</p><span class="caret"></span>
                        </a>
                        <div class="collapse {{ request()->routeIs(...$contentRoutes) ? 'show' : '' }}" id="adminContent">
                            <ul class="nav nav-collapse">
                                <li class="{{ request()->routeIs('frontpage') ? 'active' : '' }}"><a href="{{ route('frontpage') }}"><span class="sub-item">Front Page Editor</span></a></li>
                                <li class="{{ request()->routeIs('termspolicy') ? 'active' : '' }}"><a href="{{ route('termspolicy') }}"><span class="sub-item">Privacy &amp; Terms</span></a></li>
                            </ul>
                        </div>
                    </li>

                    @if ($isSuperAdmin)
                        <li class="nav-item {{ request()->routeIs('addmanager', 'madmin') ? 'active' : '' }}">
                            <a data-toggle="collapse" href="#adminAccounts" aria-expanded="{{ request()->routeIs('addmanager', 'madmin') ? 'true' : 'false' }}">
                                <i class="fas fa-user-shield"></i><p>Admin Accounts</p><span class="caret"></span>
                            </a>
                            <div class="collapse {{ request()->routeIs('addmanager', 'madmin') ? 'show' : '' }}" id="adminAccounts">
                                <ul class="nav nav-collapse">
                                    <li class="{{ request()->routeIs('addmanager') ? 'active' : '' }}"><a href="{{ route('addmanager') }}"><span class="sub-item">Add Manager</span></a></li>
                                    <li class="{{ request()->routeIs('madmin') ? 'active' : '' }}"><a href="{{ route('madmin') }}"><span class="sub-item">Manage Admins</span></a></li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item {{ request()->routeIs(...$settingsRoutes) ? 'active' : '' }}">
                            <a data-toggle="collapse" href="#adminSettings" aria-expanded="{{ request()->routeIs(...$settingsRoutes) ? 'true' : 'false' }}">
                                <i class="fas fa-cog"></i><p>System Settings</p><span class="caret"></span>
                            </a>
                            <div class="collapse {{ request()->routeIs(...$settingsRoutes) ? 'show' : '' }}" id="adminSettings">
                                <ul class="nav nav-collapse">
                                    <li class="{{ request()->routeIs('appsettingshow') ? 'active' : '' }}"><a href="{{ route('appsettingshow') }}"><span class="sub-item">App &amp; Email Settings</span></a></li>
                                    <li class="{{ request()->routeIs('paymentview') ? 'active' : '' }}"><a href="{{ route('paymentview') }}"><span class="sub-item">Payment Settings</span></a></li>
                                    <li class="{{ request()->routeIs('refsetshow') ? 'active' : '' }}"><a href="{{ route('refsetshow') }}"><span class="sub-item">Referral Settings</span></a></li>
                                    <li class="{{ request()->routeIs('subview') ? 'active' : '' }}"><a href="{{ route('subview') }}"><span class="sub-item">Subscription Settings</span></a></li>
                                    <li class="{{ request()->routeIs('ipaddress', 'allipaddress') ? 'active' : '' }}"><a href="{{ route('ipaddress') }}"><span class="sub-item">IP Address Rules</span></a></li>
                                </ul>
                            </div>
                        </li>
                    @endif
                @endif

                <li class="nav-item {{ request()->routeIs('adminprofile', 'adminchangepassword') ? 'active' : '' }}">
                    <a href="{{ route('adminprofile') }}"><i class="fas fa-user-cog"></i><p>My Account</p></a>
                </li>
                <li class="nav-item {{ request()->routeIs('aboutonlinetrade') ? 'active' : '' }}">
                    <a href="{{ route('aboutonlinetrade') }}"><i class="fas fa-info-circle"></i><p>About Script</p></a>
                </li>
            </ul>
        </div>
    </div>
</div>
