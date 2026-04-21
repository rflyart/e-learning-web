<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    public function index(Classroom $classroom)
    {
        // Check if lecturer owns this class
        if ($classroom->lecturer_id !== auth()->id()) {
            abort(403);
        }

        $materials = $classroom->materials;
        return view('lecturer.classrooms.materials', compact('classroom', 'materials'));
    }

    public function store(Request $request, Classroom $classroom)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,zip|max:10240', // Max 10MB
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('materials', 'public');
        }

        Material::create([
            'classroom_id' => $classroom->id,
            'title' => $request->title,
            'content' => $request->content,
            'file_path' => $filePath,
        ]);

        return back()->with('success', 'Materi berjaya dimuat naik!');
    }
}
