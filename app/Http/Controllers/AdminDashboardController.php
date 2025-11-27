<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Workout;
use App\Models\Schedule;
use App\Models\Progresslog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
 
    public function index()
    {
        // totals
        $totalUsers = User::where('role', 'user')->count();
        $totalWorkouts = Workout::count();
        $totalPlans = Schedule::count(); // if you consider schedule as plan
        $totalBookings = Progresslog::count(); // or rename as needed

        // today's schedules (with related user + workout) - show next upcoming first
        $today = Carbon::today()->toDateString();
        $todaysSchedules = Schedule::with(['user','workout'])
            ->where('schedule_date', $today)
            ->orderBy('schedule_time', 'asc')
            ->get();

        // small stats for cards / chart (example last 7 days bookings)
        $last7Bookings = Progresslog::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', Carbon::today()->subDays(6))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('count', 'date')
            ->toArray();

        return view('fitnessProject.admin.dashboard', compact(
            'totalUsers','totalWorkouts','totalPlans','totalBookings','todaysSchedules','last7Bookings'
        ));
    }
}
