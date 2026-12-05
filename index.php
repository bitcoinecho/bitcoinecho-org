<?php
/**
 * Bitcoin Echo — Front Controller
 *
 * Routes requests to appropriate handlers.
 * Single source of truth: markdown files are rendered server-side.
 */

require_once __DIR__ . '/Parsedown.php';

// PHP's development server sends every request here; let it serve the site's static files itself.
if (PHP_SAPI === 'cli-server') {
    $file = realpath(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    if ($file !== false && str_starts_with($file, __DIR__ . '/') && is_file($file)
        && !preg_match('/\.(php|md)$/', $file)) {
        return false;
    }
}

$uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

// An earlier address of a page that has moved.
if ($uri === 'docs/manifesto') {
    header('Location: /why', true, 301);
    exit;
}

// Document routes
$allDocs = [
    'why'      => ['file' => 'bitcoin-echo-manifesto.md', 'title' => 'Why Bitcoin Echo Freezes', 'nav' => 'why'],
    'evidence' => ['file' => 'evidence.md',               'title' => 'How It Is Checked',        'nav' => 'evidence'],
    'faq'      => ['file' => 'faq.md',                    'title' => 'Questions',                'nav' => 'faq'],
    'support'  => ['file' => 'support.md',                'title' => 'Support'],
];

// Handle document requests
if (isset($allDocs[$uri])) {
    $doc = $allDocs[$uri];
    $mdPath = __DIR__ . '/' . $doc['file'];

    if (!file_exists($mdPath)) {
        http_response_code(404);
        echo '404 — Document not found';
        exit;
    }

    $markdown = file_get_contents($mdPath);
    $parsedown = new Parsedown();
    // Safe mode disabled - we trust our own markdown files
    $content = $parsedown->text($markdown);
    $title = $doc['title'];

    include __DIR__ . '/doc-template.php';
    exit;
}

// Homepage — serve home.php
if ($uri === '' || $uri === 'index.html') {
    include __DIR__ . '/home.php';
    exit;
}

// Let other static files pass through (handled by Nginx)
// If we reach here, it's a 404
http_response_code(404);
echo '404 — Not found';
