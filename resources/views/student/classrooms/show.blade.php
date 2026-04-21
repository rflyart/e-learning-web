<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $classroom->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('student.dashboard') }}" class="text-indigo-600 hover:underline">← Kembali ke Dashboard</a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6 border-l-4 border-indigo-500">
                <h3 class="text-lg font-bold text-gray-800">Maklumat Kelas</h3>
                <p class="text-gray-600 mt-2">{{ $classroom->description ?? 'Tiada deskripsi.' }}</p>
                <p class="text-sm text-gray-500 mt-2 italic">Dosen: {{ $classroom->lecturer->name }}</p>
            </div>

            <!-- Senarai Materi -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-xl font-bold mb-6 flex items-center">
                    <span class="bg-indigo-100 text-indigo-700 p-2 rounded-lg mr-2">📚</span>
                    Materi Pembelajaran
                </h3>
                
                <div class="space-y-6">
                    @forelse($materials as $material)
                        <div class="p-4 border rounded-xl hover:bg-gray-50 transition border-gray-100 shadow-sm">
                            <h4 class="font-bold text-lg text-gray-800">{{ $material->title }}</h4>
                            <p class="text-gray-600 mt-2 whitespace-pre-line text-sm">{{ $material->content }}</p>
                            @if($material->file_path)
                                <div class="mt-3">
                                    <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank" class="text-xs bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full font-bold hover:bg-indigo-100">
                                        📎 LIHAT LAMPIRAN
                                    </a>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-400 italic text-center">Belum ada materi.</p>
                    @endforelse
                </div>
            </div>

            <!-- Senarai Tugasan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <!-- ... Tugasan Code ... -->
            </div>

            <!-- Senarai Kuiz -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-xl font-bold mb-6 flex items-center">
                    <span class="bg-yellow-100 text-yellow-700 p-2 rounded-lg mr-2">🎯</span>
                    Kuiz Objektif
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($quizzes as $quiz)
                        @php
                            $result = $quiz->results()->where('student_id', auth()->id())->first();
                        @endphp
                        <div class="p-4 border rounded-xl border-gray-100 shadow-sm flex justify-between items-center {{ $result ? 'bg-indigo-50' : 'bg-white' }}">
                            <div>
                                <h4 class="font-bold text-gray-800">{{ $quiz->title }}</h4>
                                <p class="text-xs text-gray-500 uppercase">{{ $quiz->duration_minutes }} Minit</p>
                                @if($result)
                                    <p class="mt-2 text-sm font-bold text-indigo-700">Skor: {{ $result->score }}%</p>
                                @endif
                            </div>
                            
                            @if(!$result)
                                <a href="{{ route('student.quizzes.show', $quiz) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-indigo-700">
                                    JAWAB KUIZ
                                </a>
                            @else
                                <span class="text-green-600 font-bold text-xs uppercase">Selesai</span>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-400 italic text-center col-span-2">Tiada kuiz buat masa ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
