<?php
/**
 * Bitcoin Echo — Document Template
 *
 * Template for rendering markdown documents.
 * Variables provided by index.php:
 * - $title: Document title
 * - $content: Parsed HTML content from markdown
 */

// Reached only through index.php: asked for by its own name, it is not a page.
if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    exit('404 — Not found');
}

// Set page metadata for header
$page_title = htmlspecialchars($title) . ' — Bitcoin Echo';
$page_description = htmlspecialchars($title) . ' — Bitcoin Echo, a Bitcoin full node written to be finished.';
$active_nav = $doc['nav'] ?? null;
$show_donation = ($uri === 'support'); // The donation section follows the Support page only

// A table wider than the screen scrolls inside its own box, not the page.
$content = str_replace(['<table>', '</table>'], ['<div class="table-scroll"><table>', '</table></div>'], $content);

// Include header
include __DIR__ . '/header.php';
?>

<main>
    <article class="prose">
        <?= $content ?>
    </article>
</main>

<script>
    // Clicking a heading copies a link to it, and says so beside the heading for a moment.
    document.querySelectorAll('.prose :is(h1, h2, h3, h4, h5, h6)[id]').forEach(heading => {
        const feedback = document.createElement('span');
        feedback.className = 'link-copied';
        feedback.hidden = true;
        feedback.innerHTML = '<span class="icon" aria-hidden="true"></span>Link Copied';
        heading.appendChild(feedback);

        heading.addEventListener('click', function (e) {
            // Don't trigger if clicking on a link inside the heading
            if (e.target.closest('a')) {
                return;
            }

            const url = window.location.origin + window.location.pathname + '#' + this.id;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(() => {
                    feedback.hidden = false;
                    setTimeout(() => {
                        feedback.hidden = true;
                    }, 1200);
                }).catch(() => {
                    window.location.hash = this.id;
                });
            } else {
                window.location.hash = this.id;
            }
        });
    });
</script>

<?php
// Include footer
include __DIR__ . '/footer.php';
?>
