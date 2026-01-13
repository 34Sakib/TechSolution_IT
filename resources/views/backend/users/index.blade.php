@extends('backend.layouts.master')

@section('title', 'Manage Users')

@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<style>
    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #4e73df;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
    }
    .modal-dialog {
        max-width: 95%;
    }
    @media (min-width: 992px) {
        .modal-dialog {
            max-width: 800px;
        }
    }
    
    /* Responsive styles */
    @media (max-width: 768px) {
        .main-content {
            padding: 1rem 0.5rem;
        }
        
        .card {
            margin-bottom: 1rem;
            border-radius: 0.5rem;
        }
        
        .card-body {
            padding: 1rem;
        }
        
        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 1rem;
            align-items: stretch !important;
        }
        
        .d-flex.justify-content-between h4 {
            text-align: center;
            margin-bottom: 0;
        }
        
        /* DataTables responsive */
        .dataTables_wrapper {
            overflow-x: auto;
        }
        
        #usersTable {
            font-size: 0.875rem;
        }
        
        #usersTable th,
        #usersTable td {
            padding: 0.5rem;
            white-space: nowrap;
        }
        
        /* Hide less important columns on mobile */
        @media (max-width: 576px) {
            #usersTable th:nth-child(5),
            #usersTable td:nth-child(5),
            #usersTable th:nth-child(6),
            #usersTable td:nth-child(6) {
                display: none;
            }
        }
        
        /* Modal responsive */
        .modal-dialog {
            margin: 0.5rem;
            max-width: calc(100% - 1rem);
        }
        
        .modal-body {
            padding: 1rem;
            max-height: calc(100vh - 200px);
            overflow-y: auto;
        }
        
        .modal-footer {
            padding: 0.75rem 1rem;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        
        .modal-footer .btn {
            flex: 1;
            min-width: 100px;
        }
        
        /* Form responsive */
        .row {
            margin: 0;
        }
        
        .row .col-md-6,
        .row .col-md-12 {
            padding: 0 0.25rem;
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            font-size: 0.875rem;
        }
        
        .form-label {
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }
        
        /* Button responsive */
        .btn {
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
        }
        
        .btn-sm {
            font-size: 0.75rem;
            padding: 0.375rem 0.75rem;
        }
        
        /* User avatar responsive */
        .user-avatar {
            width: 30px;
            height: 30px;
            font-size: 0.75rem;
        }
        
        /* User info responsive */
        .d-flex.gap-2 {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 0.25rem;
        }
        
        /* Action buttons responsive */
        .btn-group-vertical {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }
        
        .btn-group-vertical .btn {
            margin-bottom: 0.25rem;
        }
        
        /* Badge responsive */
        .badge {
            font-size: 0.65rem;
            padding: 0.25rem 0.5rem;
        }
    }
    
    @media (max-width: 480px) {
        .container-fluid {
            padding-left: 0.5rem;
            padding-right: 0.5rem;
        }
        
        h4 {
            font-size: 1.1rem;
        }
        
        .modal-header h5 {
            font-size: 1rem;
        }
        
        .form-control {
            padding: 0.375rem 0.5rem;
        }
        
        .btn {
            font-size: 0.8rem;
            padding: 0.375rem 0.75rem;
        }
        
        .btn-sm {
            font-size: 0.7rem;
            padding: 0.25rem 0.5rem;
        }
        
        /* Hide more columns on very small screens */
        @media (max-width: 480px) {
            #usersTable th:nth-child(4),
            #usersTable td:nth-child(4) {
                display: none;
            }
        }
        
        /* Stack action buttons vertically on very small screens */
        .btn-group-vertical {
            width: 100%;
        }
        
        .btn-group-vertical .btn {
            width: 100%;
        }
        
        /* User avatar smaller on very small screens */
        .user-avatar {
            width: 25px;
            height: 25px;
            font-size: 0.65rem;
        }
    }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <h4>Users Management</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
                <i class="fas fa-plus"></i> Add User
            </button>
        </div>

        <div class="card shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle" id="usersTable">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Roles</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th width="100">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr
                            data-id="{{ $user->id }}"
                            data-name="{{ $user->name }}"
                            data-email="{{ $user->email }}"
                            data-active="{{ $user->is_active }}"
                            data-roles='@json($user->roles->pluck("id"))'
                        >
                            <td>{{ $user->id }}</td>
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $user->name }}</strong><br>
                                        <small class="text-muted">
                                            {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never' }}
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @foreach($user->roles as $role)
                                    <span class="badge bg-primary">{{ $role->name }}</span>
                                @endforeach
                            </td>
                            <td>
                                <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="text-center">
                                <button class="btn btn-info btn-sm editBtn">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-danger btn-sm deleteBtn">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

{{-- CREATE MODAL --}}
<div class="modal fade" id="createUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5>Create User</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label>Name</label>
                        <input class="form-control" name="name" required>
                    </div>
                    <div class="col-md-6">
                        <label>Email</label>
                        <input class="form-control" name="email" type="email" required>
                    </div>
                    <div class="col-md-6">
                        <label>Password</label>
                        <input class="form-control" name="password" type="password" required>
                    </div>
                    <div class="col-md-6">
                        <label>Confirm Password</label>
                        <input class="form-control" name="password_confirmation" type="password" required>
                    </div>
                    <div class="col-12">
                        <label>Roles</label>
                        <div class="row">
                            @foreach($roles as $role)
                            <div class="col-6 col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->id }}">
                                    <label class="form-check-label">{{ $role->name }}</label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1">
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- EDIT MODAL --}}
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form id="editForm" method="POST" data-ajax-form>
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5>Edit User</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3">
                    <input type="hidden" id="editUserId">
                    <div class="col-md-6">
                        <label>Name</label>
                        <input class="form-control" name="name" id="editName">
                    </div>
                    <div class="col-md-6">
                        <label>Email</label>
                        <input class="form-control" name="email" id="editEmail">
                    </div>
                    <div class="col-md-6">
                        <label>Password</label>
                        <input class="form-control" name="password" type="password">
                    </div>
                    <div class="col-md-6">
                        <label>Confirm Password</label>
                        <input class="form-control" name="password_confirmation" type="password">
                    </div>
                    <div class="col-12">
                        <label>Roles</label>
                        <div class="row">
                            @foreach($roles as $role)
                            <div class="col-6 col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input edit-role" type="checkbox" name="roles[]" value="{{ $role->id }}">
                                    <label class="form-check-label">{{ $role->name }}</label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editActive">
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- DELETE MODAL --}}
<div class="modal fade" id="deleteUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="deleteForm" method="POST" data-ajax-form>
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5>Delete User</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this user?
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Custom Scripts -->
<script src="{{ asset('backend/js/users.js') }}"></script>
@endpush
