<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-semibold">Tambah Koordinator</h2>
    </x-slot>

    <div class="p-6">

        <form action="{{ route('koordinator.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium">Nama</label>
                <input type="text" name="name" class="w-full rounded border" required>
            </div>

            <div>
                <label class="block font-medium">Program Studi</label>
                <select name="prodi_id" class="w-full rounded border" required>
                    <option value="">-- Pilih Prodi --</option>
                    @foreach ($prodis as $p)
                        <option value="{{ $p->id }}">{{ $p->nama_prodi }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium">Nomor HP (opsional)</label>
                <input type="text" name="phone" class="w-full rounded border">
            </div>

            <button class="px-4 py-2 bg-blue-600 text-white rounded">
                Simpan
            </button>

        </form>

    </div>

</x-app-layout>
