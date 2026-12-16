<?php

namespace App\Observers;

use App\Models\Member;
use App\Services\RevalidationService;

class MemberObserver
{
    public function __construct(private RevalidationService $revalidation) {}

    public function created(Member $member): void
    {
        $this->revalidation->revalidate();
    }

    public function updated(Member $member): void
    {
        $this->revalidation->revalidate();
    }

    public function deleted(Member $member): void
    {
        $this->revalidation->revalidate();
    }
}
