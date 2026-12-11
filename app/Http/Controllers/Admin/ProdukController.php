<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $jenis = $request->query('jenis', 'semua');
        $status = $request->query('status', 'semua');

        $totalSemua = DB::table('produk')->count();

        $query = DB::table('produk');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if (in_array($jenis, ['hidden_box', 'crystal_box'], true)) {
            $query->where('jenis', $jenis);
        } else {
            $jenis = 'semua';
        }

        if (in_array($status, ['aktif', 'nonaktif'], true)) {
            $query->where('status_produk', $status);
        } else {
            $status = 'semua';
        }

        $produk = $query->orderBy('id_produk', 'asc')->get();

        return view('admin.produk.index', compact(
            'produk',
            'totalSemua',
            'search',
            'jenis',
            'status'
        ));
    }

    public function create()
    {
        return view('admin.produk.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:100|unique:produk,nama_produk',
            'jenis' => 'required|in:hidden_box,crystal_box',
            'status_produk' => 'required|in:aktif,nonaktif',
            'harga_sewa' => 'required|numeric|min:0',
            'stok_fisik' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string|max:2000',
            'foto_produk' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.unique' => 'Nama produk sudah terdaftar, gunakan nama lain.',
            'jenis.required' => 'Jenis kategori wajib dipilih.',
            'harga_sewa.required' => 'Harga sewa wajib diisi.',
            'stok_fisik.required' => 'Stok fisik wajib diisi.',
            'foto_produk.required' => 'Foto produk wajib diunggah.',
            'foto_produk.image' => 'File harus berupa gambar.',
            'foto_produk.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'foto_produk.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $pathFoto = null;
        if ($request->hasFile('foto_produk')) {
            $pathFoto = $request->file('foto_produk')->store('produk', 'public');
        }

        DB::table('produk')->insert([
            'nama_produk' => trim($validated['nama_produk']),
            'jenis' => $validated['jenis'],
            'deskripsi' => $validated['deskripsi'] ? trim($validated['deskripsi']) : null,
            'harga_sewa' => $validated['harga_sewa'],
            'stok_fisik' => $validated['stok_fisik'],
            'foto_produk' => $pathFoto,
            'status_produk' => $validated['status_produk'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk "' . $validated['nama_produk'] . '" berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $produk = DB::table('produk')->where('id_produk', $id)->first();
        if (!$produk) {
            abort(404);
        }

        $minStok = $this->hitungAlokasiTerbesar($id);

        return view('admin.produk.edit', compact('produk', 'minStok'));
    }

    public function update(Request $request, $id)
    {
        $produk = DB::table('produk')->where('id_produk', $id)->first();
        if (!$produk) {
            abort(404);
        }

        $minStok = $this->hitungAlokasiTerbesar($id);

        $validated = $request->validate([
            'nama_produk' => [
                'required',
                'string',
                'max:100',
                Rule::unique('produk', 'nama_produk')->ignore($id, 'id_produk'),
            ],
            'jenis' => 'required|in:hidden_box,crystal_box',
            'status_produk' => 'required|in:aktif,nonaktif',
            'harga_sewa' => 'required|numeric|min:0',
            'stok_fisik' => 'required|integer|min:' . $minStok,
            'deskripsi' => 'nullable|string|max:2000',
            'foto_produk' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.unique' => 'Nama produk sudah digunakan produk lain.',
            'stok_fisik.min' => "Stok fisik minimal {$minStok} unit sesuai alokasi pesanan aktif mendatang.",
            'foto_produk.image' => 'File harus berupa gambar.',
            'foto_produk.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'foto_produk.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $pathFoto = $produk->foto_produk;
        if ($request->hasFile('foto_produk')) {
            if ($produk->foto_produk && Storage::disk('public')->exists($produk->foto_produk)) {
                Storage::disk('public')->delete($produk->foto_produk);
            }
            $pathFoto = $request->file('foto_produk')->store('produk', 'public');
        }

        DB::table('produk')->where('id_produk', $id)->update([
            'nama_produk' => trim($validated['nama_produk']),
            'jenis' => $validated['jenis'],
            'deskripsi' => $validated['deskripsi'] ? trim($validated['deskripsi']) : null,
            'harga_sewa' => $validated['harga_sewa'],
            'stok_fisik' => $validated['stok_fisik'],
            'foto_produk' => $pathFoto,
            'status_produk' => $validated['status_produk'],
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Perubahan pada "' . $validated['nama_produk'] . '" berhasil disimpan.');
    }

    public function destroy($id)
    {
        $produk = DB::table('produk')->where('id_produk', $id)->first();
        if (!$produk) {
            abort(404);
        }

        // Cegah hapus permanen jika produk sudah pernah masuk pesanan pelanggan
        $pernahDipesan = DB::table('detail_pesanan')->where('id_produk', $id)->exists();
        if ($pernahDipesan) {
            return redirect()->route('admin.produk.index')
                ->withErrors(['hapus' => 'Produk "' . $produk->nama_produk . '" tidak dapat dihapus karena sudah memiliki riwayat pesanan. Silakan ubah statusnya menjadi Nonaktif.']);
        }

        // Hapus file foto dari storage/app/public jika ada
        if (!empty($produk->foto_produk) && Storage::disk('public')->exists($produk->foto_produk)) {
            Storage::disk('public')->delete($produk->foto_produk);
        }

        DB::table('produk')->where('id_produk', $id)->delete();

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk "' . $produk->nama_produk . '" berhasil dihapus.');
    }

    private function hitungAlokasiTerbesar($idProduk): int
    {
        $maxAlokasi = DB::table('detail_pesanan')
            ->join('pesanan', 'detail_pesanan.id_pesanan', '=', 'pesanan.id_pesanan')
            ->where('detail_pesanan.id_produk', $idProduk)
            ->whereDate('pesanan.tanggal_acara', '>=', now()->toDateString())
            ->whereNotIn('pesanan.status_pesanan', ['Ditolak', 'Dibatalkan', 'Selesai'])
            ->selectRaw('pesanan.periode_stok, SUM(detail_pesanan.jumlah) as total_unit')
            ->groupBy('pesanan.periode_stok')
            ->orderByDesc('total_unit')
            ->first();

        return (int) ($maxAlokasi->total_unit ?? 0);
    }
}