<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Point extends Model
{
    // Kolom yang boleh diisi langsung
    protected $fillable = ['name', 'description', 'geom', 'image'];
}