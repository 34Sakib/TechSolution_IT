@extends('backend.layouts.master')

@push('styles')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    .chart-container {
        position: relative;
        height: 300px; /* Fixed height for the chart */
        width: 100%;
        min-height: 300px; /* Ensure minimum height */
    }
    
    .chart-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        margin-bottom: 20px;
        padding: 20px;
        height: 100%;
    }
    
    .charts-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }
    
    /* Responsive chart containers */
    @media (max-width: 992px) {
        .chart-container {
            height: 280px;
            min-height: 280px;
        }
        
        .charts-row {
            grid-template-columns: 1fr;
            gap: 15px;
        }
    }
    
    @media (max-width: 768px) {
        .chart-container {
            height: 250px;
            min-height: 250px;
        }
        
        .chart-card {
            padding: 15px;
            margin-bottom: 15px;
        }
        
        .chart-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .chart-title {
            font-size: 1rem;
        }
    }
    
    @media (max-width: 576px) {
        .chart-container {
            height: 200px;
            min-height: 200px;
        }
        
        .chart-card {
            padding: 12px;
        }
        
        .chart-header {
            margin-bottom: 10px;
        }
        
        .chart-title {
            font-size: 0.9rem;
        }
        
        /* Make chart controls responsive */
        .form-select-sm {
            font-size: 0.8rem;
            padding: 4px 8px;
        }
    }
    
    .chart-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        margin-bottom: 20px;
        padding: 20px;
    }
    
    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }
    
    .chart-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin: 0;
    }
    
    .stat-card {
        border-radius: 10px;
        color: white;
        padding: 20px;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 140px;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }
    
    .stat-icon {
        font-size: 2.5rem;
        opacity: 0.3;
        position: absolute;
        right: 20px;
        top: 20px;
        z-index: 1;
    }
    
    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        margin: 10px 0 5px;
        position: relative;
        z-index: 2;
    }
    
    .stat-label {
        font-size: 0.9rem;
        opacity: 0.9;
        margin-bottom: 10px;
        position: relative;
        z-index: 2;
    }
    
    .stat-change {
        font-size: 0.8rem;
        opacity: 0.9;
        display: flex;
        align-items: center;
        gap: 5px;
        position: relative;
        z-index: 2;
    }
    
    .stat-change.positive {
        color: #1cc88a;
    }
    
    .stat-change.negative {
        color: #e74a3b;
    }
    
    .progress {
        height: 10px;
        border-radius: 5px;
        background-color: rgba(255, 255, 255, 0.2);
        margin-top: auto;
        position: relative;
        z-index: 2;
    }
    
    .progress-bar {
        background-color: white;
    }
    
    .revenue-change {
        font-size: 0.9rem;
        margin-top: 5px;
        position: relative;
        z-index: 2;
    }
    
    .revenue-change.positive {
        color: #1cc88a;
    }
    
    .revenue-change.negative {
        color: #e74a3b;
    }
    
    /* Mobile responsive stat cards */
    @media (max-width: 768px) {
        .stat-card {
            padding: 15px;
            min-height: 120px;
        }
        
        .stat-icon {
            font-size: 2rem;
            right: 15px;
            top: 15px;
        }
        
        .stat-value {
            font-size: 1.5rem;
        }
        
        .stat-label {
            font-size: 0.85rem;
        }
        
        .stat-change {
            font-size: 0.75rem;
        }
        
        .revenue-change {
            font-size: 0.8rem;
        }
    }
    
    @media (max-width: 576px) {
        .stat-card {
            padding: 12px;
            min-height: 100px;
        }
        
        .stat-icon {
            font-size: 1.8rem;
            right: 12px;
            top: 12px;
        }
        
        .stat-value {
            font-size: 1.3rem;
        }
        
        .stat-label {
            font-size: 0.8rem;
        }
        
        .stat-change {
            font-size: 0.7rem;
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
        }
        
        .revenue-change {
            font-size: 0.75rem;
        }
        
        .progress {
            height: 8px;
        }
    }
