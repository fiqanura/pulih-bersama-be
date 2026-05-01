<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        return ArticleResource::collection(Article::latest()->get());
    }

    public function show(Article $article)
    {
        return new ArticleResource($article);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'content' => 'required|string',
            'url' => 'nullable|url',
            'link' => 'nullable|url',
            'article_url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'date' => 'nullable|date',
        ]);

        $sourceUrl = $this->pickSourceUrl($request);
        if ($sourceUrl !== null) {
            $validatedData['url'] = $sourceUrl;
        }

        if (empty($validatedData['date'])) {
            $validatedData['date'] = now()->format('Y-m-d');
        }

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles', 'public');
            $validatedData['image_url'] = url(Storage::url($path));
        }

        $article = Article::create($validatedData);

        return (new ArticleResource($article))->response()->setStatusCode(201);
    }

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        $validatedData = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'category' => 'sometimes|required|string',
            'content' => 'sometimes|required|string',
            'url' => 'sometimes|nullable|url',
            'link' => 'sometimes|nullable|url',
            'article_url' => 'sometimes|nullable|url',
            'image' => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'date' => 'sometimes|nullable|date',
        ]);

        if ($request->hasAny(['url', 'link', 'article_url'])) {
            $validatedData['url'] = $this->pickSourceUrl($request);
        }

        if ($request->hasFile('image')) {
            $oldDiskPath = $this->diskPathFromImageUrl($article->image_url);
            if (!empty($oldDiskPath) && Storage::disk('public')->exists($oldDiskPath)) {
                Storage::disk('public')->delete($oldDiskPath);
            }

            $path = $request->file('image')->store('articles', 'public');
            $validatedData['image_url'] = url(Storage::url($path));
        }

        $article->update($validatedData);

        return new ArticleResource($article->fresh());
    }

    // TAMBAHKAN FUNGSI DESTROY (Hapus)
    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        $article->delete();

        return response()->json(['message' => 'Artikel berhasil dimusnahkan!']);
    }

    private function pickSourceUrl(Request $request): ?string
    {
        foreach (['url', 'link', 'article_url'] as $key) {
            if (!$request->has($key)) {
                continue;
            }

            $value = trim((string) $request->input($key));
            if ($value !== '') {
                return $value;
            }
        }

        return null;
    }

    private function diskPathFromImageUrl(?string $imageUrl): ?string
    {
        $imageUrl = trim((string) $imageUrl);
        if ($imageUrl === '') {
            return null;
        }

        if (str_starts_with($imageUrl, '/storage/')) {
            return ltrim(substr($imageUrl, strlen('/storage/')), '/');
        }

        if (str_starts_with($imageUrl, 'storage/')) {
            return ltrim(substr($imageUrl, strlen('storage/')), '/');
        }

        $path = parse_url($imageUrl, PHP_URL_PATH);
        if (!is_string($path) || $path === '') {
            return null;
        }

        if (str_starts_with($path, '/storage/')) {
            return ltrim(substr($path, strlen('/storage/')), '/');
        }

        return null;
    }
}