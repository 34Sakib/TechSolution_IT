<header class="header d-flex justify-content-between align-items-center px-3 py-2 bg-light shadow-sm">
    <!-- Left side: Sidebar toggle -->
    <div class="header-left">
        <button class="toggle-sidebar btn btn-light">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <!-- Right side: Notifications + User dropdown -->
    <div class="header-right d-flex align-items-center">


        <!-- User dropdown -->
        <div class="dropdown user-dropdown">
            <button class="btn dropdown-toggle d-flex align-items-center" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="user-avatar rounded-circle d-flex justify-content-center align-items-center">
                    {{ strtoupper(substr(Auth::guard('admin')->user()->name, 0, 2)) }}
                </div>
                <div class="user-details ms-2 text-start">
                    <div class="user-name fw-bold">
                        {{ Auth::guard('admin')->user()->name }}
                    </div>
                </div>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profile</a></li>
                <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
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
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Enable Bootstrap dropdowns
        var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
        var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
            return new bootstrap.Dropdown(dropdownToggleEl);
        });
    });
</script>
@endpush
