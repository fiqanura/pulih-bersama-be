<?php

namespace App\Services;

use App\Models\InterventionPackageTemplate;
use App\Models\Recommendation;
use App\Support\CanonicalCategory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

final class InterventionPackageService
{
    /**
     * @param array<int,array{category:string,percentage:numeric}> $results
     * @return array{packages: array<int, array<string,mixed>>}
     */
    public function buildFromCfResults(array $results): array
    {
        /** @var Collection<int, array{canonical_category:string,risk_level:'Sedang'|'Berat'}> $pairs */
        $pairs = collect($results)
            ->map(function (array $row) {
                $risk = $this->riskLevelFromPercentage((float) $row['percentage']);
                if (!in_array($risk, ['Sedang', 'Berat'], true)) {
                    return null;
                }

                $canonical = CanonicalCategory::key((string) $row['category']);

                return [
                    'canonical_category' => $canonical,
                    'risk_level' => $risk,
                ];
            })
            ->filter()
            ->unique(fn (array $x) => $x['canonical_category'] . '|' . $x['risk_level'])
            ->values();

        if ($pairs->isEmpty()) {
            return ['packages' => []];
        }

        $templates = collect();

        if (Schema::hasTable('intervention_package_templates')) {
            $templates = InterventionPackageTemplate::query()
                ->whereIn('canonical_category', $pairs->pluck('canonical_category')->all())
                ->whereIn('risk_level', $pairs->pluck('risk_level')->unique()->all())
                ->get()
                ->keyBy(fn (InterventionPackageTemplate $t) => $t->canonical_category . '|' . $t->risk_level);
        }

        // Fetch once then filter in-memory (safe while dataset small).
        $recommendations = Recommendation::query()
            ->whereIn('risk_level', $pairs->pluck('risk_level')->unique()->all())
            ->whereIn('type', ['Article', 'Video'])
            ->get();

        $packages = $pairs
            ->map(function (array $pair) use ($templates, $recommendations): array {
                $templateKey = $pair['canonical_category'] . '|' . $pair['risk_level'];
                /** @var InterventionPackageTemplate|null $template */
                $template = $templates->get($templateKey);

                $items = $recommendations
                    ->filter(function (Recommendation $rec) use ($pair): bool {
                        $recCanonical = CanonicalCategory::key((string) $rec->category);
                        $recRisk = $this->normalizeRiskLevel((string) $rec->risk_level);

                        return $recCanonical === $pair['canonical_category']
                            && $recRisk === $pair['risk_level'];
                    })
                    ->unique('id')
                    ->values();

                $articles = $items
                    ->filter(fn (Recommendation $r) => $this->normalizeType((string) $r->type) === 'Article')
                    ->values();

                $videos = $items
                    ->filter(fn (Recommendation $r) => $this->normalizeType((string) $r->type) === 'Video')
                    ->values();

                $packageName = (string) ($template?->package_name ?? $this->fallbackPackageName($pair['canonical_category']));
                $categoryTag = (string) ($template?->category_tag ?? $this->fallbackCategoryTag($pair['canonical_category']));
                $systemMessage = (string) ($template?->system_message ?? $this->fallbackSystemMessage($pair['canonical_category'], $pair['risk_level']));

                return [
                    'id' => $pair['canonical_category'] . '|' . strtolower($pair['risk_level']),
                    'title' => 'Paket P3K: ' . $packageName . ' (' . $pair['risk_level'] . ')',
                    'categoryTag' => $categoryTag,
                    'riskLevel' => $pair['risk_level'],
                    'systemMessage' => $systemMessage,
                    'articles' => $articles->map(fn (Recommendation $r) => $this->serializeRecommendation($r))->all(),
                    'videos' => $videos->map(fn (Recommendation $r) => $this->serializeRecommendation($r))->all(),
                ];
            })
            ->sortByDesc(fn (array $p): int => $p['riskLevel'] === 'Berat' ? 1 : 0)
            ->values()
            ->all();

        return ['packages' => $packages];
    }

    private function riskLevelFromPercentage(float $percentage): string
    {
        if ($percentage <= 33) {
            return 'Tidak Terindikasi';
        }
        if ($percentage <= 60) {
            return 'Ringan';
        }
        if ($percentage <= 82) {
            return 'Sedang';
        }

        return 'Berat';
    }

    private function normalizeRiskLevel(string $riskLevel): string
    {
        $s = strtolower(trim($riskLevel));

        return match ($s) {
            'sedang' => 'Sedang',
            'berat' => 'Berat',
            default => $riskLevel,
        };
    }

    private function normalizeType(string $type): string
    {
        $s = strtolower(trim($type));

        return match ($s) {
            'article' => 'Article',
            'video' => 'Video',
            default => $type,
        };
    }

