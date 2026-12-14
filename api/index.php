<?php

if (!function_exists('t')) {
    function t(string $key): string
    {
        $locale = app()->getLocale();
        return config("translations.{$locale}.{$key}")
            ?? config("translations.id.{$key}")
            ?? $key;
    }
}

require __DIR__ . '/../public/index.php';