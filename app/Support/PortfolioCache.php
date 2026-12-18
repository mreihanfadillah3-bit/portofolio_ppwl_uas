<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class PortfolioCache
{
    public const FEATURED = 'portfolio.featured';
    public const CATEGORIES = 'portfolio.categories';
    public const TAGS = 'portfolio.tags';

    public static function clear(): void
    {
        Cache::forget(self::FEATURED);
        Cache::forget(self::CATEGORIES);
        Cache::forget(self::TAGS);
    }
}