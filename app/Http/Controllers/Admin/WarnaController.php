<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class WarnaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $jenis = $request->query('jenis', 'semua');
        $status = $request->query('status', 'semua');
        $editId = $request->query('edit');

        $totalSemua = DB::table('opsi_warna')->count();
        $totalBunga = DB::table('opsi_warna')->where('jenis_warna', 'bunga')->count();
        $totalKain = DB::table('opsi_warna')->where('jenis_warna', 'kain')->count();

        $query = DB::table('opsi_warna');

        if ($search !== '') {
            $query->where('nama_warna', 'like', "%{$search}%");
        }

        if (in_array($jenis, ['bunga', 'kain'], true)) {
            $query->where('jenis_warna', $jenis);
        } else {
            $jenis = 'semua';
        }

        if (in_array($status, ['aktif', 'nonaktif'], true)) {
            $query->where('status', $status);
        } else {
            $status = 'semua';
        }

        $daftarWarna = $query
            ->orderBy('jenis_warna', 'asc')
            ->orderBy('nama_warna', 'asc')
            ->get();

        $editWarna = null;
        if ($editId) {
            $editWarna = DB::table('opsi_warna')->where('id_warna', $editId)->first();
        }

        return view('admin.warna.index', compact(
            'daftarWarna',
            'totalSemua',
            'totalBunga',
            'totalKain',
            'search',
            'jenis',
            'status',
            'editWarna'
        ));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'jenis_warna' => 'required|in:bunga,kain',
            'nama_warna' => [
                'required',
                'string',
                'max:50',
                Rule::unique('opsi_warna', 'nama_warna')->where(function ($query) use ($request) {
                    return $query->where('jenis_warna', $request->jenis_warna);
                }),
            ],
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'jenis_warna.required' => 'Kategori warna wajib dipilih.',
            'nama_warna.required' => 'Nama warna wajib diisi.',
            'nama_warna.max' => 'Nama warna maksimal 50 karakter.',
            'nama_warna.unique' => 'Nama warna tersebut sudah ada pada kategori yang sama.',
            'status.required' => 'Status warna wajib dipilih.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.warna.index')
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        DB::table('opsi_warna')->insert([
            'jenis_warna' => $validated['jenis_warna'],
            'nama_warna' => trim($validated['nama_warna']),
            'status' => $validated['status'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.warna.index')
            ->with('success', 'Opsi warna "' . trim($validated['nama_warna']) . '" berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $warna = DB::table('opsi_warna')->where('id_warna', $id)->first();
        if (!$warna) {
            abort(404);
        }

        $validator = Validator::make($request->all(), [
            'jenis_warna' => 'required|in:bunga,kain',
            'nama_warna' => [
                'required',
                'string',
                'max:50',
                Rule::unique('opsi_warna', 'nama_warna')
                    ->where(function ($query) use ($request) {
                        return $query->where('jenis_warna', $request->jenis_warna);
                    })
                    ->ignore($id, 'id_warna'),
            ],
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'jenis_warna.required' => 'Kategori warna wajib dipilih.',
            'nama_warna.required' => 'Nama warna wajib diisi.',
            'nama_warna.max' => 'Nama warna maksimal 50 karakter.',
            'nama_warna.unique' => 'Nama warna tersebut sudah digunakan pada kategori yang sama.',
            'status.required' => 'Status warna wajib dipilih.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.warna.index', ['edit' => $id])
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        DB::table('opsi_warna')->where('id_warna', $id)->update([
            'jenis_warna' => $validated['jenis_warna'],
            'nama_warna' => trim($validated['nama_warna']),
            'status' => $validated['status'],
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.warna.index')
            ->with('success', 'Perubahan warna "' . trim($validated['nama_warna']) . '" berhasil disimpan.');
    }
}