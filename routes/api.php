<?php

use App\Http\Controllers\Api\AchievementController;
use App\Http\Controllers\Api\AlbumController;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\MentorController;
use Illuminate\Support\Facades\Route;

Route::apiResource('members', MemberController::class)->only(['index', 'show']);
Route::apiResource('mentors', MentorController::class)->only(['index', 'show']);
Route::apiResource('achievements', AchievementController::class)->only(['index', 'show']);
Route::apiResource('albums', AlbumController::class)
    ->only(['index', 'show'])
    ->scoped(['album' => 'slug']);