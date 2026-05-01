<?php

namespace Tests\Feature;

use App\Models\InterventionPackageTemplate;
use App\Models\Recommendation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class InterventionPackagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        if (!extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('pdo_sqlite extension is not available for sqlite :memory: tests.');
        }

        parent::setUp();
    }

    public function test_builds_packages_grouped_by_canonical_category_and_risk(): void
    {
        InterventionPackageTemplate::query()->create([
            'canonical_category' => 'kecemasan',
            'risk_level' => 'Sedang',
            'package_name' => 'Stabilisasi Kecemasan',
            'category_tag' => 'Cemas',
            'system_message' => 'Empati...',
        ]);

        Recommendation::query()->create([
            'type' => 'Article',
            'category' => 'Kecemasan',
            'risk_level' => 'Sedang',
            'title' => 'A1',
            'summary' => null,
            'thumbnail_url' => null,
            'link' => null,
        ]);

        Recommendation::query()->create([
            'type' => 'Video',
            'category' => 'Cemas',
            'risk_level' => 'Sedang',
            'title' => 'V1',
            'summary' => null,
            'thumbnail_url' => null,
            'link' => null,
        ]);

        $res = $this->postJson('/api/intervention-packages', [
            'results' => [
                ['category' => 'Kecemasan', 'percentage' => 70],
            ],
        ]);

        $res->assertOk();
        $res->assertJsonCount(1, 'packages');
        $res->assertJsonPath('packages.0.id', 'kecemasan|sedang');
        $res->assertJsonPath('packages.0.riskLevel', 'Sedang');
        $res->assertJsonCount(1, 'packages.0.articles');
        $res->assertJsonCount(1, 'packages.0.videos');
        $res->assertJsonPath('packages.0.articles.0.type', 'Article');
        $res->assertJsonPath('packages.0.videos.0.type', 'Video');
    }

    public function test_returns_422_when_results_missing(): void
    {
        $res = $this->postJson('/api/intervention-packages', []);

        $res->assertStatus(422);
    }
}
