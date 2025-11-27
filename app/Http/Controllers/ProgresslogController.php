<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Progresslog;
use App\Models\User;


class ProgresslogController extends Controller
{

    // Show all progress logs (single page)
    public function index()
    {
        $users = User::all(); // for dropdown

        $logs = Progresslog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('fitnessProject.admin.progresslog', compact('users', 'logs'));
    }

    // Store new log
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'weight' => 'numeric',
            'calories_intake' => 'integer',
            'calories_burned' => 'integer',
        ]);

        Progresslog::create($request->all());

        return back()->with('success', 'Progress Log Added Successfully!');
    }

    // Update Log
    public function update(Request $request, $id)
    {
        $log = Progresslog::findOrFail($id);

        $request->validate([
            'weight' => 'numeric',
            'calories_intake' => 'integer',
            'calories_burned' => 'integer',
        ]);

        $log->update($request->all());

        return back()->with('success', 'Progress Log Updated Successfully!');
    }

    // Delete
    public function destroy($id)
    {
        Progresslog::findOrFail($id)->delete();

        return back()->with('success', 'Progress Log Deleted Successfully!');
    }
}

