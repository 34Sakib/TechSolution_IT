<header class="header d-flex justify-content-between align-items-center px-3 py-2 bg-light shadow-sm">
    <!-- Left side: Sidebar toggle -->
    <div class="header-left d-flex align-items-center">
        <button class="toggle-sidebar btn btn-light d-lg-none me-3" type="button" id="mobileSidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="header-title d-none d-md-block">
            <h5 class="mb-0 fw-bold text-primary">Admin Dashboard</h5>
        </div>
    </div>

    <!-- Right side: Notifications + User dropdown -->
    <div class="header-right d-flex align-items-center">

        <!-- User dropdown -->
        <div class="dropdown user-dropdown">
            <button class="btn dropdown-toggle d-flex align-items-center" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="user-avatar rounded-circle d-flex justify-content-center align-items-center">
                    {{ strtoupper(substr(Auth::guard('admin')->user()->name, 0, 2)) }}
                </div>
                <div class="user-details ms-2 text-start d-none d-md-block">
                    <div class="user-name fw-bold">
                        {{ Auth::guard('admin')->user()->name }}
                    </div>
                    <small class="text-muted">Administrator</small>
                </div>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <li><h6 class="dropdown-header">{{ Auth::guard('admin')->user()->name }}</h6></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="#">
                        <i class="fas fa-user me-2"></i> Profile
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        <i class="fas fa-cog me-2"></i> Settings
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

@push('styles')
<style>
    .user-avatar {
        width: 40px;
        height: 40px;
        background-color: #4e73df;
        font-weight: bold;
        font-size: 1rem;
        text-transform: uppercase;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        transition: background-color 0.3s ease;
        flex-shrink: 0;
    }

    .user-avatar:hover {
        background-color: #2e59d9;
    }

    .notification-badge {
        font-size: 0.7rem;
        padding: 0.2em 0.4em;
    }

    .header {
        background-color: #fff;
        position: sticky;
        top: 0;
        z-index: 1000;
        min-height: 70px;
    }
    
    .header-left {
        flex: 1;
    }
    
    .header-title h5 {
        font-size: 1.1rem;
        margin: 0;
    }
    
    .user-dropdown .dropdown-toggle {
        padding: 8px 12px;
        border-radius: 8px;
        transition: all 0.3s ease;
        background: transparent;
        border: 1px solid transparent;
    }
    
    .user-dropdown .dropdown-toggle:hover {
        background: rgba(78, 115, 223, 0.1);
        border-color: rgba(78, 115, 223, 0.3);
    }
    
    .user-details .user-name {
        font-size: 0.9rem;
        line-height: 1.2;
    }
    
    .user-details small {
        font-size: 0.75rem;
    }
    
    .notification-dropdown button {
        padding: 8px 12px;
        border-radius: 8px;
        position: relative;
    }
    
    .dropdown-menu {
        border: none;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        border-radius: 0.5rem;
        margin-top: 0.5rem;
    }
    
    .dropdown-header {
        font-weight: 600;
        color: #6c757d;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .dropdown-item {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        transition: all 0.2s ease;
    }
    
    .dropdown-item:hover {
        background-color: #f8f9fa;
        transform: translateX(2px);
    }
    
    .dropdown-item i {
        width: 16px;
        text-align: center;
    }
    
    /* Mobile responsive adjustments */
    @media (max-width: 768px) {
        .header {
            padding: 0.5rem 1rem;
            min-height: 60px;
        }
        
        .user-avatar {
            width: 35px;
            height: 35px;
            font-size: 0.875rem;
        }
        
        .header-right {
            gap: 0.5rem;
        }
        
        .toggle-sidebar {
            padding: 6px 10px;
        }
    }
    
    @media (max-width: 576px) {
        .header {
            padding: 0.5rem;
        }
        
        .user-avatar {
            width: 32px;
            height: 32px;
            font-size: 0.8rem;
        }
        
        .user-dropdown .dropdown-toggle {
            padding: 6px 8px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Enable Bootstrap dropdowns
        var dropdownElementList = [].slice.call(document.querySelectorAll('[data-bs-toggle="dropdown"]'));
        var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
            return new bootstrap.Dropdown(dropdownToggleEl);
        });
        
        // Mobile sidebar toggle
        const mobileSidebarToggle = document.getElementById('mobileSidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        
        if (mobileSidebarToggle) {
            mobileSidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('mobile-open');
                sidebarOverlay.classList.toggle('active');
                
                // Prevent body scroll when sidebar is open on mobile
                if (sidebar.classList.contains('mobile-open')) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = '';
                }
            });
        }
        
        // Close sidebar when clicking overlay
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', function() {
                sidebar.classList.remove('mobile-open');
                sidebarOverlay.classList.remove('active');
                document.body.style.overflow = '';
            });
        }
        
        // Handle logout form submission
        const logoutForm = document.getElementById('logout-form');
        if (logoutForm) {
            logoutForm.addEventListener('submit', function(e) {
                e.preventDefault();
                this.submit();
            });
        }
        
        // Add smooth transitions for dropdown items
        const dropdownItems = document.querySelectorAll('.dropdown-item');
        dropdownItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(2px)';
            });
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
            });
        });
    });
</script>
@endpush
