<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Mahasiswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Borang Sertai Kelas -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-medium mb-4">Sertai Kelas Baru</h3>
                <form action="{{ route('student.join') }}" method="POST" class="flex items-center gap-4">
                    @csrf
                    <div class="flex-1">
                        <x-text-input id="code" name="code" type="text" class="block w-full" placeholder="Masukkan Kod Kelas (Cth: AB12CD)" required />
                        <x-input-error :messages="$errors->get('code')" class="mt-2" />
                    </div>
                    <x-primary-button>
                        {{ __('Sertai') }}
                    </x-primary-button>
                </form>
            </div>

            <!-- Senarai Kelas Disertai -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium mb-4">Kelas Saya</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @forelse($classrooms as $classroom)
                        <div class="border rounded-lg p-4 shadow-sm hover:shadow-md transition">
                            <h4 class="font-bold text-lg text-indigo-600">{{ $classroom->name }}</h4>
                            <p class="text-sm text-gray-600 mt-1">Dosen: {{ $classroom->lecturer->name }}</p>
                            <div class="mt-4">
                                <a href="{{ route('student.classrooms.show', $classroom) }}" class="text-indigo-500 hover:underline text-sm font-bold">Buka Kelas →</a>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 italic text-center col-span-3 py-4">Anda belum menyertai mana-mana kelas lagi.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
