<?php

namespace App\Http\Controllers;

use App\Models\Polyline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PolylineController extends Controller
{
    /**
     * Menyimpan data jalur (polyline) baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'geo_json' => 'required|json',
        ]);

        try {
            $polyline = Polyline::create([
                'name' => $request->name,
                'description' => $request->description,
                'geom' => DB::raw("ST_SetSRID(ST_GeomFromGeoJSON('" . $request->geo_json . "'), 4326)")
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Data jalur berhasil disimpan ke database!',
                'id' => $polyline->id 
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan jalur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mengembalikan daftar polyline sebagai JSON (termasuk GeoJSON)
     */
    public function index()
    {
        $lines = \Illuminate\Support\Facades\DB::table('polylines')
            ->select(['id', 'name', 'description', \Illuminate\Support\Facades\DB::raw('ST_AsGeoJSON(geom) as geo_json')])
            ->get()
            ->map(function($p){
                $obj = (array) $p;
                $obj['geo_json'] = $obj['geo_json'] ? json_decode($obj['geo_json']) : null;
                return $obj;
            });

        return response()->json($lines);
    }

    /**
     * Memperbarui data jalur di database
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'geo_json' => 'required|json',
        ]);

        try {
            $polyline = Polyline::findOrFail($id);
            $polyline->update([
                'name' => $request->name,
                'description' => $request->description,
                'geom' => DB::raw("ST_SetSRID(ST_GeomFromGeoJSON('" . $request->geo_json . "'), 4326)")
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Data jalur berhasil diperbarui!'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memperbarui jalur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Menghapus data jalur dari database
     */
    public function destroy($id)
    {
        try {
            $polyline = Polyline::findOrFail($id);
            $polyline->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Data jalur berhasil dihapus dari database!'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus jalur: ' . $e->getMessage()
            ], 500);
        }
    }
}