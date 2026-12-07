<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $pelanggan = Pelanggan::with('user')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('no_hp', 'ilike', "%{$search}%")
                      ->orWhereHas('user', function ($user) use ($search) {
                          $user->where('name', 'ilike', "%{$search}%")
                               ->orWhere('email', 'ilike', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('admin.pelanggan.form', [
            'pelanggan' => new Pelanggan(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string|max:1000',
            'password' => 'required|string|min:8|max:72|confirmed',
        ]);

        DB::transaction(function () use ($data) {
            $role = Role::where(
                'nama_role', 'pelanggan'
            )->firstOrFail();

            $user = User::create([
                'role_id' => $role->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'aktif' => true,
            ]);

            Pelanggan::create([
                'user_id' => $user->id,
                'no_hp' => $data['no_hp'],
                'alamat' => $data['alamat'],
            ]);
        });

        return redirect()
            ->route('admin.pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function show(Pelanggan $pelanggan)
    {
        $pelanggan->load('user');

        $pesanan = $pelanggan->pesanan()
            ->latest('tanggal_pesanan')
            ->paginate(10);

        return view('admin.pelanggan.show', compact(
            'pelanggan', 'pesanan'
        ));
    }

    public function edit(Pelanggan $pelanggan)
    {
        $pelanggan->load('user');

        return view('admin.pelanggan.form', compact('pelanggan'));
    }

    public function update(
        Request $request,
        Pelanggan $pelanggan
    ) {
        $data = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($pelanggan->user_id),
            ],

            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string|max:1000',
            'aktif' => 'required|boolean',
            'password' => 'nullable|string|min:8|max:72|confirmed',
        ]);

        DB::transaction(function () use ($data, $pelanggan) {
            $userData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'aktif' => $data['aktif'],
            ];

            if (!empty($data['password'])) {
                $userData['password'] = Hash::make($data['password']);
            }

            $pelanggan->user->update($userData);

            $pelanggan->update([
                'no_hp' => $data['no_hp'],
                'alamat' => $data['alamat'],
            ]);
        });

        return redirect()
            ->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $user = $pelanggan->user;

        if (
            $pelanggan->pesanan()->exists() ||
            $pelanggan->antarJemput()->exists() ||
            $user->pesananDibuat()->exists() ||
            $user->antarJemputDibuat()->exists() ||
            $user->antarJemputDiproses()->exists() ||
            $user->tagihanDibuat()->exists() ||
            $user->tagihanDikonfirmasi()->exists() ||
            $user->antreanDibuat()->exists() ||
            $user->antreanDiproses()->exists() ||
            $user->riwayatStatus()->exists() ||
            $user->pembayaranDibuat()->exists() ||
            $user->pembayaranDikonfirmasi()->exists()
        ) {
            return back()->with(
                'error',
                'Pelanggan memiliki riwayat transaksi. Nonaktifkan akun melalui menu edit.'
            );
        }

        DB::transaction(function () use ($pelanggan, $user) {
            $pelanggan->delete();
            $user->delete();
        });

        return redirect()
            ->route('admin.pelanggan.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}
