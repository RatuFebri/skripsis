<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\Request;
use App\Models\User;   // ← WAJIB TAMBAH INI

class MahasiswaController extends Controller
{

    public function index()
    {
        $mahasiswas = Mahasiswa::with('prodi')->latest()->paginate(10);
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        $prodis = Prodi::all();
        return view('mahasiswa.create', compact('prodis'));
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'nim' => 'required|unique:mahasiswas',
    //         'nama' => 'required',
    //         'email' => 'required|email|unique:mahasiswas',
    //         'prodi_id' => 'required',
    //         'angkatan' => 'required',
    //         'status' => 'required'
    //     ]);

    //     Mahasiswa::create($request->all());

    //     return redirect()->route('mahasiswa.index')
    //                      ->with('success', 'Mahasiswa berhasil ditambahkan.');
    // }

    public function store(Request $request)
{
    $request->validate([
        'nim' => 'required|unique:mahasiswas',
        'nama' => 'required|string|max:255',
        'email' => 'required|email|unique:mahasiswas',
        'prodi_id' => 'required',
        'angkatan' => 'required',
        'status' => 'required'
    ]);

    // Ambil kata pertama dari nama
    $namaPertama = strtolower(explode(' ', trim($request->nama))[0]);

    // Ambil 3 digit terakhir NIM
    $tigaDigit = substr($request->nim, -3);

    // Buat username
    $username = $namaPertama . $tigaDigit;

    // Buat user baru
    $user = User::create([
        'name' => $request->nama,
        'username' => $username,
        'password' => bcrypt('1234567'),
    ]);

    // Assign role mahasiswa
    if (!$user->hasRole('mahasiswa')) {
        $user->assignRole('mahasiswa');
    }

    // Buat data mahasiswa dengan menghubungkan user_id
    Mahasiswa::create([
        'nim' => $request->nim,
        'nama' => $request->nama,
        'email' => $request->email,
        'prodi_id' => $request->prodi_id,
        'angkatan' => $request->angkatan,
        'status' => $request->status,
        'user_id' => $user->id,  // SIMPAN FK
    ]);

    return redirect()->route('mahasiswa.index')
                     ->with('success', 'Mahasiswa dan akun user berhasil dibuat.');
}


    public function edit(Mahasiswa $mahasiswa)
    {
        $prodis = Prodi::all();
        return view('mahasiswa.edit', compact('mahasiswa', 'prodis'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama' => 'required',
            'email' => 'required|email|unique:mahasiswas,email,' . $mahasiswa->id,
            'prodi_id' => 'required',
            'angkatan' => 'required',
            'status' => 'required'
        ]);

        $mahasiswa->update($request->all());

        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Mahasiswa berhasil dihapus.');
    }
}