</style>
@endpush
@php
$revenueChart = [
    'labels' => $revenueChartLabels,
    'data' => $revenueChartData
];
@endphp

@section('content')
<div class="main-content">
    <div class="content">
        <!-- Stats Cards -->
        <div class="row g-3 g-lg-4">
            
            <!-- Total Revenue -->
            <div class="col-xl-3 col-lg-6 col-md-6 mb-3 mb-lg-4">
                <div class="stat-card h-100" style="background: linear-gradient(45deg, #1cc88a, #13855c);">
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-value">${{ number_format($revenue['current_month'] ?? 0, 2) }}</div>
                    <div class="stat-label">Monthly Revenue</div>
                    @php
                        $previousMonth = $revenue['previous_month'] ?? 0;
                        $currentMonth = $revenue['current_month'] ?? 0;
                        
                        if ($previousMonth > 0) {
                            $changePercentage = (($currentMonth - $previousMonth) / $previousMonth) * 100;
                            $isPositive = $currentMonth >= $previousMonth;
                        } else {
                            $changePercentage = 0;
                            $isPositive = true;
                        }
                    @endphp
                    <div class="stat-change {{ $isPositive ? 'positive' : 'negative' }}">
                        @if($previousMonth > 0)
                            <i class="fas fa-{{ $isPositive ? 'arrow-up' : 'arrow-down' }}"></i>
                            {{ number_format(abs($changePercentage), 1) }}% {{ $isPositive ? 'increase' : 'decrease' }} from last month
                        @else
                            <i class="fas fa-equals"></i>
                            No previous data
                        @endif
                    </div>
                    <div class="revenue-change">
                        Annual: ${{ number_format(($revenue['annual'] ?? $currentMonth * 12), 2) }}
                    </div>
                </div>
            </div>
            
            <!-- Project Status -->
            <div class="col-xl-3 col-lg-6 col-md-6 mb-3 mb-lg-4">
                <div class="stat-card h-100" style="background: linear-gradient(45deg, #f6c23e, #dda20a);">
                    <div class="stat-icon">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <div class="stat-value">{{ $projects['in_progress'] }}</div>
                    <div class="stat-label">Active Projects</div>
                    <div class="progress mt-2">
                        @php
                            $inProgressPercentage = $projects['total'] > 0 ? ($projects['in_progress'] / $projects['total']) * 100 : 0;
                        @endphp
                        <div class="progress-bar" role="progressbar" style="width: {{ $inProgressPercentage }}%" 
                             aria-valuenow="{{ $inProgressPercentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <small>Completed: {{ $projects['completed'] }}</small>
                        <small>On Hold: {{ $projects['on_hold'] }}</small>
                    </div>
                </div>
            </div>
            
            <!-- Total Users -->
            <div class="col-xl-3 col-lg-6 col-md-6 mb-3 mb-lg-4">
                <div class="stat-card h-100" style="background: linear-gradient(45deg, #e74a3b, #be2617);">
                    <div class="stat-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="stat-value">{{ number_format($totalUsers) }}</div>
                    <div class="stat-label">Total Users</div>
                    <div class="stat-change positive">
                        <i class="fas fa-user-plus"></i> {{ $newUsersThisMonth }} new this month
                    </div>
                    <div class="progress mt-2">
                        @php
                            $newUsersPercentage = $totalUsers > 0 ? ($newUsersThisMonth / $totalUsers) * 100 : 0;
                            $newUsersPercentage = min($newUsersPercentage, 100);
                        @endphp
                        <div class="progress-bar" role="progressbar" style="width: {{ $newUsersPercentage }}%" 
                             aria-valuenow="{{ $newUsersPercentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
            
            <!-- Active Users -->
            <div class="col-xl-3 col-lg-6 col-md-6 mb-3 mb-lg-4">
                <div class="stat-card h-100" style="background: linear-gradient(45deg, #5e4dbf, #2e23b0);">
                    <div class="stat-icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stat-value">{{ number_format($activeUsers) }}</div>
                    <div class="stat-label">Active Users</div>
                    <div class="stat-change positive">
                        <i class="fas fa-calendar"></i> Last 30 days
                    </div>
                </div>
            </div>

        </div>

            <!-- Charts Section -->
            <div class="row g-3 g-lg-4 mb-4">
                <!-- Revenue Chart -->
                <div class="col-lg-8">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                            <h5 class="mb-0">Revenue Overview</h5>
                            <div class="d-flex align-items-center mt-2 mt-lg-0">
                                <span class="me-2">Time Range:</span>
                                <select id="revenueTimeRange" class="form-select form-select-sm" style="width: auto;">
                                    <option value="3">Last 3 Months</option>
                                    <option value="6" selected>Last 6 Months</option>
                                    <option value="12">Last 12 Months</option>
                                </select>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" style="position: relative; height: 350px;">
                                <canvas id="revenueChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Project Status Chart -->
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Project Status</h5>
                        </div>
                        <div class="card-body d-flex justify-content-center align-items-center">
                            <div style="width: 100%; max-width: 250px; height: 250px;">
                                <canvas id="projectChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Projects Table -->
            <div class="table-card mb-4">
                <div class="table-header d-flex justify-content-between align-items-center mb-3">
                    <h4 class="table-title mb-0">Recent Projects</h4>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-secondary btn-sm d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#projectsTable" aria-expanded="false" aria-controls="projectsTable">
                            <i class="fas fa-eye"></i> View
                        </button>
                        <a href="{{ route('admin.projects.index') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i> New Project
                        </a>
                    </div>
                </div>
                <div class="collapse show" id="projectsTable">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Project Name</th>
                                    <th class="d-none d-lg-table-cell">Client</th>
                                    <th class="d-none d-md-table-cell">Team</th>
                                    <th>Status</th>
                                    <th class="d-none d-lg-table-cell">Progress</th>
                                    <th class="d-none d-md-table-cell">Due Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentProjects as $project)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2 bg-primary bg-opacity-10 text-primary rounded p-2">
                                                <i class="fas fa-project-diagram"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $project->project_name }}</h6>
                                                <small class="text-muted">{{ $project->created_at->diffForHumans() }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="d-none d-lg-table-cell">{{ $project->client }}</td>
                                    <td class="d-none d-md-table-cell">
                                        @if($project->users->count() > 0)
                                        <div class="avatar-group">
                                            @foreach($project->users->take(3) as $user)
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random" 
                                                     class="avatar" 
                                                     alt="{{ $user->name }}" 
                                                     data-bs-toggle="tooltip" 
                                                     title="{{ $user->name }}">
                                            @endforeach
                                            @if($project->users->count() > 3)
                                                <span class="avatar avatar-more" data-bs-toggle="tooltip" title="{{ $project->users->count() - 3 }} more">
                                                    +{{ $project->users->count() - 3 }}
                                                </span>
                                            @endif
                                        </div>
                                        @else
                                        <span class="text-muted">No members</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'not_started' => 'secondary',
                                                'in_progress' => 'primary',
                                                'on_hold' => 'warning',
                                                'completed' => 'success',
                                                'cancelled' => 'danger'
                                            ];
                                            $statusLabels = [
                                                'not_started' => 'Not Started',
                                                'in_progress' => 'In Progress',
                                                'on_hold' => 'On Hold',
                                                'completed' => 'Completed',
                                                'cancelled' => 'Cancelled'
                                            ];
                                            $statusColor = $statusColors[$project->status] ?? 'secondary';
                                            $statusLabel = $statusLabels[$project->status] ?? ucfirst(str_replace('_', ' ', $project->status));
                                        @endphp
                                        <span class="badge bg-{{ $statusColor }}">{{ $statusLabel }}</span>
                                    </td>
                                    <td class="d-none d-lg-table-cell">
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-2" style="height: 6px;">
                                                <div class="progress-bar bg-{{ $statusColor }}" 
                                                     role="progressbar" 
                                                     style="width: {{ $project->progress }}%;" 
                                                     aria-valuenow="{{ $project->progress }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                </div>
                                            </div>
                                            <small class="text-muted">{{ $project->progress }}%</small>
                                        </div>
                                    </td>
                                    <td class="d-none d-md-table-cell">
                                        <span class="text-{{ now()->gt($project->due_date) ? 'danger' : 'muted' }}">
                                            {{ $project->due_date->format('M d, Y') }}
                                        </span>
                                        @if(now()->gt($project->due_date) && $project->status != 'completed')
                                            <span class="badge bg-danger ms-1">Overdue</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('admin.projects.index') }}" 
                                               class="btn btn-sm btn-outline-primary" 
                                               data-bs-toggle="tooltip" 
                                               title="View Projects">
                                                <i class="fas fa-list"></i>
                                                <span class="d-none d-md-inline"> View</span>
                                            </a>
                                            <a href="{{ route('admin.projects.index') }}" 
                                               class="btn btn-sm btn-outline-secondary" 
                                               data-bs-toggle="tooltip" 
                                               title="Manage Projects">
                                                <i class="fas fa-cog"></i>
                                                <span class="d-none d-md-inline"> Manage</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-inbox fa-2x mb-2"></i>
                                            <p class="mb-0">No projects found. Create your first project!</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($recentProjects->count() > 0)
                    <div class="card-footer bg-white">
                        <div class="text-muted small">
                            Showing {{ $recentProjects->count() }} recent projects
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Recent Users -->
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap">
                            <h5 class="mb-0">Recent Users</h5>
                            <div class="d-flex gap-2 mt-2 mt-md-0">
                                <button class="btn btn-outline-secondary btn-sm d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#usersTable" aria-expanded="false" aria-controls="usersTable">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-list me-1"></i> View All Users
                                </a>
                            </div>
                        </div>
                        <div class="collapse show" id="usersTable">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th>User</th>
                                                <th class="d-none d-md-table-cell">Email</th>
                                                <th class="d-none d-lg-table-cell">Roles</th>
                                                <th>Status</th>
                                                <th class="d-none d-lg-table-cell">Last Login</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($recentUsers as $user)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="user-avatar me-3">
                                                                {{ substr($user->name, 0, 1) }}
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-0">{{ $user->name }}</h6>
                                                                <small class="text-muted">Joined {{ $user->created_at->diffForHumans() }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="d-none d-md-table-cell">
                                                        <div class="text-truncate" style="max-width: 200px;">
                                                            {{ $user->email }}
                                                        </div>
                                                    </td>
                                                    <td class="d-none d-lg-table-cell">
                                                        @foreach($user->roles as $role)
                                                            <span class="badge bg-primary">{{ $role->name }}</span>
                                                        @endforeach
                                                    </td>
                                                    <td>
                                                        @if($user->is_active)
                                                            <span class="badge bg-success">Active</span>
                                                        @else
                                                            <span class="badge bg-secondary">Inactive</span>
                                                        @endif
                                                    </td>
                                                    <td class="d-none d-lg-table-cell">
                                                        @if($user->last_login_at)
                                                            {{ $user->last_login_at->diffForHumans() }}
                                                        @else
                                                            Never logged in
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="d-flex gap-1">
                                                            <a href="{{ route('admin.users.index') }}" 
                                                               class="btn btn-sm btn-outline-primary"
                                                               data-bs-toggle="tooltip"
                                                               title="View Users">
                                                                <i class="fas fa-list"></i>
                                                                <span class="d-none d-md-inline"> View</span>
                                                            </a>
                                                            <a href="{{ route('admin.users.index') }}" 
                                                               class="btn btn-sm btn-outline-secondary"
                                                               data-bs-toggle="tooltip"
                                                               title="Manage Users">
                                                                <i class="fas fa-cog"></i>
                                                                <span class="d-none d-md-inline"> Manage</span>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center">No users found</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if(method_exists($recentUsers, 'hasPages') && $recentUsers->hasPages())
                                <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap">
                                    <div class="text-muted small mb-2 mb-md-0">
                                        Showing {{ $recentUsers->firstItem() }} to {{ $recentUsers->lastItem() }} of {{ $recentUsers->total() }} entries
                                    </div>
                                    <div class="pagination-custom">
                                        {{ $recentUsers->onEachSide(1)->links('pagination::bootstrap-4') }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Store chart instances
let revenueChart = null;
let projectStatusChart = null;

// Function to initialize or update the revenue chart
function initRevenueChart(labels, data) {
    const ctx = document.getElementById('revenueChart').getContext('2d');
    
    // Destroy existing chart if it exists
    if (revenueChart) {
        revenueChart.destroy();
    }
    
    // Create new chart
    revenueChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Revenue ($)',
                data: data,
                backgroundColor: 'rgba(28, 200, 138, 0.1)',
                borderColor: '#1cc88a',
                borderWidth: 2,
                tension: 0.3,
                fill: true,
                pointBackgroundColor: '#1cc88a',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: '#1cc88a'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { 
                    display: true,
                    position: 'top',
                    labels: {
                        boxWidth: 12,
                        padding: 15,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: { 
                    mode: 'index', 
                    intersect: false,
                    titleFont: {
                        size: 12
                    },
                    bodyFont: {
                        size: 11
                    },
                    callbacks: {
                        label: function(context) {
                            return `$${context.parsed.y.toLocaleString()}`;
                        }
                    }
                }
            },
            interaction: { 
                mode: 'nearest', 
                axis: 'x', 
                intersect: false 
            },
            scales: {
                y: { 
                    beginAtZero: true, 
                    ticks: { 
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        },
                        font: {
                            size: 11
                        }
                    },
                    grid: {
                        drawBorder: false
                    },
                    title: {
                        display: true,
                        text: 'Revenue ($)',
                        font: {
                            size: 12
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: 11
                        }
                    }
                }
            },
            elements: {
                line: {
                    borderJoinStyle: 'round'
                }
            },
            // Mobile-specific options
            responsive: true,
            maintainAspectRatio: false
        }
    });
}

