<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with(['user', 'workout'])->get();
        return response()->json($schedules);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'workout_id' => 'required|exists:workouts,id',
            'date' => 'required|date',
            'status' => 'in:pending,completed,cancelled'
        ]);

        $schedule = Schedule::create($request->all());
        return response()->json([
            'message' => 'Schedule created successfully',
            'data' => $schedule
        ]);
    }

    public function show($id)
    {
        $schedule = Schedule::with(['user', 'workout'])->findOrFail($id);
        return response()->json($schedule);
    }

    public function update(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->update($request->all());
        return response()->json(['message' => 'Schedule updated successfully']);
    }

    public function destroy($id)
    {
        Schedule::destroy($id);
        return response()->json(['message' => 'Schedule deleted successfully']);
    }
}
