<?php

namespace App\Http\Controllers;

use App\Models\Koordinator;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KoordinatorController extends Controller
{
    

    public function index()
    {
        $koordinators = Koordinator::with(['user', 'prodi'])->latest()->paginate(12);
        return view('koordinator.index', compact('koordinators'));
    }

    public function create()
    {
        // ambil semua prodi yang belum punya koordinator
        $assignedProdiIds = Koordinator::pluck('prodi_id')->toArray();
        $prodis = Prodi::whereNotIn('id', $assignedProdiIds)->get();

        // ambil user yang memiliki role 'prodi' (calon koordinator)
        // dan yang belum menjadi koordinator (optional)
        $assignedUserIds = Koordinator::pluck('user_id')->toArray();
        $users = User::role('prodi')->whereNotIn('id', $assignedUserIds)->get();

        return view('koordinator.create', compact('prodis', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required','string','max:255'],
            'prodi_id' => ['required','exists:prodis,id', Rule::unique('koordinators','prodi_id')],
            'phone' => ['nullable','string','max:30'],
        ]);

        // AMBIL KATA PERTAMA DARI NAMA
        $firstName = strtolower(explode(" ", trim($request->name))[0]);

        // AMBIL 3 DIGIT TERAKHIR NOMOR HP (DIBERSIHKAN DARI SPASI/DASH)
        $cleanPhone = preg_replace('/\D/', '', $request->phone); // Hapus karakter non-angka
        $lastThree = substr($cleanPhone, -3);

        // GENERATE USERNAME
        $username = $firstName . $lastThree;

        // 1. Membuat user baru
        $user = User::create([
            'name' => $request->name,
            'username' => $username,
            'password' => bcrypt('1234567'),
        ]);

        // 2. Assign role prodi (koordinator)
        $user->assignRole('prodi');


        // 3. Membuat Koordinator
        Koordinator::create([
            'user_id' => $user->id,
            'prodi_id' => $request->prodi_id,
            'phone' => $request->phone,
        ]);

        return redirect()->route('koordinator.index')
            ->with('success', 'Koordinator & akun user berhasil dibuat.');
    }


    public function edit(Koordinator $koordinator)
    {
        // Untuk edit: tampilkan semua prodi (termasuk prodi saat ini),
        // dan semua user dengan role 'prodi' (termasuk user saat ini)
        $prodis = Prodi::all();
        $users = User::role('prodi')->get();

        return view('koordinator.edit', compact('koordinator','prodis','users'));
    }

    public function update(Request $request, Koordinator $koordinator)
    {
        $request->validate([
            'user_id' => ['required','exists:users,id', Rule::unique('koordinators','user_id')->ignore($koordinator->id)],
            'prodi_id' => ['required','exists:prodis,id', Rule::unique('koordinators','prodi_id')->ignore($koordinator->id)],
            'phone' => ['nullable','string','max:30'],
        ]);

        // jika prodi atau user berubah, update
        $koordinator->update($request->only('user_id','prodi_id','phone'));

        // pastikan user punya role 'prodi'
        $user = User::find($request->user_id);
        if (!$user->hasRole('prodi')) {
            $user->assignRole('prodi');
        }

        return redirect()->route('koordinator.index')->with('success', 'Koordinator berhasil diperbarui.');
    }

    public function destroy(Koordinator $koordinator)
    {
        // simpan user id untuk referensi (opsional: lepas role)
        $user = $koordinator->user;

        $koordinator->delete();

        // opsional: lepas role 'prodi' dari user jika tidak lagi ingin jadi koordinator
        // jika user tidak terkait ke koordinators lagi, kamu bisa unassign role
        if ($user && $user->hasRole('prodi')) {
            $still = Koordinator::where('user_id', $user->id)->exists();
            if (!$still) {
                // jika ingin otomatis lepas role uncomment baris dibawah
                // $user->removeRole('prodi');
            }
        }

        return redirect()->route('koordinator.index')->with('success', 'Koordinator berhasil dihapus.');
    }
}
