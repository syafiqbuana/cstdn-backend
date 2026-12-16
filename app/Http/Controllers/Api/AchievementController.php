<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\PaginatesApiRequests;
use App\Http\Controllers\Controller;
use App\Http\Resources\AchievementResource;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AchievementController extends Controller
{
    use PaginatesApiRequests;

    public function index(Request $request): AnonymousResourceCollection
    {
        $achievements = Achievement::query()
            ->orderByDesc('year')
            ->orderByDesc('id')
            ->paginate($this->perPage($request));

        return AchievementResource::collection($achievements);
    }

    public function show(Achievement $achievement): AchievementResource
    {
        return new AchievementResource($achievement);
    }
}
