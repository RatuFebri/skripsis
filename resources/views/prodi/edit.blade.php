<x-app-layout>
    <div class="max-w-xl mx-auto mt-6">
        <h1 class="text-2xl font-bold mb-4">Edit Prodi</h1>

        <form action="{{ route('prodi.update', $prodi->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Kode Prodi -->
            <div>
                <label class="block font-medium">Kode Prodi</label>
                <input type="text" name="kode_prodi"
                    class="w-full p-2 border rounded"
                    value="{{ old('kode_prodi', $prodi->kode_prodi) }}">
                @error('kode_prodi')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <!-- Nama Prodi -->
            <div>
                <label class="block font-medium">Nama Prodi</label>
                <input type="text" name="nama_prodi"
                    class="w-full p-2 border rounded"
                    value="{{ old('nama_prodi', $prodi->nama_prodi) }}">
                @error('nama_prodi')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button class="px-4 py-2 bg-blue-600 text-white rounded">
                    Update
                </button>

                <a href="{{ route('prodi.index') }}" class="text-gray-600 hover:underline">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
