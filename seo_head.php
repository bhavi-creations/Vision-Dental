<?php
// Local testing only: local_links.php is not uploaded to the live site.
if (is_file(__DIR__ . '/local_links.php')) {
    require_once __DIR__ . '/local_links.php';
}
// Finds the title and description of the page that is open now.
$seo_pages = require __DIR__ . '/seo_pages.php';
$seo_key = basename($_SERVER['SCRIPT_NAME'], '.php');
$seo_now = $seo_pages[$seo_key] ?? null;
$seo_url = 'https://visiondentalguntur.com/' . ($seo_key === 'index' ? '' : $seo_key);
$seo_robots = ($seo_key === 'blogs' && !empty($_GET['service'])) ? 'noindex,follow' : 'index,follow';

// Makes clean, short text from blog content. Used for blog titles and descriptions.
function seo_clean($text, $max) {
    $text = html_entity_decode(strip_tags((string) $text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = trim(preg_replace('/\s+/u', ' ', $text));
    if (mb_strlen($text, 'UTF-8') <= $max) {
        return $text;
    }
    $text = mb_substr($text, 0, $max, 'UTF-8');
    return preg_replace('/\s+\S*$/u', '', $text);
}
