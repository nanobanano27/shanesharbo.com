<?php
// Sends the search form on methodologies.php to the chosen site
$sites = [
    'google' => 'https://www.google.com/search?q=',
    'googlei' => 'https://www.google.com/search?tbm=isch&q=',
    'duck' => 'https://duckduckgo.com/?q=',
    'wiki' => 'https://en.wikipedia.org/w/index.php?search=',
];
$site = $_GET['site'] ?? '';
$terms = $_GET['terms'] ?? '';

if (is_string($site) && isset($sites[$site]) && is_string($terms) && trim($terms) !== '') {
    header('Location: ' . $sites[$site] . urlencode(trim($terms)));
} else {
    header('Location: methodologies.php');
}
