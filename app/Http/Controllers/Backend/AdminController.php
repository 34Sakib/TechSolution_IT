<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Models\Project;

class AdminController extends Controller
{
    /**
     * Show the admin login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    /**
     * Handle an authentication attempt.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('admin')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Log the admin out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
    /**
     * Get revenue data for charts
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getRevenueData(Request $request)
    {
        $months = $request->input('months', 6);
        $labels = [];
        $data = [];
        
        for ($i = $months - 1; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $labels[] = $date->format('M Y');
            
            $data[] = Project::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('budget');
        }
        
        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }
    
    /**
     * Show the admin dashboard (index page with modal + Yajra table).
     */
    public function dashboard(Request $request)
    {
        // For DataTables AJAX request
        if ($request->ajax()) {
            $projects = Project::with('users')
                ->select(['id', 'name', 'status', 'budget', 'created_at'])
                ->latest();

            return datatables()->of($projects)
                ->addIndexColumn()
                ->addColumn('users', function ($row) {
                    return $row->users->pluck('name')->implode(', ');
                })
                ->addColumn('status_badge', function ($row) {
                    $colors = [
                        'completed' => 'success',
                        'in_progress' => 'info',
                        'on_hold' => 'warning',
                        'cancelled' => 'danger'
                    ];
                    return '<span class="badge bg-' . ($colors[$row->status] ?? 'secondary') . '">' . ucfirst($row->status) . '</span>';
                })
                ->addColumn('action', function ($row) {
                    return '
                        <button class="btn btn-sm btn-primary editBtn" data-id="'.$row->id.'">Edit</button>
                        <button class="btn btn-sm btn-danger deleteBtn" data-id="'.$row->id.'">Delete</button>
                    ';
                })
                ->rawColumns(['status_badge', 'action'])
                ->make(true);
        }

        // User statistics
        $totalUsers = User::count();
        $newUsersThisMonth = User::whereMonth('created_at', now()->month)->count();
        // Count active users (temporarily counting all users as active)
        $activeUsers = User::count();
        
        // Project statistics
        $totalProjects = Project::count();
        $totalRevenue = Project::sum('budget');
        // Count active projects (projects that are not completed or cancelled and not past due date)
        $activeProjects = Project::whereNotIn('status', ['completed', 'cancelled'])
            ->where(function($query) {
                $query->whereNull('due_date')
                      ->orWhere('due_date', '>=', now());
            })
            ->count();
            
        $projects = Project::all();
        
        // Revenue data for the last 6 months
        $revenueChartLabels = [];
        $revenueChartData = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $revenueChartLabels[] = $date->format('M Y');
            
            $revenueChartData[] = Project::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('budget');
        }
        
        // Current and previous month revenue
        $revenue = [
            'current_month' => $revenueChartData[5] ?? 0, // Last month in the array is current month
            'previous_month' => $revenueChartData[4] ?? 0  // Second to last month
        ];

        // Project status breakdown
        $projects = [
            'total' => $totalProjects,
            'completed' => Project::where('status', 'completed')->count(),
            'in_progress' => $activeProjects,
            'on_hold' => Project::where('status', 'on_hold')->count(),
            'cancelled' => Project::where('status', 'cancelled')->count()
        ];
        
        $revenueChartLabels = [];
        $revenueChartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $revenueChartLabels[] = $date->format('M Y');
            $revenueChartData[] = Project::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('budget');
        }
        
        // Project status chart data
        $projectStatusData = [
            'labels' => ['Completed', 'In Progress', 'On Hold', 'Cancelled'],
            'data' => [
                Project::where('status', 'completed')->count(),
                Project::where('status', 'in_progress')->count(),
                Project::where('status', 'on_hold')->count(),
                Project::where('status', 'cancelled')->count()
            ],
            'backgroundColors' => [
                'rgba(28, 200, 138, 0.8)',
                'rgba(54, 185, 204, 0.8)',
                'rgba(255, 193, 7, 0.8)',
                'rgba(231, 74, 59, 0.8)'
            ],
            'borderColors' => [
                'rgba(28, 200, 138, 1)',
                'rgba(54, 185, 204, 1)',
                'rgba(255, 193, 7, 1)',
                'rgba(231, 74, 59, 1)'
            ]
        ];

        // Get recent projects with users
        $recentProjects = Project::with(['users'])
            ->latest()
            ->take(5)
            ->get();

        // Get recent users
        $recentUsers = User::with('roles')
            ->latest()
            ->take(5)
            ->get();

        return view('backend.index', compact(
            'totalUsers',
            'newUsersThisMonth',
            'activeUsers',
            'totalProjects',
            'totalRevenue',
            'activeProjects',
            'projects',
            'revenue',
            'revenueChartLabels',
            'revenueChartData',
            'projectStatusData',
            'recentProjects',
            'recentUsers'
        ));
    }

}

