<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SkillResource;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class SkillController extends Controller
{
    public function index(): JsonResponse
    {
        $skills = Cache::remember('portfolio.skills', 600, function (): array {
            return Skill::query()
                ->orderBy('category')
                ->orderBy('name')
                ->get()
                ->map(fn (Skill $skill): array => (new SkillResource($skill))->resolve())
                ->all();
        });

        return response()->json(['data' => $skills]);
    }
}
