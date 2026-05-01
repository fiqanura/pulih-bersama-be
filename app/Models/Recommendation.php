<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // ALAMAT HARUS LENGKAP INI
use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
    use HasFactory; // Sekarang baris ini tidak akan error lagi

    protected $fillable = [
        'title',
        'summary',
        'thumbnail_url',
        'type',
        'category',
        'risk_level',
        'link',
    ];
}