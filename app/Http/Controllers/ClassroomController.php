<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ClassroomController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::where('lecturer_id', auth()->id())->get();
        return view('lecturer.classrooms.index', compact('classrooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Classroom::create([
            'name' => $request->name,
            'description' => $request->description,
            'code' => strtoupper(Str::random(6)),
            'lecturer_id' => auth()->id(),
        ]);

        return redirect()->route('lecturer.classrooms.index')->with('success', 'Kelas berjaya dicipta!');
    }
}
