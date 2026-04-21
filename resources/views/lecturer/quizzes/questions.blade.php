<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Soalan Kuiz: ') }} {{ $quiz->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('lecturer.classrooms.quizzes.index', $quiz->classroom_id) }}" class="text-indigo-600 hover:underline">← Kembali ke Senarai Kuiz</a>
            </div>

            <!-- Form Tambah Soalan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-medium mb-4">Tambah Soalan Baru (Objektif)</h3>
                <form action="{{ route('lecturer.quizzes.questions.store', $quiz) }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <x-input-label for="question_text" :value="__('Teks Soalan')" />
                            <textarea id="question_text" name="question_text" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="2" required></textarea>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-input-label :value="__('Pilihan A')" />
                                <x-text-input name="options[A]" type="text" class="mt-1 block w-full" required />
                            </div>
                            <div>
                                <x-input-label :value="__('Pilihan B')" />
                                <x-text-input name="options[B]" type="text" class="mt-1 block w-full" required />
                            </div>
                            <div>
                                <x-input-label :value="__('Pilihan C')" />
                                <x-text-input name="options[C]" type="text" class="mt-1 block w-full" />
                            </div>
                            <div>
                                <x-input-label :value="__('Pilihan D')" />
                                <x-text-input name="options[D]" type="text" class="mt-1 block w-full" />
                            </div>
                        </div>
                        <div>
                            <x-input-label for="correct_answer" :value="__('Jawapan Betul')" />
                            <select id="correct_answer" name="correct_answer" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-4">
                        <x-primary-button>
                            {{ __('Simpan Soalan') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>

            <!-- Senarai Soalan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium mb-4">Soalan Sedia Ada ({{ $quiz->questions->count() }})</h3>
                <div class="space-y-4">
                    @foreach($quiz->questions as $index => $question)
                        <div class="p-4 border rounded-lg bg-gray-50">
                            <p class="font-bold text-gray-800">{{ $index + 1 }}. {{ $question->question_text }}</p>
                            <div class="grid grid-cols-2 gap-2 mt-2 text-sm text-gray-600">
                                @foreach($question->options as $key => $option)
                                    <div class="{{ $question->correct_answer == $key ? 'text-green-600 font-bold' : '' }}">
                                        {{ $key }}: {{ $option }}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
