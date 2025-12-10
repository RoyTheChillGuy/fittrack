<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Progress;

class ProgressController extends Controller
{
    public function index()
    {
        return response()->json(Progress::with(['user', 'schedule'])->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'schedule_id' => 'required|exists:schedules,id',
            'note' => 'nullable|string',
            'photo' => 'nullable|string'
        ]);

        $progress = Progress::create($request->all());

        return response()->json([
            'message' => 'Progress recorded successfully',
            'data' => $progress
        ]);
    }

    public function show($id)
    {
        return response()->json(Progress::with(['user', 'schedule'])->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $progress = Progress::findOrFail($id);
        $progress->update($request->all());
        return response()->json(['message' => 'Progress updated successfully']);
    }

    public function destroy($id)
    {
        Progress::destroy($id);
        return response()->json(['message' => 'Progress deleted successfully']);
    }
}
