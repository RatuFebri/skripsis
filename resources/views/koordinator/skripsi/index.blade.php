<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Verifikasi Skripsi Mahasiswa</h2>

    <div class="bg-white shadow rounded p-4">
        <table class="w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 border">Nama Mahasiswa</th>
                    <th class="p-2 border">Angkatan</th>
                    <th class="p-2 border">Judul</th>
                    <th class="p-2 border">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($skripsis as $skripsi)
                    <tr>
                        <td class="p-2 border">{{ $skripsi->mahasiswa->nama }}</td>

                        <td class="p-2 border">{{ $skripsi->mahasiswa->angkatan }}</td>

                        <td class="p-2 border">{{ $skripsi->judul }}</td>

                        <td class="p-2 border">
                            <a href="{{ route('koordinator.skripsi.show', $skripsi->id) }}"
                                class="text-blue-600 font-semibold">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-4 text-center text-gray-500">
                            Tidak ada skripsi pending
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $skripsis->links() }}
        </div>
    </div>
</x-app-layout>
