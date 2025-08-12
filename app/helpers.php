<?php

use App\Models\Catalog\Category;
use App\Models\CMS\Locale;
use App\Models\CMS\Country;
use Illuminate\Support\Str;
use App\Services\CartService;

if (!function_exists('setting')) {
    function setting($key, $default = null)
    {
        static $settings = null;

        if ($settings === null) {
            $settings = cache()->rememberForever('app_settings', function () {
                return \App\Models\Setting::pluck('value', 'key')->toArray();
            });
        }

        $value = $settings[$key] ?? $default;

        if (is_string($value) && Str::startsWith($value, ['settings/'])) {
            return 'storage/' . ltrim($value, '/');
        }

        return $value;
    }
}


if (!function_exists('cart')) {
    function cart()
    {
        return (new CartService())->get();
    }
}

if (!function_exists('cart_items_count')) {
    function cart_items_count()
    {
        return (new CartService())->getItemCount();
    }
}

if (!function_exists('active_locals')) {
    function active_locals()
    {
        return Locale::pluck('code')->toArray();
    }
}

if (!function_exists('active_currency')) {
    function active_currency()
    {
        return '£';
    }
}

if (!function_exists('active_country')) {
    function active_country()
    {
        return Country::first(); // for now send like this
    }
}

if (!function_exists('exchange_rate')) {
    /**
     * Get exchange rate from one currency to another.
     *
     * @param string $from
     * @param string $to
     * @return float
     */
    function exchange_rate($from, $to)
    {
        return 0.27; // AED to USD
    }
}

if (!function_exists('price_convert')) {
    /**
     * Convert price from one currency to another.
     *
     * @param mixed $amount
     * @param string $from
     * @param string $to
     * @return float
     */
    function price_convert($amount, $from, $to)
    {
        if ($from === $to) {
            return $amount;
        }

        $rate = exchange_rate($from, $to);
        return round($amount * $rate, 2);
    }
}

if (!function_exists('categories')) {
    function categories()
    {
        return Category::with('translation')->latest()->get();
    }
}


if (!function_exists('render_meta_tags')) {
    function render_meta_tags($meta = null)
    {
        $defaultTitle = config('app.name', 'Nanosoft');
        $defaultDescription = 'Welcome to ' . $defaultTitle . ' ITAD Asset Deposition.';
        $defaultKeywords = 'ITAD, Asset Deposition';

        $title = $meta->meta_title ?? $defaultTitle;
        $description = $meta->meta_description ?? $defaultDescription;
        $keywords = $meta->meta_keywords ?? $defaultKeywords;

        return <<<HTML
            <title>{$title}</title>
            <meta name="description" content="{$description}">
            <meta name="keywords" content="{$keywords}">
        HTML;
    }
}
