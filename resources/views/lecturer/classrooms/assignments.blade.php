<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Urus Tugasan: ') }} {{ $classroom->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 flex gap-4">
                <a href="{{ route('lecturer.classrooms.materials.index', $classroom) }}" class="text-gray-600 hover:underline">← Materi</a>
                <span class="text-gray-300">|</span>
                <span class="font-bold text-indigo-600">Tugasan</span>
            </div>

            <!-- Form Cipta Tugasan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-medium mb-4">Cipta Tugasan Baru</h3>
                <form action="{{ route('lecturer.classrooms.assignments.store', $classroom) }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <x-input-label for="title" :value="__('Tajuk Tugasan')" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" required />
                        </div>
                        <div>
                            <x-input-label for="description" :value="__('Arahan Tugasan')" />
                            <textarea id="description" name="description" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="4" required></textarea>
                        </div>
                        <div>
                            <x-input-label for="due_date" :value="__('Tarikh & Masa Akhir (Deadline)')" />
                            <x-text-input id="due_date" name="due_date" type="datetime-local" class="mt-1 block w-full" required />
                        </div>
                    </div>
                    <div class="mt-4">
                        <x-primary-button>
                            {{ __('Cipta Tugasan') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>

            <!-- Senarai Tugasan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium mb-4">Tugasan Sedia Ada</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($assignments as $assignment)
                        <div class="border rounded-lg p-4 bg-gray-50">
                            <div class="flex justify-between items-start">
                                <h4 class="font-bold text-lg text-gray-800">{{ $assignment->title }}</h4>
                                <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full font-bold">
                                    {{ $assignment->submissions_count }} Hantaran
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mt-2 line-clamp-2">{{ $assignment->description }}</p>
                            <div class="mt-4 flex items-center justify-between">
                                <span class="text-xs text-red-600 font-medium italic">
                                    Deadline: {{ $assignment->due_date->format('d M, h:i A') }}
                                </span>
                                <a href="{{ route('lecturer.assignments.submissions', $assignment) }}" class="text-indigo-600 hover:underline text-sm font-bold">Lihat Jawapan →</a>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 italic">Belum ada tugasan dicipta.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
