<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $quiz->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('student.quizzes.submit', $quiz) }}" method="POST">
                @csrf
                <div class="space-y-6">
                    @foreach($quiz->questions as $index => $question)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <p class="font-bold text-gray-800 mb-4">{{ $index + 1 }}. {{ $question->question_text }}</p>
                            <div class="space-y-2">
                                @foreach($question->options as $key => $option)
                                    <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                                        <input type="radio" name="answers[{{ $question->id }}]" value="{{ $key }}" class="text-indigo-600 focus:ring-indigo-500 mr-3" required>
                                        <span class="text-gray-700 text-sm font-medium">{{ $key }}: {{ $option }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <div class="flex justify-center mt-8">
                        <x-primary-button class="px-8 py-3">
                            {{ __('Hantar Semua Jawapan') }}
                        </x-primary-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
