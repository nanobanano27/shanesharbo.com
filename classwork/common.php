<?php
// Shared helpers for the class projects
date_default_timezone_set('America/New_York');

// Reads a whole number from a submitted form. Returns null if it is missing or out of range.
function post_int(string $key, int $min, int $max): ?int
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value) || !preg_match('/\A[0-9]{1,3}\z/', $value)) {
        return null;
    }
    $number = (int) $value;
    return ($number >= $min && $number <= $max) ? $number : null;
}

// Shows a picture from classwork/images/, or the fallback if that file isn't there
function picture(string $file, string $alt, string $fallback = ''): string
{
    if (is_file(__DIR__ . '/images/' . $file)) {
        return '<img src="images/' . $file . '" alt="' . htmlspecialchars($alt) . '">';
    }
    return $fallback;
}
