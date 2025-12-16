<x-app-layout>
    <div class="max-w-xl mx-auto mt-6">
        <h1 class="text-2xl font-bold mb-4">Edit Koordinator</h1>

        <form action="{{ route('koordinator.update', $koordinator->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium">Pilih User (koordinator)</label>
                <select name="user_id" class="w-full p-2 border rounded">
                    <option value="">-- Pilih User --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id', $koordinator->user_id) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} — {{ $user->email }}
                        </option>
                    @endforeach
                </select>
                @error('user_id') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="block font-medium">Pilih Prodi</label>
                <select name="prodi_id" class="w-full p-2 border rounded">
                    <option value="">-- Pilih Prodi --</option>
                    @foreach($prodis as $prodi)
                        <option value="{{ $prodi->id }}" {{ old('prodi_id', $koordinator->prodi_id) == $prodi->id ? 'selected' : '' }}>
                            {{ $prodi->kode_prodi ?? '' }} - {{ $prodi->nama_prodi }}
                        </option>
                    @endforeach
                </select>
                @error('prodi_id') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="block font-medium">Phone (opsional)</label>
                <input type="text" name="phone" value="{{ old('phone', $koordinator->phone) }}" class="w-full p-2 border rounded">
            </div>

            <div class="flex items-center gap-3">
                <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
                <a href="{{ route('koordinator.index') }}" class="text-gray-600 hover:underline">Kembali</a>
            </div>
        </form>
    </div>
</x-app-layout>
