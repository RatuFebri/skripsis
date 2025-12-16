<x-app-layout>
    <h2 class="text-2xl font-bold mb-4">Upload Skripsi</h2>

    <form action="{{ route('skripsi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label>Judul Skripsi</label>
            <input type="text" name="judul" class="w-full p-2 border rounded">
        </div>

        <div>
            <label>Abstrak</label>
            <textarea name="abstrak" class="w-full p-2 border rounded"></textarea>
        </div>

        <div>
            <label>Tahun</label>
            <input type="number" name="tahun" class="w-full p-2 border rounded">
        </div>

        <div>
            <label>File PDF Skripsi</label>
            <input type="file" name="file_skripsi" accept="application/pdf" class="w-full p-2 border rounded">
        </div>

        <button class="px-4 py-2 bg-blue-600 text-white rounded">Submit</button>
    </form>
</x-app-layout>
