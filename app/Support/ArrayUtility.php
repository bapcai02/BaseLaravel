<?php

namespace App\Support;

use Illuminate\Support\Arr;

/**
 * Small array helpers (prefer {@see Arr} when it fits).
 */
final class ArrayUtility
{
    /**
     * Remove null and empty-string values (shallow).
     *
     * @param  array<string, mixed>  $items
     * @return array<string, mixed>
     */
    public static function dropEmpty(array $items): array
    {
        return array_filter(
            $items,
            static fn (mixed $value): bool => $value !== null && $value !== ''
        );
    }
}
