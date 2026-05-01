<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recommendation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RecommendationController extends Controller
{
    // 1. AMBIL SEMUA DATA (Untuk ditampilkan di tabel saat Refresh)
    public function index()
    {
    return response()->json(\App\Models\Recommendation::all(), 200);
    }

    // 1b. AMBIL DETAIL DATA
    public function show($id)
    {
        $recommendation = Recommendation::find($id);
        if (!$recommendation) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json($recommendation, 200);
    }

    // 2. SIMPAN DATA BARU (Dropdown Kategori & Risk Level)
    public function store(Request $request)
    {
        $this->normalizePayload($request);

        $validated = $request->validate([
            'title' => 'required|string|max:90',
            'summary' => 'required|string',
            'thumbnail_url' => 'nullable|string|max:2048',
            'thumbnail' => 'nullable|image|max:5120',
            'type' => 'required|string|in:Article,Video',
            'category' => 'required|string',
            'risk_level' => 'required|string|in:Sedang,Berat',
            'link' => 'nullable|string|max:2048',
        ]);

        unset($validated['thumbnail']);

        $validated['thumbnail_url'] = $this->emptyToNull($validated['thumbnail_url'] ?? null);
        $validated['link'] = $this->emptyToNull($validated['link'] ?? null);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail_url'] = $this->storeThumbnailAndGetUrl($request->file('thumbnail'));
        }

        $recommendation = Recommendation::create($validated);
        return response()->json($recommendation, 201);
    }

    // 3. UPDATE DATA (Edit)
    public function update(Request $request, $id)
    {
        $this->normalizePayload($request);

        $recommendation = Recommendation::find($id);
        if (!$recommendation) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:90',
            'summary' => 'sometimes|required|string',
            'thumbnail_url' => 'nullable|string|max:2048',
            'thumbnail' => 'nullable|image|max:5120',
            'type' => 'sometimes|required|string|in:Article,Video',
            'category' => 'sometimes|required|string',
            'risk_level' => 'sometimes|required|string|in:Sedang,Berat',
            'link' => 'nullable|string|max:2048',
        ]);

        unset($validated['thumbnail']);

        if (array_key_exists('thumbnail_url', $validated)) {
            $validated['thumbnail_url'] = $this->emptyToNull($validated['thumbnail_url']);

            // If the client sends an empty thumbnail_url in multipart (common),
            // treat it as "no change" unless a new file is uploaded.
            if ($validated['thumbnail_url'] === null && !$request->hasFile('thumbnail')) {
                unset($validated['thumbnail_url']);
            }
        }

        if (array_key_exists('link', $validated)) {
            $validated['link'] = $this->emptyToNull($validated['link']);
        }

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail_url'] = $this->storeThumbnailAndGetUrl($request->file('thumbnail'));
        }

        $recommendation->update($validated);
        return response()->json($recommendation, 200);
    }

    // 4. HAPUS DATA
    public function destroy($id)
    {
        $recommendation = Recommendation::find($id);
        if (!$recommendation) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $recommendation->delete();
        return response()->json(['message' => 'Berhasil dihapus'], 200);
    }

    private function emptyToNull($value)
    {
        if (!is_string($value)) {
            return $value;
        }

        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }

    private function storeThumbnailAndGetUrl($file): string
    {
        $path = $file->store('recommendations', 'public');

        // Return a public URL path (e.g. /storage/recommendations/xxx.jpg)
        return Storage::disk('public')->url($path);
    }

    private function normalizePayload(Request $request): void
    {
        $aliases = [
            'ringkasan' => 'summary',
            'judul' => 'title',
            'kategori' => 'category',
            'tipe' => 'type',
            'level_risiko' => 'risk_level',
            'thumbnailUrl' => 'thumbnail_url',
            'riskLevel' => 'risk_level',
        ];

        $merged = [];
        foreach ($aliases as $from => $to) {
            if ($request->has($from) && !$request->has($to)) {
                $merged[$to] = $request->input($from);
            }
        }

        if (!empty($merged)) {
            $request->merge($merged);
        }
    }
}