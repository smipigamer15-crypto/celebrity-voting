<?php

if (!function_exists("__t")) {
    function __t($key, $default = null)
    {
        $locale = session("locale", "uk");
        $file = resource_path("lang/{$locale}/messages.php");
        
        if (file_exists($file)) {
            $translations = include $file;
            return $translations[$key] ?? $default ?? $key;
        }
        
        return $default ?? $key;
    }
}
