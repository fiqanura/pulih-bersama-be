<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = ['title', 'category', 'content', 'url', 'image_url', 'date'];

    public function getImageUrlAttribute($value)
    {
        if (empty($value)) {
            return null;
        }

        $value = (string) $value;
        if (preg_match('#^https?://#i', $value)) {
            return $value;
        }

        if (str_starts_with($value, '/storage/')) {
            return url($value);
        }

        if (str_starts_with($value, 'storage/')) {
            return url('/' . $value);
        }

        return $value;
    }
}
