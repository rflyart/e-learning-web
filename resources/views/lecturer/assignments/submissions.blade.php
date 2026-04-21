<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Penilaian: ') }} {{ $assignment->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('lecturer.classrooms.assignments.index', $assignment->classroom_id) }}" class="text-indigo-600 hover:underline">← Kembali ke Tugasan</a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium mb-6">Senarai Penghantaran Pelajar</h3>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th class="px-6 py-3">Nama Pelajar</th>
                                <th class="px-6 py-3">Fail Jawapan</th>
                                <th class="px-6 py-3">Tarikh Hantar</th>
                                <th class="px-6 py-3">Gred /100</th>
                                <th class="px-6 py-3">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($submissions as $submission)
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ $submission->student->name }}</td>
                                    <td class="px-6 py-4">
                                        @if($submission->file_path)
                                            <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank" class="text-indigo-600 font-bold hover:underline">
                                                Muat Turun 📥
                                            </a>
                                        @else
                                            <span class="text-gray-400 italic">Tiada fail</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">{{ $submission->updated_at->format('d M, h:i A') }}</td>
                                    <td class="px-6 py-4 font-bold text-indigo-700">{{ $submission->grade ?? '-' }}</td>
                                    <td class="px-6 py-4">
                                        <form action="{{ route('submissions.grade', $submission) }}" method="POST" class="flex items-center gap-2">
                                            @csrf
                                            <input type="number" name="grade" class="w-16 border rounded p-1 text-xs" value="{{ $submission->grade }}" placeholder="Gred" required>
                                            <input type="text" name="feedback" class="border rounded p-1 text-xs" value="{{ $submission->feedback }}" placeholder="Komen">
                                            <button type="submit" class="bg-green-600 text-white px-2 py-1 rounded text-[10px] font-bold">SIMPAN</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center italic text-gray-400">Belum ada pelajar menghantar tugasan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
