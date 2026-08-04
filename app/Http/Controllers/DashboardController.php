<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalUsers = User::query()->count('*');
        $totalDepartments = Department::query()->count('*');
        $latestDepartment = Department::query()->latest('created_at')->first();
        $recentDepartments = Department::query()->latest('created_at')->take(5)->get();
        $departmentSummary = Department::query()->orderBy('name', 'asc')->take(5)->get();
        $hasMoreDepartments = Department::query()->count('*') > 5;

        return view('dashboard', compact(
            'totalUsers',
            'totalDepartments',
            'latestDepartment',
            'recentDepartments',
            'departmentSummary',
            'hasMoreDepartments'
        ));
    }
}