    /** @return array{id:string,title:string,type:string,category:string,risk_level:string,summary:string,thumbnail_url:string,link:string} */
    private function serializeRecommendation(Recommendation $rec): array
    {
        return [
            'id' => (string) $rec->id,
            'title' => (string) $rec->title,
            'type' => (string) $this->normalizeType((string) $rec->type),
            'category' => (string) $rec->category,
            'risk_level' => (string) $this->normalizeRiskLevel((string) $rec->risk_level),
            'summary' => (string) ($rec->summary ?? ''),
            'thumbnail_url' => (string) ($rec->thumbnail_url ?? ''),
            'link' => (string) ($rec->link ?? ''),
        ];
    }

    private function fallbackPackageName(string $canonicalCategory): string
    {
        return match ($canonicalCategory) {
            'gangguan tidur dan keluhan fisik' => 'Pemulihan Gangguan Tidur dan Keluhan Fisik',
            'gangguan emosi dan afektif' => 'Pemulihan Gangguan Emosi & Afektif',
            'penurunan motivasi dan aktivitas' => 'Pemulihan Gangguan Motivasi & Aktivitas',
            'kecemasan' => 'Pemulihan Gangguan Kecemasan',
            'kepercayaan diri dan penyesuaian sosial' => 'Pemulihan Gangguan Kepercayaan Diri & Penyesuaian Sosial',
            default => 'Intervensi',
        };
    }

    private function fallbackCategoryTag(string $canonicalCategory): string
    {
        return match ($canonicalCategory) {
            'gangguan tidur dan keluhan fisik' => 'Tidur/Fisik',
            'gangguan emosi dan afektif' => 'Emosi',
            'penurunan motivasi dan aktivitas' => 'Motivasi',
            'kecemasan' => 'Cemas',
            'kepercayaan diri dan penyesuaian sosial' => 'Sosial',
            default => 'P3K',
        };
    }

    private function fallbackSystemMessage(string $canonicalCategory, string $riskLevel): string
    {
        $risk = $this->normalizeRiskLevel($riskLevel);

        // Fallback spesifik per kategori + level (selaras dengan seeder),
        // sehingga tetap UX-friendly walau tabel template belum ada/ter-seed.
        return match ($canonicalCategory . '|' . $risk) {
            'gangguan tidur dan keluhan fisik|Sedang'
                => 'Wajar kalau tubuh terasa lelah dan tidur jadi tidak teratur. Kita mulai dari langkah kecil yang aman untuk menenangkan ritme tidur dan merawat tubuh, ya.',
            'gangguan tidur dan keluhan fisik|Berat'
                => 'Kondisi ini berat untuk dijalani, dan kamu tidak perlu menghadapinya sendirian. Kita susun langkah yang paling mendesak dan paling aman dulu untuk membantu tubuh beristirahat.',

            'gangguan emosi dan afektif|Sedang'
                => 'Perasaan yang naik-turun itu melelahkan, dan wajar kalau kamu kewalahan. Kita coba cara yang pelan, jelas, dan realistis untuk menstabilkan emosi, ya.',
            'gangguan emosi dan afektif|Berat'
                => 'Aku dengar ini sangat berat. Kamu sudah bertahan sejauh ini—itu berarti. Kita mulai dari langkah paling aman untuk meredakan intensitas emosi, lalu lanjut sedikit demi sedikit.',

            'penurunan motivasi dan aktivitas|Sedang'
                => 'Kalau energi menurun, hal kecil saja bisa terasa berat. Kita fokus ke langkah sederhana yang bisa dilakukan pelan-pelan untuk mengembalikan ritme aktivitas.',
            'penurunan motivasi dan aktivitas|Berat'
                => 'Saat motivasi dan energi sangat turun, yang paling penting adalah langkah yang paling ringan tapi konsisten. Kita pilih aktivitas yang aman dulu, tanpa memaksa.',

            'kecemasan|Sedang'
                => 'Kamu tidak sendirian. Wajar kalau tubuh dan pikiran terasa tegang—kita coba langkah kecil yang aman dulu, ya.',
            'kecemasan|Berat'
                => 'Kalau cemas terasa sangat intens, itu bisa sangat melelahkan. Kita mulai dari cara yang paling cepat membantu tubuh merasa lebih aman, lalu lanjut ke strategi yang lebih stabil.',

            'kepercayaan diri dan penyesuaian sosial|Sedang'
                => 'Beradaptasi dengan orang lain kadang terasa rumit. Kita mulai dari penguatan diri yang lembut, lalu pelan-pelan membangun relasi yang lebih aman dan nyaman.',
            'kepercayaan diri dan penyesuaian sosial|Berat'
                => 'Kalau interaksi sosial terasa sangat berat, itu valid. Kita fokus dulu pada rasa aman dan batas yang sehat, lalu bangun kepercayaan diri selangkah demi selangkah.',

            default => 'Terima kasih sudah berbagi. Pelan-pelan ya—kita mulai dari langkah yang aman dan realistis.',
        };
    }
}
