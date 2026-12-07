<?php

namespace App\Http\Controllers;

use App\Models\KategoriLayanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $kategori = KategoriLayanan::withCount('layanan')
            ->when($search, function ($query) use ($search) {
                $query->where(
                    'nama_kategori',
                    'ilike',
                    "%{$search}%"
                );
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori.form', [
            'kategori' => new KategoriLayanan(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_layanan,nama_kategori',
            'deskripsi' => 'nullable|string|max:1000',
            'aktif' => 'required|boolean',
        ]);

        KategoriLayanan::create($data);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(KategoriLayanan $kategori)
    {
        return view('admin.kategori.form', compact('kategori'));
    }

    public function update(
        Request $request,
        KategoriLayanan $kategori
    ) {
        $data = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique(
                    'kategori_layanan',
                    'nama_kategori'
                )->ignore($kategori->id),
            ],

            'deskripsi' => 'nullable|string|max:1000',
            'aktif' => 'required|boolean',
        ]);

        $kategori->update($data);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriLayanan $kategori)
    {
        if ($kategori->layanan()->exists()) {
            return back()->with(
                'error',
                'Kategori masih digunakan oleh layanan laundry.'
            );
        }

        $kategori->delete();

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
