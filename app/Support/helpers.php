<?php

declare(strict_types=1);

use App\Constants\Pagination;
use Illuminate\Http\Request;

if (! function_exists('pagination_per_page')) {
    /**
     * Clamp requested page size to configured bounds.
     */
    function pagination_per_page(?int $requested): int
    {
        if ($requested === null) {
            return Pagination::DEFAULT_PER_PAGE;
        }

        return min(max($requested, 1), Pagination::MAX_PER_PAGE);
    }
}

if (! function_exists('is_api_request')) {
    /**
     * Whether the request targets API routes (for exception rendering).
     */
    function is_api_request(?Request $request = null): bool
    {
        $request ??= request();

        return $request->is('api/*');
    }
}