// Function to fetch and update revenue data
function updateRevenueData(months = 6) {
    fetch(`/admin/dashboard/revenue-data?months=${months}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.labels && data.data) {
                initRevenueChart(data.labels, data.data);
            }
        })
        .catch(error => {
            console.error('Error fetching revenue data:', error);
        });
}

document.addEventListener('DOMContentLoaded', function() {
    const initialLabels = @json($revenueChartLabels);
    const initialData = @json($revenueChartData);
    initRevenueChart(initialLabels, initialData);

    document.getElementById('revenueTimeRange')?.addEventListener('change', function() {
        const months = parseInt(this.value);
        updateRevenueData(months);
    });
});


    // Handle time range change
    const timeRangeSelect = document.getElementById('revenueTimeRange');
    if (timeRangeSelect && revenueChart) {
        timeRangeSelect.addEventListener('change', function() {
            const months = parseInt(this.value);
            fetch(`/admin/dashboard/revenue-data?months=${months}`)
                .then(r => r.json())
                .then(data => {
                    revenueChart.data.labels = data.labels;
                    revenueChart.data.datasets[0].data = data.data;
                    revenueChart.update();
                });
        });
    }

    // ✅ Initialize Project Status Chart INSIDE the same event listener
    const projectStatusData = @json($projectStatusData);
    if (projectStatusData && projectStatusData.labels) {
    const ctx = document.getElementById('projectChart');
    if (ctx) {
        projectStatusChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: projectStatusData.labels,
                datasets: [{
                    data: projectStatusData.data,
                    backgroundColor: projectStatusData.backgroundColors,
                    borderColor: projectStatusData.borderColors,
                    borderWidth: 1,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            boxWidth: 12,
                            padding: 15,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        titleFont: {
                            size: 12
                        },
                        bodyFont: {
                            size: 11
                        },
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                },
                // Mobile-specific options
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
}


</script>
@endpush

@endsection
