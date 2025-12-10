<?php

namespace App\Http\Controllers;

use App\Models\Workout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkoutController extends Controller
{
    public function index()
    {
        $workouts = Workout::where('user_id', Auth::id())->get();
        return response()->json($workouts);
    }

    public function show(Workout $workout)
    {
        if ($workout->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($workout);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'category' => 'required|string|max:50',
                'duration' => 'required|integer',
                'description' => 'nullable|string',
            ]);

            $validated['user_id'] = Auth::id();
            $workout = Workout::create($validated);

            return response()->json([
                'message' => 'Workout added successfully!',
                'data' => $workout,
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to add workout',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, Workout $workout)
    {
        if ($workout->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:100',
            'category' => 'sometimes|string|max:50',
            'duration' => 'sometimes|integer',
            'description' => 'nullable|string',
        ]);

        $workout->update($validated);

        return response()->json([
            'message' => 'Workout updated successfully!',
            'data' => $workout,
        ]);
    }

    // hapus workout
    public function destroy(Workout $workout)
    {
        if ($workout->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $workout->delete();

        return response()->json(['message' => 'Workout deleted successfully!']);
    }
}
