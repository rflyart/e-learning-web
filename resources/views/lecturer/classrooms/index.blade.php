<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pengurusan Kelas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Form Tambah Kelas -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-medium mb-4">Cipta Kelas Baru</h3>
                <form action="{{ route('lecturer.classrooms.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="name" :value="__('Nama Kelas')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" required />
                        </div>
                        <div>
                            <x-input-label for="description" :value="__('Deskripsi Ringkas')" />
                            <x-text-input id="description" name="description" type="text" class="mt-1 block w-full" />
                        </div>
                    </div>
                    <div class="mt-4">
                        <x-primary-button>
                            {{ __('Cipta Kelas') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>

            <!-- Senarai Kelas -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium mb-4">Senarai Kelas Anda</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @forelse($classrooms as $classroom)
                        <div class="border rounded-lg p-4 shadow-sm hover:shadow-md transition">
                            <h4 class="font-bold text-lg text-indigo-600">{{ $classroom->name }}</h4>
                            <p class="text-sm text-gray-600 mt-1">{{ $classroom->description }}</p>
                            <div class="mt-4 flex justify-between items-center">
                                <span class="bg-gray-100 px-2 py-1 rounded text-xs font-mono">Kod: {{ $classroom->code }}</span>
                                <a href="{{ route('lecturer.classrooms.materials.index', $classroom) }}" class="text-indigo-500 hover:underline text-sm">Urus Materi →</a>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 italic">Anda belum mempunyai kelas lagi.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
