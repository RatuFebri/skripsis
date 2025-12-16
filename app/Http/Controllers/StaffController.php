<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{

    public function index()
    {
        $staffs = Staff::with('user')->latest()->paginate(12);
        return view('staff.index', compact('staffs'));
    }

    public function create()
    {
        return view('staff.create');
    }

    // helper private untuk generate username unik
    protected function generateUsername(string $name, ?string $phone): string
    {
        $first = strtolower(explode(' ', trim($name))[0] ?? 'user');
        $cleanPhone = preg_replace('/\D/', '', $phone ?? '');
        $lastThree = substr($cleanPhone, -3) ?: substr(md5(time()), 0, 3);
        $base = $first . $lastThree;
        $username = $base;
        $i = 0;
        while (User::where('username', $username)->exists()) {
            $i++;
            $username = $base . $i;
        }
        return $username;
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required','string','max:255'],
            'phone' => ['nullable','string','max:30'],
        ]);

        // 1. generate username
        $username = $this->generateUsername($request->name, $request->phone);

        // 2. create user
        $user = User::create([
            'name' => $request->name,
            'username' => $username,
            // default password: ganti sesuai kebutuhan
            'password' => bcrypt('1234567'),
        ]);

        // 3. assign role staff-perpustakaan
        if (! $user->hasRole('staffperpus')) {
            $user->assignRole('staffperpus');
        }

        // 4. create staff record
        $staff = Staff::create([
            'user_id' => $user->id,
            'phone' => $request->phone,
        ]);

        return redirect()->route('staff.index')->with('success', 'Staff perpustakaan & akun berhasil dibuat.');
    }

    public function edit(Staff $staff)
    {
        return view('staff.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'name' => ['required','string','max:255'],
            'phone' => ['nullable','string','max:30'],
            'nip' => ['nullable','string','max:50'],
            // jika ingin boleh mengubah username manual, validasi tambahan diperlukan
        ]);

        // update user name
        $user = $staff->user;
        $user->name = $request->name;

        // OPTIONAL: jika ingin otomatis regenerate username saat name/phone berubah,
        // uncomment baris berikut (jika tidak ingin ubah username, jangan regenerate)
        // $user->username = $this->generateUsername($request->name, $request->phone);

        $user->save();

        // update staff fields
        $staff->update([
            'phone' => $request->phone,
            'nip' => $request->nip,
        ]);

        return redirect()->route('staff.index')->with('success', 'Data staff berhasil diperbarui.');
    }

    public function destroy(Staff $staff)
    {
        $user = $staff->user;

        // hapus staff record (user akan dihapus manual di bawah)
        $staff->delete();

        // HAPUS user juga — jika ingin tidak otomatis hapus user, ubah logika ini.
        if ($user) {
            $user->delete();
        }

        return redirect()->route('staff.index')->with('success', 'Staff dan akun user berhasil dihapus.');
    }
}
