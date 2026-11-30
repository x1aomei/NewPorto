<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProfileResource;
use App\Models\Profile;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class ProfileController extends Controller
{
    public function show(): JsonResponse
    {
        $profile = Cache::remember('portfolio.profile', 600, function (): array {
            return (new ProfileResource(Profile::query()->firstOrFail()))->resolve();
        });

        return response()->json(['data' => $profile]);
    }
}
