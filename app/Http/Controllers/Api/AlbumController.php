<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Api\Concerns\PaginatesApiRequests;
use App\Http\Controllers\Controller;
use App\Http\Resources\AlbumResource;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AlbumController extends Controller
{
    use PaginatesApiRequests;

    public function index(Request $request): AnonymousResourceCollection
    {
        $members = Album::query()
            ->orderBy('date', 'asc')
            ->paginate($this->perPage($request));

        return AlbumResource::collection($members);
    }

    public function show(Album $album): AlbumResource
    {
        return new AlbumResource($album);
    }
}
