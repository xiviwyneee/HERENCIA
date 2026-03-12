<?php
if (!function_exists('schema_flag')) {
    function schema_flag(string $key, $default = null) {
        $path = __DIR__ . '/schema_flags.php';
        if (is_file($path)) {
            $flags = include $path;
            if (is_array($flags) && array_key_exists($key, $flags)) {
                return $flags[$key];
            }
        }
        return $default;
    }
}
