<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // ==========================================
    // HALAMAN LOGIN PELANGGAN
    // ==========================================

    public function showLogin()
    {
        return view('auth.login');
    }


    // ==========================================
    // HALAMAN LOGIN ADMIN
    // ==========================================

    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }


    // ==========================================
    // PROSES LOGIN PELANGGAN
    // ==========================================

    public function login(Request $request)
    {
        return $this->prosesLogin(
            $request,
            'pelanggan'
        );
    }


    // ==========================================
    // PROSES LOGIN ADMIN
    // ==========================================

    public function adminLogin(Request $request)
    {
        return $this->prosesLogin(
            $request,
            'admin'
        );
    }


    // ==========================================
    // VALIDASI LOGIN BERDASARKAN ROLE
    // ==========================================

    private function prosesLogin(
        Request $request,
        string $namaRole
    ) {
        $request->merge([
            'email' => strtolower(
                trim((string) $request->input('email'))
            ),
        ]);

        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $role = Role::where(
            'nama_role',
            $namaRole
        )->first();

        if (!$role) {

            return back()
                ->withErrors([
                    'email' => 'Role pengguna tidak tersedia.',
                ])
                ->withInput(
                    $request->only('email')
                );
        }

        $berhasil = Auth::attempt([
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role_id' => $role->id,
            'aktif' => true,
        ]);

        if (!$berhasil) {

            return back()
                ->withErrors([
                    'email' => 'Email atau password salah, akun tidak aktif, atau halaman login tidak sesuai.',
                ])
                ->withInput(
                    $request->only('email')
                );
        }

        // Mencegah session fixation
        $request->session()->regenerate();

        // Menghapus tujuan redirect sebelumnya
        $request->session()->forget('url.intended');

        if ($namaRole === 'admin') {

            return redirect()
                ->route('admin.dashboard')
                ->with(
                    'success',
                    'Selamat datang, Administrator!'
                );
        }

        return redirect()
            ->route('pelanggan.dashboard')
            ->with(
                'success',
                'Selamat datang di LaundryKu!'
            );
    }


    // ==========================================
    // HALAMAN REGISTRASI PELANGGAN
    // ==========================================

    public function showRegister()
    {
        return view('auth.register');
    }


    // ==========================================
    // PROSES REGISTRASI PELANGGAN
    // ==========================================

    public function register(Request $request)
    {
        $request->merge([
            'email' => strtolower(
                trim((string) $request->input('email'))
            ),
        ]);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100'
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email'
            ],

            'no_hp' => [
                'required',
                'string',
                'max:20'
            ],

            'alamat' => [
                'required',
                'string',
                'max:1000'
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'max:72',
                'confirmed'
            ],

        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        $role = Role::where(
            'nama_role',
            'pelanggan'
        )->firstOrFail();

        $user = DB::transaction(function () use (
            $validated,
            $role
        ) {

            $user = User::create([
                'role_id' => $role->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make(
                    $validated['password']
                ),
                'aktif' => true,
            ]);

            Pelanggan::create([
                'user_id' => $user->id,
                'no_hp' => $validated['no_hp'],
                'alamat' => $validated['alamat'],
            ]);

            return $user;
        });

        Auth::login($user);

        $request->session()->regenerate();

        $request->session()->forget('url.intended');

        return redirect()
            ->route('pelanggan.dashboard')
            ->with(
                'success',
                'Registrasi berhasil. Selamat datang di LaundryKu!'
            );
    }


    // ==========================================
    // REDIRECT DASHBOARD BERDASARKAN ROLE
    // ==========================================

    public function dashboard(Request $request)
    {
        $user = $request->user();

        abort_unless(
            $user instanceof User && $user->aktif,
            403
        );

        if ($user->isAdmin()) {

            return redirect()
                ->route('admin.dashboard');
        }

        if ($user->isPelanggan()) {

            return redirect()
                ->route('pelanggan.dashboard');
        }

        abort(403, 'Hak akses tidak tersedia.');
    }


    // ==========================================
    // PROSES LOGOUT
    // ==========================================

    public function logout(Request $request)
    {
        $user = $request->user();

        $admin = $user instanceof User
            && $user->isAdmin();

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        if ($admin) {

            return redirect()
                ->route('admin.login')
                ->with(
                    'success',
                    'Berhasil keluar dari akun Admin.'
                );
        }

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Berhasil keluar dari akun pelanggan.'
            );
    }
}
