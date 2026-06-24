<?php

use Illuminate\Support\Facades\Route;
// Panggil Controller yang sudah kita buat kemarin
use App\Http\Controllers\PointController;
use App\Http\Controllers\PolylineController;
use App\Http\Controllers\PolygonController;

Route::get('/', function () {
    return view('map');
});

// Jalur untuk menyimpan data spasial dari peta ke database
Route::post('/api/points', [PointController::class, 'store']);
Route::post('/api/polylines', [PolylineController::class, 'store']);
Route::post('/api/polygons', [PolygonController::class, 'store']);

// Route GET untuk mengembalikan list fitur (digunakan dashboard)
Route::get('/api/points', [PointController::class, 'index']);
Route::get('/api/polylines', [PolylineController::class, 'index']);
Route::get('/api/polygons', [PolygonController::class, 'index']);

// Route Tambahan khusus untuk Update (Edit) data spasial
Route::put('/api/points/{id}', [PointController::class, 'update']);
Route::put('/api/polylines/{id}', [PolylineController::class, 'update']);
Route::put('/api/polygons/{id}', [PolygonController::class, 'update']);

// Route Tambahan khusus untuk Delete (Hapus) data spasial
Route::delete('/api/points/{id}', [PointController::class, 'destroy']);
Route::delete('/api/polylines/{id}', [PolylineController::class, 'destroy']);
Route::delete('/api/polygons/{id}', [PolygonController::class, 'destroy']);