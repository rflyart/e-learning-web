<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Classroom;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index(Classroom $classroom)
    {
        if ($classroom->lecturer_id !== auth()->id()) {
            abort(403);
        }

        $assignments = $classroom->assignments()->withCount('submissions')->get();
        return view('lecturer.classrooms.assignments', compact('classroom', 'assignments'));
    }

    public function store(Request $request, Classroom $classroom)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|date|after:now',
        ]);

        Assignment::create([
            'classroom_id' => $classroom->id,
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
        ]);

        return back()->with('success', 'Tugasan berjaya dicipta!');
    }
}
