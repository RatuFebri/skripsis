<x-app-layout>
    <div class="max-w-6xl mx-auto mt-6">
        <h1 class="text-2xl font-bold mb-4">Daftar Mahasiswa</h1>

        <a href="{{ route('mahasiswa.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded mb-4 inline-block">
           + Tambah Mahasiswa
        </a>

        @if(session('success'))
            <div class="p-3 bg-green-200 text-green-800 mb-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-auto bg-white shadow rounded">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="p-3 text-left">NIM</th>
                        <th class="p-3 text-left">Nama</th>
                        <th class="p-3 text-left">Email</th>
                        <th class="p-3 text-left">Prodi</th>
                        <th class="p-3 text-left">Angkatan</th>
                        <th class="p-3 text-left">Status</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mahasiswas as $m)
                    <tr class="border-b">
                        <td class="p-3">{{ $m->nim }}</td>
                        <td class="p-3">{{ $m->nama }}</td>
                        <td class="p-3">{{ $m->email }}</td>
                        <td class="p-3">{{ $m->prodi->nama_prodi }}</td>
                        <td class="p-3">{{ $m->angkatan }}</td>
                        <td class="p-3 capitalize">
                            <span class="
                                px-2 py-1 rounded text-white
                                {{ $m->status == 'aktif' ? 'bg-green-600' : 'bg-red-600' }}
                            ">
                                {{ $m->status }}
                            </span>
                        </td>
                        <td class="p-3 text-center">
                            <a href="{{ route('mahasiswa.edit', $m->id) }}" class="text-blue-600 mr-3">
                                Edit
                            </a>

                            <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="POST"
                                  class="inline-block"
                                  onsubmit="return confirm('Hapus mahasiswa?');">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $mahasiswas->links() }}
        </div>
    </div>
</x-app-layout>
