<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CertificateResource;
use App\Models\Certificate;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class CertificateController extends Controller
{
    public function index(): JsonResponse
    {
        $certificates = Cache::remember('portfolio.certificates', 600, function (): array {
            return Certificate::query()
                ->orderByDesc('issued_at')
                ->orderByDesc('id')
                ->get()
                ->map(fn (Certificate $certificate): array => (new CertificateResource($certificate))->resolve())
                ->all();
        });

        return response()->json(['data' => $certificates]);
    }
}
