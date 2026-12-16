<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\PaginatesApiRequests;
use App\Http\Controllers\Controller;
use App\Http\Resources\MentorResource;
use App\Models\Mentor;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MentorController extends Controller
{
    use PaginatesApiRequests;

    public function index(Request $request): AnonymousResourceCollection
    {
        $mentors = Mentor::query()
            ->latest('id')
            ->paginate($this->perPage($request));

        return MentorResource::collection($mentors);
    }

    public function show(Mentor $mentor): MentorResource
    {
        return new MentorResource($mentor);
    }
}
