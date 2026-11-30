<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class ProjectController extends Controller
{
    public function index(): JsonResponse
    {
        $projects = Cache::remember('portfolio.projects', 600, function (): array {
            return Project::query()
                ->orderByDesc('year')
                ->orderByDesc('id')
                ->get()
                ->map(fn (Project $project): array => (new ProjectResource($project))->resolve())
                ->all();
        });

        return response()->json(['data' => $projects]);
    }

    public function show(Project $project): ProjectResource
    {
        return new ProjectResource($project);
    }
}
