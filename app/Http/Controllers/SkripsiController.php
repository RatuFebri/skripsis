<?php

namespace App\Http\Controllers;

use App\Models\Skripsi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SkripsiController extends Controller
{
    // Halaman list skripsi mahasiswa (hanya skripsi miliknya)
    public function index()
    {
        $skripsi = Skripsi::where('mahasiswa_id', auth()->user()->mahasiswa->id)->first();

        return view('skripsi.index', compact('skripsi'));
    }

    public function create()
    {
        return view('skripsi.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'judul' => 'required|string|max:255',
        'abstrak' => 'nullable|string',
        'file_skripsi' => 'required|mimes:pdf|max:20480',
        'tahun' => 'required|digits:4'
    ]);

    $filePath = $request->file('file_skripsi')->store('skripsi', 'public');

    $mahasiswaId = auth()->user()->mahasiswa->id;

    Skripsi::create([
        'mahasiswa_id' => $mahasiswaId,
        'judul' => $request->judul,
        'abstrak' => $request->abstrak,
        'file_skripsi' => $filePath,
        'tahun' => $request->tahun,
        'status' => 'pending'
    ]);

    return redirect()->route('skripsi.index')
        ->with('success', 'Skripsi berhasil diupload, menunggu verifikasi.');
}


    public function edit($id)
    {
        $skripsi = Skripsi::where('mahasiswa_id', Auth::id())->findOrFail($id);

        return view('skripsi.edit', compact('skripsi'));
    }

    public function update(Request $request, $id)
    {
        $skripsi = Skripsi::where('mahasiswa_id', Auth::id())->findOrFail($id);

        if ($skripsi->status == 'verified') {
            return back()->with('error', 'Skripsi sudah diverifikasi, tidak dapat diubah.');
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'abstrak' => 'nullable|string',
            'file_skripsi' => 'nullable|mimes:pdf|max:20480',
            'tahun' => 'required|digits:4'
        ]);

        $data = $request->only(['judul', 'abstrak', 'tahun']);

        if ($request->hasFile('file_skripsi')) {
            Storage::disk('public')->delete($skripsi->file_skripsi);

            $data['file_skripsi'] = $request->file('file_skripsi')->store('skripsi', 'public');
        }

        $skripsi->update($data);

        return redirect()->route('skripsi.index')->with('success', 'Skripsi berhasil diperbarui.');
    }

    // List skripsi pending milik prodi koordinator
// public function verifikasiIndex()
// {
//     $user = auth()->user();

//     // cari prodi milik koordinator
//     $prodi = $user->koordinator->prodi_id;

//     $skripsis = Skripsi::whereHas('mahasiswa', function ($q) use ($prodi) {
//         $q->where('prodi_id', $prodi);
//     })
//     ->where('status', 'pending')
//     ->latest()
//     ->paginate(10);

//     return view('koordinator.skripsi.index', compact('skripsis'));
// }
public function verifikasiIndex()
{
    $user = auth()->user();

    if (!$user->koordinator) {
        return abort(403, 'Anda bukan koordinator');
    }

    $prodi = auth()->user()->koordinator->prodi_id;

$skripsis = Skripsi::whereHas('mahasiswa', function ($q) use ($prodi) {
    $q->where('prodi_id', $prodi); 
})
->where('status', 'pending')
->latest()
->paginate(10);


    return view('koordinator.skripsi.index', compact('skripsis'));
}

// detail skripsi
public function verifikasiShow(Skripsi $skripsi)
{
    return view('koordinator.skripsi.show', compact('skripsi'));
}

// approve
public function approve(Skripsi $skripsi)
{
    $skripsi->update([
        'status' => 'verified',
        'catatan_verifikasi' => null,
    ]);

    return redirect()->route('koordinator.skripsi.index')
        ->with('success', 'Skripsi berhasil diverifikasi.');
}

// reject
public function reject(Request $request, Skripsi $skripsi)
{
    $request->validate([
        'catatan_verifikasi' => 'required|string',
    ]);

    $skripsi->update([
        'status' => 'rejected',
        'catatan_verifikasi' => $request->catatan_verifikasi,
    ]);

    return redirect()->route('koordinator.skripsi.index')
        ->with('success', 'Skripsi berhasil ditolak.');
}

public function perpustakaanIndex(Request $request)
{
    $keyword = $request->keyword;

    $skripsis = Skripsi::where('status', 'verified')
        ->whereHas('mahasiswa', function ($q) use ($keyword) {
            if ($keyword) {
                $q->where('nama', 'like', "%$keyword%");
            }
        })
        ->latest()
        ->paginate(10);

    return view('perpus.skripsi.index', compact('skripsis'));
}

public function perpustakaanShow(Skripsi $skripsi)
{
    if ($skripsi->status !== 'verified') {
        return abort(403, 'Skripsi ini belum diverifikasi.');
    }

    return view('perpus.skripsi.show', compact('skripsi'));
}


}
