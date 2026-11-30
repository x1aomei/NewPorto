<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ExperienceResource;
use App\Models\Experience;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class ExperienceController extends Controller
{
    public function index(): JsonResponse
    {
        $experiences = Cache::remember('portfolio.experiences', 600, function (): array {
            return Experience::query()
                ->orderByDesc('start_date')
                ->orderByDesc('id')
                ->get()
                ->map(fn (Experience $experience): array => (new ExperienceResource($experience))->resolve())
                ->all();
        });

        return response()->json(['data' => $experiences]);
    }
}
