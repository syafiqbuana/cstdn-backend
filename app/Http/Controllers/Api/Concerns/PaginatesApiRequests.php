<?php

namespace App\Http\Controllers\Api\Concerns;

use Illuminate\Http\Request;

trait PaginatesApiRequests
{
    protected function perPage(Request $request): int
    {
        $validated = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        return (int) ($validated['per_page'] ?? 15);
    }
}
