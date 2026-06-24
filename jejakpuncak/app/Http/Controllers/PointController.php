<?php

namespace App\Http\Controllers;

use App\Models\Point;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PointController extends Controller
{
    /**
     * Menyimpan data point baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'geo_json' => 'required|json',
        ]);

        try {
            $point = Point::create([
                'name' => $request->name,
                'description' => $request->description,
                'geom' => DB::raw("ST_SetSRID(ST_GeomFromGeoJSON('" . $request->geo_json . "'), 4326)"),
                'image' => null 
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Data lokasi berhasil disimpan ke database!',
                'id' => $point->id // Mengembalikan ID untuk keperluan edit/hapus di peta
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mengembalikan daftar point sebagai JSON (termasuk GeoJSON)
     */
    public function index()
    {
        $points = \Illuminate\Support\Facades\DB::table('points')
            ->select(['id', 'name', 'description', 'image', \Illuminate\Support\Facades\DB::raw('ST_AsGeoJSON(geom) as geo_json')])
            ->get()
            ->map(function($p){
                $obj = (array) $p;
                // Parse string GeoJSON menjadi object agar frontend lebih mudah
                $obj['geo_json'] = $obj['geo_json'] ? json_decode($obj['geo_json']) : null;
                return $obj;
            });

        return response()->json($points);
    }

    /**
     * Memperbarui data point di database
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'geo_json' => 'required|json',
        ]);

        try {
            $point = Point::findOrFail($id);
            $point->update([
                'name' => $request->name,
                'description' => $request->description,
                'geom' => DB::raw("ST_SetSRID(ST_GeomFromGeoJSON('" . $request->geo_json . "'), 4326)")
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Data lokasi berhasil diperbarui!'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memperbarui data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Menghapus data point dari database
     */
    public function destroy($id)
    {
        try {
            $point = Point::findOrFail($id);
            $point->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Data lokasi berhasil dihapus dari database!'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }
}