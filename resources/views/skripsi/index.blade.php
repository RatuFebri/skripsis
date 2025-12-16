<x-app-layout>
    <h2 class="text-2xl font-bold mb-4">Skripsi Saya</h2>

    {{-- Jika belum upload skripsi, tampilkan tombol upload --}}
    @if (!$skripsi)
        <a href="{{ route('skripsi.create') }}" 
           class="px-4 py-2 bg-blue-600 text-white rounded mb-4 inline-block">
           Upload Skripsi
        </a>

        <p class="text-gray-600">Anda belum mengupload skripsi.</p>

    @else
        {{-- Jika sudah upload, tampilkan tabel --}}
        <table class="w-full bg-white shadow rounded">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-3">Judul</th>
                    <th class="p-3">Tahun</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Action</th>
                </tr>
            </thead>

            <tbody>
                <tr class="border-b">
                    <td class="p-3">{{ $skripsi->judul }}</td>
                    <td class="p-3">{{ $skripsi->tahun }}</td>
                    <td class="p-3 capitalize">{{ $skripsi->status }}</td>
                    <td class="p-3">

                        <a href="{{ asset('storage/' . $skripsi->file_skripsi) }}" 
                           target="_blank" class="text-blue-600">
                           Lihat
                        </a>

                        {{-- Kalau belum diverifikasi boleh edit --}}
                        @if ($skripsi->status != 'verified')
                            |
                            <a href="{{ route('skripsi.edit', $skripsi->id) }}" 
                               class="text-green-600">
                               Edit
                            </a>
                        @endif

                    </td>
                </tr>
            </tbody>
        </table>
    @endif
</x-app-layout>
