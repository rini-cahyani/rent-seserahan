<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('q');
        $status = $request->input('status', 'semua');

        $query = Pengembalian::with([
            'pesanan.detailPesanan.produk'
        ]);

        // Pencarian berdasarkan kode booking atau nama pelanggan
        if ($search) {
            $query->whereHas('pesanan', function ($q) use ($search) {
                $q->where('kode_booking', 'like', "%{$search}%")
                    ->orWhere('nama_pelanggan', 'like', "%{$search}%");
            });
        }

        // Filter status pengembalian
        if ($status !== 'semua') {
            $query->where('status_pengembalian', $status);
        }

        $pengembalian = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $totalSemua = Pengembalian::count();
        $totalBelum = Pengembalian::where(
            'status_pengembalian',
            'Belum Dikembalikan'
        )->count();

        $totalMenunggu = Pengembalian::where(
            'status_pengembalian',
            'Menunggu Pemeriksaan'
        )->count();

        $totalSelesai = Pengembalian::where(
            'status_pengembalian',
            'Sudah Diperiksa'
        )->count();

        return view('admin.pengembalian.index', compact(
            'pengembalian',
            'search',
            'status',
            'totalSemua',
            'totalBelum',
            'totalMenunggu',
            'totalSelesai'
        ));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'tanggal_pengembalian_aktual' => 'required|date',
            'kondisi_barang' => 'required|in:Baik,Rusak Ringan,Rusak Berat,Tidak Lengkap',
            'catatan_admin' => 'nullable|string',
        ]);

        $pengembalian = Pengembalian::findOrFail($id);

        $pengembalian->update([
            'tanggal_pengembalian_aktual' => $validated['tanggal_pengembalian_aktual'],
            'kondisi_barang' => $validated['kondisi_barang'],
            'catatan_admin' => $validated['catatan_admin'] ?? null,
            'status_pengembalian' => 'Sudah Diperiksa',
        ]);

        return redirect()
            ->route('admin.pengembalian.index')
            ->with('success', 'Pemeriksaan pengembalian berhasil disimpan.');
    }
}
