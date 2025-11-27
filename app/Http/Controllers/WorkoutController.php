<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Workout;

class WorkoutController extends Controller
{
    //add new workout
    //edit workout
    //delete workout
    //showlist of workout
     public function index()
    {
       $workouts = Workout::orderBy('id', 'desc')->paginate(10);

        return view('fitnessProject.admin.workout', compact('workouts'));
    }

    // Create new workout
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'duration' => 'required|numeric',
        ]);

        Workout::create([
            'name' => $request->name,
            'description' => $request->description,
            'duration' => $request->duration,
            'category'=>$request->category,
            'calories'=>$request->calories,

        ]);

        return redirect()->route('admin.workouts.index')
            ->with('success', 'Workout added successfully.');
    }

    // Update workout
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'duration' => 'required|numeric',
        ]);

        $workout = Workout::findOrFail($id);

        $workout->update([
            'name' => $request->name,
            'description' => $request->description,
            'duration' => $request->duration,
        ]);

        return redirect()->route('admin.workouts.index')
            ->with('success', 'Workout updated successfully.');
    }

    // Delete workout
    public function destroy($id)
    {
        $workout = Workout::findOrFail($id);
        $workout->delete();

        return redirect()->route('admin.workouts.index')
            ->with('success', 'Workout deleted successfully.');
    }
}
