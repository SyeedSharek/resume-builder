<?php

namespace App\Helpers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Lang;

class LanguageHelper
{
    /**
     * Get translation with auto-creation of missing files and keys
     */
    public static function trans($key, $replace = [], $locale = null)
    {
        $locale = $locale ?: app()->getLocale();
        
        // Check if translation exists
        if (Lang::has($key, $locale)) {
            return __($key, $replace, $locale);
        }
        
        // Parse the key to get file and term
        $parts = explode('.', $key);
        if (count($parts) < 2) {
            return $key;
        }
        
        $file = $parts[0];
        $term = implode('.', array_slice($parts, 1));
        
        // Create language file if it doesn't exist
        self::ensureLanguageFile($file, $locale);
        
        // Add missing term to file
        self::addMissingTerm($file, $term, $locale);
        
        return self::humanizeKey($term);
    }
    
    /**
     * Ensure language file exists
     */
    private static function ensureLanguageFile($file, $locale)
    {
        $langPath = resource_path("lang/{$locale}");
        $filePath = "{$langPath}/{$file}.php";
        
        if (!File::exists($langPath)) {
            File::makeDirectory($langPath, 0755, true);
        }
        
        if (!File::exists($filePath)) {
            $content = "<?php\n\nreturn [\n    // Auto-generated language file\n];\n";
            File::put($filePath, $content);
        }
    }
    
    /**
     * Add missing term to language file
     */
    private static function addMissingTerm($file, $term, $locale)
    {
        $filePath = resource_path("lang/{$locale}/{$file}.php");
        
        if (!File::exists($filePath)) {
            return;
        }
        
        $translations = include $filePath;
        
        if (array_key_exists($term, $translations)) {
            return;
        }
        
        $translations[$term] = self::humanizeKey($term);
        
        $content = "<?php\n\nreturn " . var_export($translations, true) . ";\n";
        File::put($filePath, $content);
    }
    
    /**
     * Convert snake_case or kebab-case to human readable format
     */
    private static function humanizeKey($key)
    {
        return ucwords(str_replace(['_', '-'], ' ', $key));
    }
}