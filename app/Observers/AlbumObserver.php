<?php

namespace App\Observers;
use App\Models\Album;
use App\Services\RevalidationService;

class AlbumObserver
{
    public function __construct(private RevalidationService $revalidation){
    }

    public function created(Album $album): void
    {
        $this->revalidation->revalidate();
    }

    public function updated(Album $album): void
    {
        $this->revalidation->revalidate();
    }

    public function deleted(Album $album): void
    {
        $this->revalidation->revalidate();
    }
}
