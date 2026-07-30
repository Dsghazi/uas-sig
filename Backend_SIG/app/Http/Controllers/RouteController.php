<?php

namespace App\Http\Controllers;

use App\Models\Route;
use App\Models\Node;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Event\ResponseEvent;

class RouteController extends Controller
{
    public function index()
    {
        // 1. Ambil semua rute dari database
        // Tambahkan with('nodes') agar Laravel membawa serta data koordinatnya
        $routes = \App\Models\Route::with('nodes')->get();

        // 2. HITUNG JUMLAH KATEGORI (Ini bagian yang tadi terlewat!)
        $utamaCount = $routes->where('category', 'utama')->count();
        $alternatifCount = $routes->where('category', 'alternatif')->count();

        // 3. Kelompokkan rute berdasarkan nama dasarnya
        $groupedRoutes = $routes->groupBy(function($item) {
            return trim(preg_replace('/\s*\((Utama|Alternatif.*)\)$/i', '', $item->name));
        });

        // 4. Kirim SEMUA variabel tersebut ke halaman index
        return view('maps.index', compact('routes', 'groupedRoutes', 'utamaCount', 'alternatifCount'));
    }

    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:utama,alternatif',
            'coordinates' => 'required|array|min:2', // Syarat: minimal rute ada 2 titik
            'coordinates.*.lat' => 'required|numeric',
            'coordinates.*.lng' => 'required|numeric',
        ]);

        DB::beginTransaction();
        try {
            // 2. Menyimpan nama dan kategori rute
            $route = Route::create([
                'name' => $request->name,
                'category' => $request->category,
            ]);

            // 3. Proses penyimpanan koordinat
            $sequence = 1;
            $titikRedundan = 0;

            foreach ($request->coordinates as $coord) {
                $nodes = Node::firstOrCreate([
                    'latitude' => round($coord['lat'], 4),
                    'longitude' => round($coord['lng'], 4)
                ]);

                if (!$nodes->wasRecentlyCreated) {
                    $titikRedundan++;
                }

                // Menghubungkan rute dengan titik koordinat beserta urutannya
                $route->nodes()->attach($nodes->id, ['sequence_order' => $sequence]);
                $sequence++;
            }

            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'Rute berhasil disimpan!',
                'redundant_count' => $titikRedundan
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan rute: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        // 1. Cari data rute lama berdasarkan ID
        $route = \App\Models\Route::findOrFail($id); // Sesuaikan nama Model jika berbeda (misal: MapRoute)

        // 2. Update Informasi Dasar (Nama & Kategori)
        if ($request->has('name') && $request->has('category')) {
            $route->update([
                'name' => $request->name,
                'category' => $request->category
            ]);
        }

        // 3. BAGIAN KRITIS: Update Garis Peta (Jika user menggeser/menambah titik)
        if ($request->has('coordinates') && is_array($request->coordinates)) {
            
            // A. Hapus ("Putuskan") semua sambungan titik lama dari rute ini
            // Ini tidak menghapus titik aslinya, hanya memutuskan kabel relasinya
            $route->nodes()->detach(); 

            // B. Masukkan dan pasang titik-titik yang baru
            foreach ($request->coordinates as $index => $coord) {
                // Cari atau buat titik baru di database (Toleransi 4 desimal = ~11 meter)
                $node = \App\Models\Node::firstOrCreate([
                    'latitude' => round($coord['lat'], 4),
                    'longitude' => round($coord['lng'], 4)
                ]);

                // Sambungkan kabel relasi ke titik ini beserta urutan jalurnya
                $route->nodes()->attach($node->id, ['sequence_order' => $index + 1]);
            }
        }

        // 4. Kirim laporan sukses ke layar depan
        return response()->json([
            'status' => 'success', 
            'message' => 'Perubahan rute dan garis peta berhasil disimpan permanen!'
        ]);
    }
    public function destroy($id)
    {
        $route = Route::findOrFail($id);
        $route->delete();

        return redirect()->back();
    }
}
