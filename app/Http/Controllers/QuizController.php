<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index(Classroom $classroom)
    {
        if ($classroom->lecturer_id !== auth()->id()) abort(403);
        $quizzes = $classroom->quizzes;
        return view('lecturer.quizzes.index', compact('classroom', 'quizzes'));
    }

    public function store(Request $request, Classroom $classroom)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'duration_minutes' => 'required|integer|min:1',
        ]);

        Quiz::create([
            'classroom_id' => $classroom->id,
            'title' => $request->title,
            'description' => $request->description,
            'duration_minutes' => $request->duration_minutes,
        ]);

        return back()->with('success', 'Kuiz berjaya dicipta!');
    }

    public function questions(Quiz $quiz)
    {
        return view('lecturer.quizzes.questions', compact('quiz'));
    }

    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $request->validate([
            'question_text' => 'required|string',
            'options' => 'required|array|min:2',
            'correct_answer' => 'required|string',
        ]);

        Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => $request->question_text,
            'options' => $request->options,
            'correct_answer' => $request->correct_answer,
        ]);

        return back()->with('success', 'Soalan berjaya ditambah!');
    }
}
