<x-app-layout>
    <div class="max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold mb-4">Daftar Prodi</h1>

        <a href="{{ route('prodi.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded mb-4 inline-block">
            + Tambah Prodi
        </a>

        @if(session('success'))
            <div class="p-3 bg-green-200 mb-3">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full border">
            <thead>
                <tr class="bg-gray-100 border">
                    <th class="p-2 border">Kode Prodi</th>
                    <th class="p-2 border">Nama Prodi</th>
                    <th class="p-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prodis as $prodi)
                <tr>
                    <td class="p-2 border">{{ $prodi->kode_prodi }}</td>
                    <td class="p-2 border">{{ $prodi->nama_prodi }}</td>
                    <td class="p-2 border">
                        <a href="{{ route('prodi.edit', $prodi->id) }}" class="text-blue-600">Edit</a>
                        <form action="{{ route('prodi.destroy', $prodi->id) }}" method="POST"
                              class="inline-block" onsubmit="return confirm('Hapus Prodi?');">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 ml-2">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-3">
            {{ $prodis->links() }}
        </div>
    </div>
</x-app-layout>
