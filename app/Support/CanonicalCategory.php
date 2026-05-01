<?php

namespace App\Support;

final class CanonicalCategory
{
    public static function key(string $raw): string
    {
        $s = function_exists('mb_strtolower') ? mb_strtolower($raw) : strtolower($raw);
        $s = str_replace('&', 'dan', $s);
        $s = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $s) ?? $s;
        $s = preg_replace('/\s+/u', ' ', trim($s)) ?? trim($s);

        if (str_contains($s, 'tidur') || str_contains($s, 'keluhan fisik')) {
            return 'gangguan tidur dan keluhan fisik';
        }
        if (str_contains($s, 'emosi') || str_contains($s, 'afektif')) {
            return 'gangguan emosi dan afektif';
        }
        if (str_contains($s, 'motivasi') || str_contains($s, 'aktivitas')) {
            return 'penurunan motivasi dan aktivitas';
        }
        if ($s === 'cemas' || str_contains($s, 'kecemasan') || str_contains($s, 'rasa takut')) {
            return 'kecemasan';
        }
        if (
            str_contains($s, 'kepercayaan diri')
            || str_contains($s, 'penyesuaian sosial')
            || str_contains($s, 'relasi sosial')
        ) {
            return 'kepercayaan diri dan penyesuaian sosial';
        }

        return $s;
    }
}
