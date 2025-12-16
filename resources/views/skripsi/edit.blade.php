<x-app-layout>
    <h2 class="text-2xl font-bold mb-4">Edit Skripsi</h2>

    <form action="{{ route('skripsi.update', $skripsi->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label>Judul Skripsi</label>
            <input type="text" name="judul" value="{{ $skripsi->judul }}" class="w-full p-2 border rounded">
        </div>

        <div>
            <label>Abstrak</label>
            <textarea name="abstrak" class="w-full p-2 border rounded">{{ $skripsi->abstrak }}</textarea>
        </div>

        <div>
            <label>Tahun</label>
            <input type="number" name="tahun" value="{{ $skripsi->tahun }}" class="w-full p-2 border rounded">
        </div>

        <div>
            <label>Ganti File PDF (opsional)</label>
            <input type="file" name="file_skripsi" accept="application/pdf" class="w-full p-2 border rounded">
        </div>

        <button class="px-4 py-2 bg-green-600 text-white rounded">Update</button>
    </form>
</x-app-layout>
