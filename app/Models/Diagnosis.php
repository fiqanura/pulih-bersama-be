<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diagnosis extends Model
{
    use HasFactory;

    protected $table = 'diagnoses';

    // WAJIB: Daftarkan kolom agar tidak kena error "Mass Assignment"
    protected $fillable = [
    'user_id',
    'diagnosis',
    'risk_level',
    'diagnosis_result',
    'total_score',
    'full_results'
    ];

    protected $casts = [
    'full_results' => 'array',
    ];
}