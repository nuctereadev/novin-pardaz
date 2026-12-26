<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    function setting(string $key, ?string $default = null): ?string
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('fa_number')) {
    function fa_number(int $number): string
    {
        return strtr((string) $number, ['0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹']);
    }
}

if (! function_exists('hl')) {
    /**
     * Turn **highlighted** parts of a heading into the theme's highlight span.
     */
    function hl(?string $text): string
    {
        $safe = e((string) $text);

        return preg_replace('/\*\*(.+?)\*\*/u', '<span class="hl">$1</span>', $safe);
    }
}
