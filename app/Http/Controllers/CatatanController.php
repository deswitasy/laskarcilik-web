<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CatatanPerkembangan;
use App\Models\DetailCatatan;
use App\Models\Siswa;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CatatanController extends Controller
{
    // Tampilkan daftar catatan
    public function index(Request $request)
    {
        $query = CatatanPerkembangan::with(['siswa.kelas', 'user']);

        // Filter pencarian nama
        if ($request->has('search') && $request->search != '') {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('nama_siswa', 'like', '%' . $request->search . '%');
            });
        }

        // Filter tanggal
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('tanggal_catat', [
                $request->start_date, 
                $request->end_date
            ]);
        }

        $catatan = $query->orderBy('tanggal_catat', 'desc')->get();

        // Kalau AJAX request (untuk filter/search)
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $catatan
            ]);
        }

        return view('catatan.index', compact('catatan'));
    }

    // Tampilkan form tambah catatan
    public function create()
    {
        $siswa = Siswa::where('status_siswa', 'aktif')
                      ->with('kelas')
                      ->orderBy('nama_siswa')
                      ->get();
        
        $kategori = Kategori::all();

        return view('catatan.create', compact('siswa', 'kategori'));
    }

    // Simpan catatan baru
    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'id_siswa' => 'required|exists:siswa,id_siswa',
            'semester' => 'required|integer|min:1|max:2',
            'tahun_ajaran' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            // Simpan catatan perkembangan
            $catatan = CatatanPerkembangan::create([
                'id_user' => Auth::id(),
                'id_siswa' => $request->id_siswa,
                'tanggal_catat' => Carbon::now(),
                'semester' => $request->semester,
                'tahun_ajaran' => $request->tahun_ajaran
            ]);

            // Simpan detail catatan per kategori
            $kategori = Kategori::all();
            
            foreach ($kategori as $kat) {
                $fieldName = $this->getFieldName($kat->nama_kategori);
                
                if ($request->has('deskripsi_' . $fieldName)) {
                    DetailCatatan::create([
                        'id_catatan' => $catatan->id_catatan,
                        'id_kategori' => $kat->id_kategori,
                        'deskripsi' => $request->input('deskripsi_' . $fieldName)
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil disimpan!',
                'redirect' => route('catatan.index')
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    // Tampilkan detail catatan
    public function show($id)
    {
        $catatan = CatatanPerkembangan::with([
            'siswa.kelas', 
            'user',
            'detailCatatan.kategori'
        ])->findOrFail($id);

        return view('catatan.detail', compact('catatan'));
    }

    // Tampilkan form edit
    public function edit($id)
    {
        $catatan = CatatanPerkembangan::with('detailCatatan.kategori')
                                      ->findOrFail($id);
        
        $siswa = Siswa::where('status_siswa', 'aktif')
                      ->with('kelas')
                      ->orderBy('nama_siswa')
                      ->get();
        
        $kategori = Kategori::all();

        return view('catatan.edit', compact('catatan', 'siswa', 'kategori'));
    }

    // Update catatan
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_siswa' => 'required|exists:siswa,id_siswa',
            'semester' => 'required|integer|min:1|max:2',
            'tahun_ajaran' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            $catatan = CatatanPerkembangan::findOrFail($id);
            
            // Update catatan perkembangan
            $catatan->update([
                'id_siswa' => $request->id_siswa,
                'semester' => $request->semester,
                'tahun_ajaran' => $request->tahun_ajaran
            ]);

            // Hapus detail lama
            DetailCatatan::where('id_catatan', $id)->delete();

            // Simpan detail baru
            $kategori = Kategori::all();
            
            foreach ($kategori as $kat) {
                $fieldName = $this->getFieldName($kat->nama_kategori);
                
                if ($request->has('deskripsi_' . $fieldName)) {
                    DetailCatatan::create([
                        'id_catatan' => $catatan->id_catatan,
                        'id_kategori' => $kat->id_kategori,
                        'deskripsi' => $request->input('deskripsi_' . $fieldName)
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diupdate!',
                'redirect' => route('catatan.index')
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    // Hapus catatan
    public function destroy($id)
    {
        try {
            $catatan = CatatanPerkembangan::findOrFail($id);
            $catatan->delete(); // Detail akan terhapus otomatis karena onDelete cascade

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dihapus!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    // Helper function untuk nama field
    private function getFieldName($kategoriName)
    {
        $mapping = [
            'Nilai Agama dan Budi Pekerti' => 'agama',
            'Nilai Jati Diri' => 'jatidiri',
            'Nilai STEM' => 'stem',
            'Nilai Pancasila' => 'pancasila'
        ];

        return $mapping[$kategoriName] ?? strtolower(str_replace(' ', '_', $kategoriName));
    }
}
