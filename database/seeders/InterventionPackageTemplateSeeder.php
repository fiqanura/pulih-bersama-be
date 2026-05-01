<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class InterventionPackageTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $rows = [
            // Gangguan tidur & keluhan fisik
            [
                'canonical_category' => 'gangguan tidur dan keluhan fisik',
                'risk_level' => 'Sedang',
                'package_name' => 'Gangguan Tidur & Keluhan Fisik',
                'category_tag' => 'Tidur/Fisik',
                'system_message' => 'Wajar kalau tubuh terasa lelah dan tidur jadi tidak teratur. Kita mulai dari langkah kecil yang aman untuk menenangkan ritme tidur dan merawat tubuh, ya.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'canonical_category' => 'gangguan tidur dan keluhan fisik',
                'risk_level' => 'Berat',
                'package_name' => 'Gangguan Tidur & Keluhan Fisik',
                'category_tag' => 'Tidur/Fisik',
                'system_message' => 'Kondisi ini berat untuk dijalani, dan kamu tidak perlu menghadapinya sendirian. Kita susun langkah yang paling mendesak dan paling aman dulu untuk membantu tubuh beristirahat.',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // Gangguan emosi & afektif
            [
                'canonical_category' => 'gangguan emosi dan afektif',
                'risk_level' => 'Sedang',
                'package_name' => 'Gangguan Emosi & Afektif',
                'category_tag' => 'Emosi',
                'system_message' => 'Perasaan yang naik-turun itu melelahkan, dan wajar kalau kamu kewalahan. Kita coba cara yang pelan, jelas, dan realistis untuk menstabilkan emosi, ya.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'canonical_category' => 'gangguan emosi dan afektif',
                'risk_level' => 'Berat',
                'package_name' => 'Gangguan Emosi & Afektif',
                'category_tag' => 'Emosi',
                'system_message' => 'Aku dengar ini sangat berat. Kamu sudah bertahan sejauh ini—itu berarti. Kita mulai dari langkah paling aman untuk meredakan intensitas emosi, lalu lanjut sedikit demi sedikit.',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // Penurunan motivasi & aktivitas
            [
                'canonical_category' => 'penurunan motivasi dan aktivitas',
                'risk_level' => 'Sedang',
                'package_name' => 'Gangguan Motivasi & Aktivitas',
                'category_tag' => 'Motivasi',
                'system_message' => 'Kalau energi menurun, hal kecil saja bisa terasa berat. Kita fokus ke langkah sederhana yang bisa dilakukan pelan-pelan untuk mengembalikan ritme aktivitas.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'canonical_category' => 'penurunan motivasi dan aktivitas',
                'risk_level' => 'Berat',
                'package_name' => 'Gangguan Motivasi & Aktivitas',
                'category_tag' => 'Motivasi',
                'system_message' => 'Saat motivasi dan energi sangat turun, yang paling penting adalah langkah yang paling ringan tapi konsisten. Kita pilih aktivitas yang aman dulu, tanpa memaksa.',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // Kecemasan
            [
                'canonical_category' => 'kecemasan',
                'risk_level' => 'Sedang',
                'package_name' => 'Gangguan Kecemasan',
                'category_tag' => 'Cemas',
                'system_message' => 'Kamu tidak sendirian. Wajar kalau tubuh dan pikiran terasa tegang—kita coba langkah kecil yang aman dulu, ya.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'canonical_category' => 'kecemasan',
                'risk_level' => 'Berat',
                'package_name' => 'Gangguan Kecemasan',
                'category_tag' => 'Cemas',
                'system_message' => 'Kalau cemas terasa sangat intens, itu bisa sangat melelahkan. Kita mulai dari cara yang paling cepat membantu tubuh merasa lebih aman, lalu lanjut ke strategi yang lebih stabil.',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // Kepercayaan diri & penyesuaian sosial
            [
                'canonical_category' => 'kepercayaan diri dan penyesuaian sosial',
                'risk_level' => 'Sedang',
                'package_name' => 'Gangguan Kepercayaan Diri & Penyesuaian Sosial',
                'category_tag' => 'Sosial',
                'system_message' => 'Beradaptasi dengan orang lain kadang terasa rumit. Kita mulai dari penguatan diri yang lembut, lalu pelan-pelan membangun relasi yang lebih aman dan nyaman.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'canonical_category' => 'kepercayaan diri dan penyesuaian sosial',
                'risk_level' => 'Berat',
                'package_name' => 'Gangguan Kepercayaan Diri & Penyesuaian Sosial',
                'category_tag' => 'Sosial',
                'system_message' => 'Kalau interaksi sosial terasa sangat berat, itu valid. Kita fokus dulu pada rasa aman dan batas yang sehat, lalu bangun kepercayaan diri selangkah demi selangkah.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('intervention_package_templates')->upsert(
            $rows,
            ['canonical_category', 'risk_level'],
            ['package_name', 'category_tag', 'system_message', 'updated_at']
        );
    }
}
