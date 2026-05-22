<?php

namespace App\Http\Controllers\PatientPortal;

use App\Http\Controllers\Controller;
use App\Services\GlobalDataVersionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GlobalDataVersionController extends Controller
{
    public function __construct(
        private readonly GlobalDataVersionService $globalDataVersionService
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'versions' => $this->globalDataVersionService->snapshotAll(),
            'generated_at' => now()->toISOString(),
        ]);
    }

    public function check(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'versions' => ['nullable', 'array'],
            'versions.*' => ['nullable', 'string'],
        ]);

        return response()->json(
            $this->globalDataVersionService->compareWithClientVersions((array) ($payload['versions'] ?? []))
        );
    }
}

