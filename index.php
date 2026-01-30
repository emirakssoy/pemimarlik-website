<?php
/**
 * PE Mimarlik - Language Router
 * Redirects to appropriate language version
 */

// Check for language preference in cookie or browser
$lang = 'tr'; // Default language

// Check cookie first
if (isset($_COOKIE['pemimarlik_lang'])) {
    $lang = $_COOKIE['pemimarlik_lang'] === 'en' ? 'en' : 'tr';
}
// Then check browser language
elseif (isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
    $browserLang = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
    if ($browserLang === 'en') {
        $lang = 'en';
    }
}

// Redirect to appropriate language version
header("Location: /{$lang}/index.html");
exit;
