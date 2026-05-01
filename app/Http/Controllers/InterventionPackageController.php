<?php

namespace App\Http\Controllers;

use App\Http\Requests\InterventionPackagesRequest;
use App\Services\InterventionPackageService;
use Illuminate\Http\JsonResponse;

final class InterventionPackageController extends Controller
{
    public function __construct(private readonly InterventionPackageService $service)
    {
    }

    public function fromCfResults(InterventionPackagesRequest $request): JsonResponse
    {
        return response()->json(
            $this->service->buildFromCfResults($request->validated('results'))
        );
    }
}
