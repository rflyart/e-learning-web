<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index()
    {
        $classrooms = auth()->user()->classrooms; // Mahasiswa's enrolled classes
        return view('student.dashboard', compact('classrooms'));
    }

    public function join(Request $request)
    {
        $request->validate([
            'code' => 'required|string|exists:classrooms,code',
        ]);

        $classroom = Classroom::where('code', $request->code)->first();

        // Check if already enrolled
        if (auth()->user()->classrooms()->where('classroom_id', $classroom->id)->exists()) {
            return back()->with('error', 'Anda sudah pun menyertai kelas ini.');
        }

        auth()->user()->classrooms()->attach($classroom->id);

        return redirect()->route('student.dashboard')->with('success', 'Anda berjaya menyertai kelas ' . $classroom->name);
    }
}
