<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizResult;
use Illuminate\Http\Request;

class StudentQuizController extends Controller
{
    public function show(Quiz $quiz)
    {
        $quiz->load('questions');
        return view('student.quizzes.show', compact('quiz'));
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $answers = $request->input('answers'); // [question_id => selected_option]
        $totalQuestions = $quiz->questions->count();
        $correctAnswers = 0;

        foreach ($quiz->questions as $question) {
            if (isset($answers[$question->id]) && $answers[$question->id] === $question->correct_answer) {
                $correctAnswers++;
            }
        }

        $score = ($correctAnswers / $totalQuestions) * 100;

        QuizResult::updateOrCreate(
            ['quiz_id' => $quiz->id, 'student_id' => auth()->id()],
            ['score' => round($score)]
        );

        return redirect()->route('student.classrooms.show', $quiz->classroom_id)
            ->with('success', "Kuiz selesai! Skor anda: " . round($score) . "%");
    }
}
