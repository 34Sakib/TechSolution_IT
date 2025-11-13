    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-code me-2"></i> TechSolutions</h3>
        </div>
        <div class="sidebar-menu">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                
                <!-- User Management -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                        <i class="fas fa-users"></i>
                        <span>Users Management</span>
                        @php
                            $userCount = \App\Models\User::count();
                        @endphp
                        <span class="badge bg-primary ms-2">{{ $userCount }}</span>
                    </a>
                </li>
                
                <!-- Projects -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}" href="{{ route('admin.projects.index') }}">
                        <i class="fas fa-project-diagram"></i>
                        <span>Projects</span>
                        @php
                            $projectCount = \App\Models\Project::count();
                        @endphp
                        <span class="badge bg-primary ms-2">{{ $projectCount }}</span>
                    </a>
                </li>
                
                <!-- Team Members -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.team-members.*') ? 'active' : '' }}" href="{{ route('admin.team-members.index') }}">
                        <i class="fas fa-users-cog"></i>
                        <span>Team Members</span>
                        @php
                            $teamMemberCount = \App\Models\TeamMember::count();
                        @endphp
                        <span class="badge bg-primary ms-2">{{ $teamMemberCount }}</span>
                    </a>
                </li>
                
                <!-- Services -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}">
                        <i class="fas fa-cogs"></i>
                        <span>Services</span>
                        @php
                            $serviceCount = \App\Models\Service::count();
                        @endphp
                        <span class="badge bg-primary ms-2">{{ $serviceCount }}</span>
                    </a>
                </li>
                
                <!-- Reports -->
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-chart-bar"></i>
                        <span>Reports</span>
                    </a>
                </li>
                
                <!-- Settings Dropdown -->
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" href="#settingsSubmenu" role="button" aria-expanded="false">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                        <i class="fas fa-chevron-down float-end mt-1"></i>
                    </a>
                    <div class="collapse" id="settingsSubmenu">
                        <ul class="nav flex-column ms-4">
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="fas fa-user-cog"></i>
                                    <span>User Settings</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="fas fa-shield-alt"></i>
                                    <span>Security</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                
                <!-- Help & Support -->
                <li class="nav-item mt-auto">
                    <a class="nav-link" href="#">
                        <i class="fas fa-question-circle"></i>
                        <span>Help & Support</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>