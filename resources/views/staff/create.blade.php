<x-app-layout>
    <div class="max-w-xl mx-auto mt-6">
        <h1 class="text-2xl font-bold mb-4">Tambah Staff Perpustakaan</h1>

        <form action="{{ route('staff.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full p-2 border rounded" required>
                @error('name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="block font-medium">Nomor HP</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full p-2 border rounded">
                <div class="text-xs text-gray-500">Username otomatis = kata pertama nama + 3 digit terakhir HP</div>
            </div>

            <div class="flex items-center gap-3">
                <button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan & Buat Akun</button>
                <a href="{{ route('staff.index') }}" class="text-gray-600 hover:underline">Kembali</a>
            </div>
        </form>
    </div>
</x-app-layout>
