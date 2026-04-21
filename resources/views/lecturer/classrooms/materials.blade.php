<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Urus Materi: ') }} {{ $classroom->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('lecturer.classrooms.index') }}" class="text-indigo-600 hover:underline">← Kembali ke Senarai Kelas</a>
            </div>

            <!-- Form Muat Naik Materi -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-medium mb-4">Muat Naik Materi Baru</h3>
                <form action="{{ route('lecturer.classrooms.materials.store', $classroom) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <x-input-label for="title" :value="__('Tajuk Materi')" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" required />
                        </div>
                        <div>
                            <x-input-label for="content" :value="__('Isi Kandungan / Penerangan')" />
                            <textarea id="content" name="content" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3"></textarea>
                        </div>
                        <div>
                            <x-input-label for="file" :value="__('Lampiran Fail (PDF, PPT, dll)')" />
                            <input type="file" name="file" id="file" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />
                        </div>
                    </div>
                    <div class="mt-4">
                        <x-primary-button>
                            {{ __('Simpan Materi') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>

            <!-- Senarai Materi -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium mb-4">Materi Sedia Ada</h3>
                <div class="space-y-4">
                    @forelse($materials as $material)
                        <div class="border-b pb-4 last:border-0">
                            <h4 class="font-bold text-gray-800">{{ $material->title }}</h4>
                            <p class="text-sm text-gray-600">{{ $material->content }}</p>
                            @if($material->file_path)
                                <div class="mt-2">
                                    <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank" class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded hover:bg-blue-200">
                                        Lihat Lampiran 📎
                                    </a>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-500 italic">Belum ada materi dimuat naik.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
