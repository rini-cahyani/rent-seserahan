<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Services\BookingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $produkAktif = Produk::query()
            ->where('status_produk', 'aktif')
            ->orderBy('id_produk')
            ->get();

        $produkHiddenBox = $produkAktif
            ->where('jenis', BookingService::JENIS_HIDDEN_BOX)
            ->values();

        $produkCrystalBox = $produkAktif
            ->where('jenis', BookingService::JENIS_CRYSTAL_BOX)
            ->values();

        $pengaturan = BookingService::ambilBanyakPengaturan([
            'nomor_wa_admin',
            'alamat_pengambilan',
            'jam_operasional',
            'persen_dp',
        ]);

        $linkWaAdmin = BookingService::buatLinkWhatsApp(
            (string) ($pengaturan['nomor_wa_admin'] ?? ''),
            'Halo TwinsArt, saya ingin bertanya tentang sewa seserahan.'
        );

        $data = [
            'produkAktif' => $produkAktif,
            'produkHiddenBox' => $produkHiddenBox,
            'produkCrystalBox' => $produkCrystalBox,
            'pengaturan' => $pengaturan,
            'linkWaAdmin' => $linkWaAdmin,
        ];

        if ($request->wantsJson()) {
            return response()->json($data);
        }

        return view('pelanggan.beranda', $data);
    }
}
