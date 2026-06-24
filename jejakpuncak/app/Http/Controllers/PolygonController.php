<?php

namespace App\Http\Controllers;

use App\Models\Polygon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PolygonController extends Controller
{
    /**
     * Menyimpan data area (polygon) baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'geo_json' => 'required|json',
        ]);

        try {
            $polygon = Polygon::create([
                'name' => $request->name,
                'description' => $request->description,
                'geom' => DB::raw("ST_SetSRID(ST_GeomFromGeoJSON('" . $request->geo_json . "'), 4326)")
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Data area berhasil disimpan ke database!',
                'id' => $polygon->id 
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan area: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mengembalikan daftar polygon sebagai JSON (termasuk GeoJSON)
     */
    public function index()
    {
        $polys = \Illuminate\Support\Facades\DB::table('polygons')
            ->select(['id', 'name', 'description', \Illuminate\Support\Facades\DB::raw('ST_AsGeoJSON(geom) as geo_json')])
            ->get()
            ->map(function($p){
                $obj = (array) $p;
                $obj['geo_json'] = $obj['geo_json'] ? json_decode($obj['geo_json']) : null;
                return $obj;
            });

        return response()->json($polys);
    }

    /**
     * Memperbarui data area di database
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'geo_json' => 'required|json',
        ]);

        try {
            $polygon = Polygon::findOrFail($id);
            $polygon->update([
                'name' => $request->name,
                'description' => $request->description,
                'geom' => DB::raw("ST_SetSRID(ST_GeomFromGeoJSON('" . $request->geo_json . "'), 4326)")
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Data area berhasil diperbarui!'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memperbarui area: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Menghapus data area dari database
     */
    public function destroy($id)
    {
        try {
            $polygon = Polygon::findOrFail($id);
            $polygon->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Data area berhasil dihapus dari database!'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus area: ' . $e->getMessage()
            ], 500);
        }
    }
}