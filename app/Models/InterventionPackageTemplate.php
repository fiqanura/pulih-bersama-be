<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class InterventionPackageTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'canonical_category',
        'risk_level',
        'package_name',
        'category_tag',
        'system_message',
    ];
}
