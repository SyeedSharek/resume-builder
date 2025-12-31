<?php

use App\Helpers\LanguageHelper;

if (!function_exists('auto_lang')) {
    /**
     * Auto-create missing language files and terms
     */
    function auto_lang($key, $replace = [], $locale = null)
    {
        return LanguageHelper::trans($key, $replace, $locale);
    }
}