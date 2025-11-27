@extends('fitnessProject.layouts.admin.master')

@section('title', 'Admin Dashboard')

@section('page-title', 'Dashboard Overview')

@section('content')

<div class="cards-container">
    <div class="card">
        <h3>Total Users</h3>
        <p>{{ $totalUsers }}</p>
    </div>

    <div class="card">
        <h3>Total Workouts</h3>
        <p>{{ $totalWorkouts }}</p>
    </div>

    <div class="card">
        <h3>Total Plans</h3>
        <p>{{ $totalPlans }}</p>
    </div>

    <div class="card">
        <h3>Total Bookings</h3>
         <p>{{ $totalBookings }}</p>
    </div>
</div>

<hr>
<h2>Today's Schedules</h2>

<table class="schedule-table">
    <thead>
        <tr>
            <th>User</th>
            <th>Workout</th>
            <th>Date</th>
            <th>Time</th>
        </tr>
    </thead>

    <tbody>
        @forelse($todaysSchedules as $item)
        <tr>
            <td>{{ $item->user->name }}</td>
            <td>{{ $item->workout->name }}</td>
            <td>{{ $item->schedule_date }}</td>
            <td>{{ $item->schedule_time }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">No schedules for today</td>
        </tr>
        @endforelse
    </tbody>
</table>

<h2>Quick Actions</h2>

<div class="quick-actions">
    <a href="#" class="btn">Add New Workout</a>
    <a href="#" class="btn">Create Workout Plan</a>
    <a href="#" class="btn">View All Users</a>
</div>

@endsection
