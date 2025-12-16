<x-app-layout>
    <div class="max-w-xl mx-auto mt-6">
        <h1 class="text-2xl font-bold mb-4">Edit Staff</h1>

        <form action="{{ route('staff.update', $staff->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium">Nama</label>
                <input type="text" name="name" value="{{ old('name', $staff->user->name) }}" class="w-full p-2 border rounded" required>
            </div>

            <div>
                <label class="block font-medium">Nomor HP</label>
                <input type="text" name="phone" value="{{ old('phone', $staff->phone) }}" class="w-full p-2 border rounded">
            </div>
            
            <div class="flex items-center gap-3">
                <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
                <a href="{{ route('staff.index') }}" class="text-gray-600 hover:underline">Kembali</a>
            </div>
        </form>
    </div>
</x-app-layout>
