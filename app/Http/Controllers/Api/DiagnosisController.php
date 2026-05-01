<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Diagnosis;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DiagnosisController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        $perPage = $validated['per_page'] ?? 15;

        $paginator = Diagnosis::query()
            ->latest()
            ->paginate($perPage);

        $paginator->setCollection(
            $paginator->getCollection()->map(fn (Diagnosis $d) => $this->formatDiagnosis($d))
        );

        return response()->json($paginator);
    }

    public function show(Diagnosis $diagnosis)
    {
        return response()->json($this->formatDiagnosis($diagnosis));
    }

    public function store(Request $request)
    {
        // 1. Validasi: Pastikan semua data lengkap
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'diagnosis_result' => 'required|string',
            'total_score' => 'required|numeric|min:0|max:100',
            'full_results' => 'required|array|size:5',
            'full_results.*.category' => 'required|string',
            'full_results.*.score' => 'required|numeric|min:0|max:1',
            'full_results.*.percentage' => 'required|numeric|min:0|max:100',
            'risk_level' => [
                'nullable',
                'string',
                Rule::in(['Ringan', 'Sedang', 'Berat', 'Tidak Terindikasi']),
            ],
        ]);

        $validated['diagnosis'] = $validated['diagnosis_result'];
        $validated['risk_level'] = $validated['risk_level'] ?? $this->deriveRiskLevel($validated['full_results'], $validated['total_score']);
        $validated['total_score'] = (int) round((float) $validated['total_score']);
        $validated['full_results'] = $this->normalizeFullResults($validated['full_results']);

        // 2. Simpan ke Database
        $diagnosis = Diagnosis::create($validated);

        // 3. Beri balasan "OK" ke React agar dia bisa pindah halaman
        $percentage = ($validated['total_score'] / 100) * 100; // Contoh perhitungan persentase

        return response()->json([
            'message' => 'Diagnosis berhasil disimpan!',
            'data' => $this->formatDiagnosis($diagnosis),
            'percentage' => $percentage
        ], 201);
    }

    private function formatDiagnosis(Diagnosis $diagnosis): array
    {
        $fullResults = $this->normalizeFullResults($diagnosis->full_results ?? []);
        $totalScore = $diagnosis->total_score;

        return [
            'id' => $diagnosis->id,
            'user_id' => $diagnosis->user_id,
            'diagnosis' => $diagnosis->diagnosis ?? $diagnosis->diagnosis_result,
            'diagnosis_result' => $diagnosis->diagnosis_result,
            'risk_level' => $diagnosis->risk_level ?? $this->deriveRiskLevel($fullResults, $totalScore),
            'total_score' => $totalScore,
            'full_results' => $fullResults,
            'created_at' => $diagnosis->created_at?->format(DATE_ATOM),
        ];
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

    private function deriveRiskLevel(array $fullResults, $totalScore): ?string
    {
        if (is_numeric($totalScore)) {
            $score = (int) round((float) $totalScore);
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