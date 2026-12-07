<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProfilController extends Controller
{
    // ==========================================
    // MENAMPILKAN PROFIL PELANGGAN
    // ==========================================

    public function index(Request $request)
    {
        $user = $this->ambilUser($request);

        $pelanggan = $user->pelanggan;

        $totalPesanan = $pelanggan->pesanan()->count();

        $pesananAktif = $pelanggan->pesanan()
            ->whereNotIn('status', [
                'selesai',
                'dibatalkan',
            ])
            ->count();

        $pesananSelesai = $pelanggan->pesanan()
            ->where('status', 'selesai')
            ->count();

        return view('profil.index', compact(
            'user',
            'pelanggan',
            'totalPesanan',
            'pesananAktif',
            'pesananSelesai'
        ));
    }

    // ==========================================
    // FORM EDIT PROFIL
    // ==========================================

    public function edit(Request $request)
    {
        $user = $this->ambilUser($request);

        $pelanggan = $user->pelanggan;

        return view('profil.edit', compact(
            'user',
            'pelanggan'
        ));
    }

    // ==========================================
    // MENYIMPAN PERUBAHAN PROFIL
    // ==========================================

    public function update(Request $request)
    {
        $user = $this->ambilUser($request);

        $request->merge([
            'email' => Str::lower(
                trim((string) $request->input('email'))
            ),
        ]);

        $data = $request->validate([
            'name' => 'required|string|max:100',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user->id),
            ],

            'no_hp' => [
                'required',
                'string',
                'max:20',
                'regex:/^\+?[0-9]{8,15}$/',
            ],

            'alamat' => 'required|string|max:1000',
        ], [
            'name.required' =>
                'Nama lengkap wajib diisi.',

            'email.required' =>
                'Email wajib diisi.',

            'email.email' =>
                'Format email tidak valid.',

            'email.unique' =>
                'Email sudah digunakan oleh akun lain.',

            'no_hp.required' =>
                'Nomor HP wajib diisi.',

            'no_hp.regex' =>
                'Nomor HP harus terdiri dari 8 sampai 15 angka.',

            'alamat.required' =>
                'Alamat wajib diisi.',
        ]);

        DB::transaction(function () use ($user, $data) {

            $user = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            $user->name = $data['name'];

            if ($user->email !== $data['email']) {

                $user->email = $data['email'];

                $user->email_verified_at = null;
            }

            $user->save();

            $user->pelanggan()->update([
                'no_hp' => $data['no_hp'],
                'alamat' => $data['alamat'],
            ]);
        });

        return redirect()
            ->route('pelanggan.profil.index')
            ->with(
                'success',
                'Profil berhasil diperbarui.'
            );
    }

    // ==========================================
    // FORM GANTI PASSWORD
    // ==========================================

    public function password(Request $request)
    {
        $user = $this->ambilUser($request);

        return view('profil.password', compact('user'));
    }

    // ==========================================
    // MENYIMPAN PASSWORD BARU
    // ==========================================

    public function updatePassword(Request $request)
    {
        $user = $this->ambilUser($request);

        $data = $request->validate([
            'password_lama' =>
                'required|string|max:72',

            'password' => [
                'required',
                'string',
                'min:8',
                'max:72',
                'confirmed',
                'different:password_lama',
            ],
        ], [
            'password_lama.required' =>
                'Password lama wajib diisi.',

            'password.required' =>
                'Password baru wajib diisi.',

            'password.min' =>
                'Password baru minimal 8 karakter.',

            'password.confirmed' =>
                'Konfirmasi password tidak sesuai.',

            'password.different' =>
                'Password baru harus berbeda dari password lama.',
        ]);

        DB::transaction(function () use ($user, $data) {

            $user = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            if (!Hash::check(
                $data['password_lama'],
                $user->password
            )) {

                throw ValidationException::withMessages([
                    'password_lama' =>
                        'Password lama tidak sesuai.',
                ]);
            }

            $user->password = Hash::make(
                $data['password']
            );

            $user->remember_token = Str::random(60);

            $user->save();
        });

        $request->session()->regenerate();

        return redirect()
            ->route('pelanggan.profil.index')
            ->with(
                'success',
                'Password berhasil diperbarui.'
            );
    }

    // ==========================================
    // VALIDASI HAK AKSES PELANGGAN
    // ==========================================

    private function ambilUser(Request $request): User
    {
        $user = $request->user();

        abort_unless(
            $user instanceof User,
            403
        );

        abort_unless(
            $user->isPelanggan() &&
            $user->aktif &&
            $user->pelanggan,
            403,
            'Anda tidak memiliki akses ke halaman ini.'
        );

        return $user;
    }
}
