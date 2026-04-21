<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Urus Kuiz: ') }} {{ $classroom->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 flex gap-4">
                <a href="{{ route('lecturer.classrooms.materials.index', $classroom) }}" class="text-gray-600 hover:underline">← Materi</a>
                <a href="{{ route('lecturer.classrooms.assignments.index', $classroom) }}" class="text-gray-600 hover:underline">← Tugasan</a>
                <span class="text-gray-300">|</span>
                <span class="font-bold text-indigo-600">Kuiz</span>
            </div>

            <!-- Form Cipta Kuiz -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-medium mb-4">Cipta Kuiz Baru</h3>
                <form action="{{ route('lecturer.classrooms.quizzes.store', $classroom) }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="title" :value="__('Tajuk Kuiz')" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" required />
                        </div>
                        <div>
                            <x-input-label for="duration_minutes" :value="__('Tempoh (Minit)')" />
                            <x-text-input id="duration_minutes" name="duration_minutes" type="number" class="mt-1 block w-full" value="60" required />
                        </div>
                    </div>
                    <div class="mt-4">
                        <x-primary-button>
                            {{ __('Cipta Kuiz') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>

            <!-- Senarai Kuiz -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium mb-4">Senarai Kuiz</h3>
                <div class="space-y-4">
                    @forelse($quizzes as $quiz)
                        <div class="flex justify-between items-center p-4 border rounded-lg hover:bg-gray-50">
                            <div>
                                <h4 class="font-bold text-gray-800">{{ $quiz->title }}</h4>
                                <p class="text-xs text-gray-500 uppercase">{{ $quiz->duration_minutes }} Minit | {{ $quiz->questions()->count() }} Soalan</p>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('lecturer.quizzes.questions', $quiz) }}" class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded text-xs font-bold hover:bg-indigo-200">
                                    URUS SOALAN
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 italic">Belum ada kuiz dicipta.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
