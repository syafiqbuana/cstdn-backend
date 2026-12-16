<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\PaginatesApiRequests;
use App\Http\Controllers\Controller;
use App\Http\Resources\MemberResource;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MemberController extends Controller
{
    use PaginatesApiRequests;

    public function index(Request $request): AnonymousResourceCollection
    {
        $members = Member::query()
            ->orderBy('order', 'asc')
            ->paginate($this->perPage($request));

        return MemberResource::collection($members);
    }

    public function show(Member $member): MemberResource
    {
        return new MemberResource($member);
    }
}
