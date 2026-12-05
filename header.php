<?php
/**
 * Bitcoin Echo — Reusable Header
 *
 * Expected variables:
 * - $page_title: Page title for <title> and OG tags (default: "Bitcoin Echo — A Bitcoin full node written to be finished")
 * - $page_description: Meta description (default: site description)
 * - $active_nav: Active navigation item ("why", "evidence", "faq", or null for homepage)
 * - $uri: Request path without slashes, set by index.php; gives og:url, so a shared link previews its own page
 */

// Reached only through index.php: asked for by its own name, it is not a page.
if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    exit('404 — Not found');
}

// Set defaults if not provided
$page_title = $page_title ?? 'Bitcoin Echo — A Bitcoin full node written to be finished';
$page_description = $page_description ?? 'A Bitcoin full node in C, written to be finished. Each edition will enforce the consensus rules active on Bitcoin\'s main network when it is sealed, and then change only to fix defects. The first edition is being built and checked against the real chain.';
$active_nav = $active_nav ?? null;
$page_url = 'https://bitcoinecho.org/' . ($uri ?? '');
$og_image = 'https://bitcoinecho.org/share.png';
$og_image_alt = 'The Bitcoin Echo symbol above the words Bitcoin Echo, the line A Bitcoin full node written to be finished, and bitcoinecho.org';

$nav_items = ['why' => 'Why', 'evidence' => 'How it is checked', 'faq' => 'Questions'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
    <!-- The ground colour of each theme, read before any stylesheet loads. -->
    <meta name="theme-color" media="(prefers-color-scheme: light)" content="#f8f6f3">
    <meta name="theme-color" media="(prefers-color-scheme: dark)" content="#0e0e0d">
    <link rel="icon" type="image/png" href="/design/symbol/favicon-32.png" sizes="32x32">
    <link rel="icon" type="image/svg+xml" href="/design/symbol/favicon.svg">
    <link rel="apple-touch-icon" href="/design/symbol/apple-touch-icon.png">

    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo htmlspecialchars($page_url); ?>">
    <meta property="og:site_name" content="Bitcoin Echo">
    <meta property="og:locale" content="en_US">
    <meta property="og:image" content="<?php echo $og_image; ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?php echo $og_image_alt; ?>">
    <meta property="og:image:type" content="image/png">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta name="twitter:image" content="<?php echo $og_image; ?>">
    <meta name="twitter:image:alt" content="<?php echo $og_image_alt; ?>">
    <meta name="twitter:site" content="@bitcoinechoorg">

    <script>
        // The page follows the system theme. A stored choice overrides it,
        // and is applied before the first paint so the page does not flash.
        try {
            const theme = localStorage.getItem('theme');
            if (theme === 'light' || theme === 'dark') document.documentElement.dataset.theme = theme;
        } catch (e) {}
    </script>

    <link rel="stylesheet" href="/design/tokens.css">
    <link rel="stylesheet" href="/design/components.css">
    <link rel="stylesheet" href="/site.css">
</head>

<body>
    <nav class="site-nav" aria-label="Site">
        <a class="lockup" href="/"><svg class="mark" viewBox="0 0 96 96" aria-hidden="true"><circle class="mark-disc" cx="48" cy="48" r="12"/><circle class="mark-ring" cx="48" cy="48" r="28" stroke-width="8"/><circle class="mark-ring" cx="48" cy="48" r="46" stroke-width="4"/></svg>Bitcoin Echo</a>
        <ul>
<?php foreach ($nav_items as $key => $label): ?>
            <li><a href="/<?php echo $key; ?>"<?php echo $active_nav === $key ? ' aria-current="page"' : ''; ?>><?php echo $label; ?></a></li>
<?php endforeach; ?>
        </ul>
        <div class="theme-switch" role="group" aria-label="Theme">
            <button class="button button-compact" type="button" data-set="" aria-pressed="true">System</button>
            <button class="button button-compact" type="button" data-set="light" aria-pressed="false">Light</button>
            <button class="button button-compact" type="button" data-set="dark" aria-pressed="false">Dark</button>
        </div>
    </nav>
