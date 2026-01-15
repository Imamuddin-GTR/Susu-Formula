<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Susu extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_id',
        'merek',
        'umur',
        // KOLOM BARU
        'protein', 'kalsium', 'dha', 'zat_besi', 
        'serat', 'harga', 'gula'
    ];
}