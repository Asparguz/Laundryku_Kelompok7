<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\KategoriLayanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LayananController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $layanan = Layanan::with('kategori')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'ilike', "%{$search}%")
                      ->orWhereHas('kategori', function ($kategori) use ($search) {
                          $kategori->where(
                              'nama_kategori',
                              'ilike',
                              "%{$search}%"
                          );
                      });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.layanan.index', compact('layanan'));
    }

    public function create()
    {
        $kategori = KategoriLayanan::orderBy(
            'nama_kategori'
        )->get();

        return view('admin.layanan.form', [
            'layanan' => new Layanan(),
            'kategori' => $kategori,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        Layanan::create($data);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        $kategori = KategoriLayanan::orderBy(
            'nama_kategori'
        )->get();

        return view('admin.layanan.form', compact(
            'layanan', 'kategori'
        ));
    }

    public function update(
        Request $request,
        Layanan $layanan
    ) {
        $data = $this->validasi($request, $layanan->id);

        $layanan->update($data);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        if ($layanan->detailPesanan()->exists()) {
            return back()->with(
                'error',
                'Layanan sudah digunakan dalam transaksi. Nonaktifkan melalui menu edit.'
            );
        }

        $layanan->delete();

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }

    private function validasi(
        Request $request,
        ?int $id = null
    ): array {
        $unique = Rule::unique('layanan', 'nama')
            ->where(function ($query) use ($request) {
                return $query->where(
                    'kategori_layanan_id',
                    $request->input('kategori_layanan_id')
                );
            });

        if ($id !== null) {
            $unique->ignore($id);
        }

        return $request->validate([
            'kategori_layanan_id' => [
                'required',
                'exists:kategori_layanan,id',
            ],

            'nama' => [
                'required',
                'string',
                'max:100',
                $unique,
            ],

            'deskripsi' => 'nullable|string|max:1000',
            'tarif' => 'required|numeric|min:1|max:9999999999.99|decimal:0,2',
            'satuan' => 'required|in:kg,pcs',
            'estimasi_jam' => 'required|integer|min:1|max:720',
            'aktif' => 'required|boolean',
        ]);
    }
}
