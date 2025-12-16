<x-app-layout>
    <div class="max-w-6xl mx-auto mt-6">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-bold">Manajemen Staff Perpustakaan</h1>
            <a href="{{ route('staff.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">+ Tambah Staff</a>
        </div>

        @if(session('success'))
            <div class="p-3 bg-green-100 text-green-800 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="bg-white shadow rounded overflow-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="p-3 text-left">#</th>
                        <th class="p-3 text-left">Nama</th>
                        <th class="p-3 text-left">Username</th>
                        <th class="p-3 text-left">Phone</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($staffs as $s)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">{{ $loop->iteration + ($staffs->currentPage()-1) * $staffs->perPage() }}</td>
                            <td class="p-3">{{ $s->user->name ?? '-' }}</td>
                            <td class="p-3">{{ $s->user->username ?? '-' }}</td>
                            <td class="p-3">{{ $s->phone ?? '-' }}</td>
                            <td class="p-3 text-center">
                                <a href="{{ route('staff.edit', $s->id) }}" class="text-blue-600 mr-3">Edit</a>

                                <form action="{{ route('staff.destroy', $s->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus staff dan akun user?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-4 text-center text-gray-500">Belum ada data staff.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $staffs->links() }}
        </div>
    </div>
</x-app-layout>
