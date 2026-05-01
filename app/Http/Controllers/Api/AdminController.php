<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Diagnosis;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function diagnosisTrend(Request $request)
    {
        $validated = $request->validate([
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $year = $validated['year'] ?? now()->year;

        $rows = Diagnosis::query()
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', $year)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy(DB::raw('MONTH(created_at)'))
            ->get();

        $data = array_fill(0, 12, 0);
        foreach ($rows as $row) {
            $monthIndex = ((int) $row->month) - 1;
            if ($monthIndex >= 0 && $monthIndex < 12) {
                $data[$monthIndex] = (int) $row->total;
            }
        }

        return response()->json([
            'year' => (int) $year,
            'data' => $data,
        ]);
    }

    public function stats(Request $request)
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalArticles = \App\Models\Article::count();
        $totalSymptoms = \App\Models\Symptom::count();
        $totalDiagnosis = Diagnosis::count();

        $recentDiagnoses = Diagnosis::query()
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn (Diagnosis $d) => [
                'id' => $d->id,
                'user_id' => $d->user_id,
                'diagnosis' => $d->diagnosis ?? $d->diagnosis_result,
                'risk_level' => $d->risk_level ?? $this->deriveRiskLevel($d->full_results, $d->total_score),
                'created_at' => $d->created_at?->format(DATE_ATOM),
            ])
            ->values();

        return response()->json([
            'total_users' => $totalUsers,
            'total_articles' => $totalArticles,
            'total_diagnosis' => $totalDiagnosis,
            'total_symptoms' => $totalSymptoms,
            'recent_diagnoses' => $recentDiagnoses,
        ]);
    }

    public function userHistory(Request $request)
    {
        $users = User::query()
            ->where('role', 'user')
            ->orderByDesc('created_at')
            ->get(['id', 'name', 'email', 'phone']);

        return response()->json($users);
    }

    public function userDiagnoses(int $userId)
    {
        $diagnoses = Diagnosis::query()
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Diagnosis $d) => [
                'id' => $d->id,
                'diagnosis' => $d->diagnosis ?? $d->diagnosis_result,
                'risk_level' => $d->risk_level ?? $this->deriveRiskLevel($d->full_results, $d->total_score),
                'total_score' => $d->total_score,
                'full_results' => $this->normalizeFullResults($d->full_results ?? []),
                'created_at' => $d->created_at?->format(DATE_ATOM),
            ])
            ->values();

        return response()->json($diagnoses);
    }

    private function normalizeFullResults(array $fullResults): array
    {
        $expectedCategories = [
            'Gangguan Tidur & Keluhan Fisik',
            'Gangguan Emosi & Afektif',
            'Penurunan Motivasi & Aktivitas',
            'Kecemasan',
            'Kepercayaan Diri & Penyesuaian Sosial',
        ];

        $byCategory = [];
        foreach ($fullResults as $item) {
            if (!is_array($item)) {
                continue;
            }

            $category = trim((string) ($item['category'] ?? ''));
            if ($category === '') {
                continue;
            }

            $byCategory[$category] = [
                'category' => $category,
                'score' => isset($item['score']) ? (float) $item['score'] : null,
                'percentage' => isset($item['percentage']) ? (int) round((float) $item['percentage']) : null,
            ];
        }

        $normalized = [];
        foreach ($expectedCategories as $category) {
            $normalized[] = $byCategory[$category]
                ?? ['category' => $category, 'score' => 0.0, 'percentage' => 0];
        }

        return $normalized;
    }

    private function deriveRiskLevel($fullResults, $totalScore): ?string
    {
        if (is_array($fullResults)) {
            foreach (['risk_level', 'riskLevel', 'tingkat_risiko', 'tingkatRisiko'] as $key) {
                if (array_key_exists($key, $fullResults)) {
                    $value = trim((string) $fullResults[$key]);
                    if ($value !== '') {
                        return $value;
                    }
                }
            }
        }

        if (is_numeric($totalScore)) {
            $score = (int) $totalScore;
            if ($score <= 25) {
                return 'Tidak Terindikasi';
            }
            if ($score <= 50) {
                return 'Ringan';
            }
            if ($score <= 75) {
                return 'Sedang';
            }
            return 'Berat';
        }

        return null;
    }
}
