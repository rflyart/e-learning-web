<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;

class StudentClassroomController extends Controller
{
    public function show(Classroom $classroom)
    {
        // Pastikan mahasiswa telah menyertai kelas ini
        if (!$classroom->students()->where('user_id', auth()->id())->exists()) {
            abort(403, 'Anda belum menyertai kelas ini.');
        }

        $materials = $classroom->materials()->latest()->get();
        return view('student.classrooms.show', compact('classroom', 'materials'));
    }
}
