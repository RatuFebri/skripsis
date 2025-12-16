<x-app-layout>
    <div class="max-w-6xl mx-auto mt-6">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-bold">Manajemen Koordinator</h1>
            <a href="{{ route('koordinator.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">
                + Tambah Koordinator
            </a>
        </div>

        @if(session('success'))
            <div class="p-3 bg-green-100 text-green-800 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded overflow-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="p-3 text-left">#</th>
                        <th class="p-3 text-left">Nama</th>
                        <th class="p-3 text-left">Username</th>
                        <th class="p-3 text-left">Prodi</th>
                        <th class="p-3 text-left">Phone</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($koordinators as $k)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">{{ $loop->iteration + ($koordinators->currentPage()-1) * $koordinators->perPage() }}</td>
                            <td class="p-3">
                                {{ $k->user->name ?? '-' }}
                                <div class="text-xs text-gray-500">{{ $k->user->roles->pluck('name')->join(', ') }}</div>
                            </td>
                            <td class="p-3">{{ $k->user->username ?? '-' }}</td>
                            <td class="p-3">{{ $k->prodi->nama_prodi ?? '-' }}</td>
                            <td class="p-3">{{ $k->phone ?? '-' }}</td>
                            <td class="p-3 text-center">
                                <a href="{{ route('koordinator.edit', $k->id) }}" class="text-blue-600 mr-3">Edit</a>

                                <form action="{{ route('koordinator.destroy', $k->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus koordinator ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-4 text-center text-gray-500">Belum ada data koordinator.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $koordinators->links() }}
        </div>
    </div>
</x-app-layout>
