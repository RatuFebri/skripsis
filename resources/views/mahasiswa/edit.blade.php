<x-app-layout>
    <div class="max-w-xl mx-auto mt-6">
        <h1 class="text-2xl font-bold mb-4">Edit Mahasiswa</h1>

        <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium">NIM</label>
                <input type="text" name="nim" class="w-full p-2 border rounded"
                       value="{{ old('nim', $mahasiswa->nim) }}">
            </div>

            <div>
                <label class="block font-medium">Nama</label>
                <input type="text" name="nama" class="w-full p-2 border rounded"
                       value="{{ old('nama', $mahasiswa->nama) }}">
            </div>

            <div>
                <label class="block font-medium">Email</label>
                <input type="email" name="email" class="w-full p-2 border rounded"
                       value="{{ old('email', $mahasiswa->email) }}">
            </div>

            <div>
                <label class="block font-medium">Prodi</label>
                <select name="prodi_id" class="w-full p-2 border rounded">
                    @foreach ($prodis as $prodi)
                    <option value="{{ $prodi->id }}"
                        {{ $mahasiswa->prodi_id == $prodi->id ? 'selected' : '' }}>
                        {{ $prodi->nama_prodi }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium">Angkatan</label>
                <input type="text" name="angkatan" class="w-full p-2 border rounded"
                       value="{{ old('angkatan', $mahasiswa->angkatan) }}">
            </div>

            <div>
                <label class="block font-medium">Status</label>
                <select name="status" class="w-full p-2 border rounded">
                    <option value="aktif" {{ $mahasiswa->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ $mahasiswa->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="flex items-center gap-3">
                <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
                <a href="{{ route('mahasiswa.index') }}" class="text-gray-600 hover:underline">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
