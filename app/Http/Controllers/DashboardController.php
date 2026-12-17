<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Salary;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::count();
        $activeEmployees = Employee::where('status', 'aktif')->count();
        $totalDepartments = Department::count();
        $totalPositions = Position::count();

        $today = now()->format('Y-m-d');
        $todayPresent = Attendance::whereDate('tanggal', $today)
            ->where('status_absensi', 'hadir')
            ->count();
        $todayAbsentOrLeave = Attendance::whereDate('tanggal', $today)
            ->whereIn('status_absensi', ['izin', 'sakit', 'alpha'])
            ->count();

        $currentMonth = now()->format('Y-m');
        $monthlyPayroll = (float) Salary::where('bulan', $currentMonth)->sum('total_gaji');

        $recentEmployees = Employee::with(['department', 'position'])
            ->latest('tanggal_masuk')
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalEmployees',
            'activeEmployees',
            'totalDepartments',
            'totalPositions',
            'todayPresent',
            'todayAbsentOrLeave',
            'currentMonth',
            'monthlyPayroll',
            'recentEmployees'
        ));
    }
}
