<?php
/**
 * Autorenübersicht (`/autoren`). Der Core ruft diese Vorlage auf; den Inhalt liefert index.php über theme_v4_listing_index().
 */
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_page_intro')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

require __DIR__ . '/index.php';
