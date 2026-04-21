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
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-xl font-bold mb-6 flex items-center">
                    <span class="bg-indigo-100 text-indigo-700 p-2 rounded-lg mr-2">📚</span>
                    Materi Pembelajaran
                </h3>
                
                <div class="space-y-6">
                    @forelse($materials as $material)
                        <div class="p-4 border rounded-xl hover:bg-gray-50 transition border-gray-100 shadow-sm">
                            <h4 class="font-bold text-lg text-gray-800">{{ $material->title }}</h4>
                            <p class="text-gray-600 mt-2 whitespace-pre-line">{{ $material->content }}</p>
                            
                            @if($material->file_path)
                                <div class="mt-4 p-3 bg-indigo-50 rounded-lg flex items-center justify-between">
                                    <div class="flex items-center">
                                        <span class="text-2xl mr-3">📄</span>
                                        <span class="text-sm font-medium text-indigo-900">Fail Lampiran</span>
                                    </div>
                                    <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-indigo-700 transition shadow-sm">
                                        MUAT TURUN
                                    </a>
                                </div>
                            @endif
                            <div class="mt-3 text-[10px] text-gray-400 uppercase tracking-widest">
                                Dimuat naik pada: {{ $material->created_at->format('d M Y, h:i A') }}
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10">
                            <p class="text-gray-400 italic">Dosen belum memuat naik sebarang materi.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
