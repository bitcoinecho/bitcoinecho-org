<?php
/**
 * Bitcoin Echo — Reusable Footer
 *
 * Expected variables:
 * - $show_donation: Boolean to show/hide donation section (default: false)
 * - $show_contact: Boolean to show/hide the contact section before it (default: false)
 */

// Reached only through index.php: asked for by its own name, it is not a page.
if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    exit('404 — Not found');
}

$show_donation = $show_donation ?? false;
$show_contact = $show_contact ?? false;
?>

<?php if ($show_donation): ?>
<div class="closing">
<?php if ($show_contact): ?>
<section class="cta" id="connect">
    <svg class="mark" viewBox="0 0 96 96" role="img" aria-label="Bitcoin Echo"><circle class="mark-disc" cx="48" cy="48" r="12"/><circle class="mark-ring" cx="48" cy="48" r="28" stroke-width="8"/><circle class="mark-ring" cx="48" cy="48" r="46" stroke-width="4"/></svg>
    <h2>Get in Touch</h2>
    <p>
        If you have a question this site doesn't answer, a critique of how Echo is checked, or a defect to report, write to us.
    </p>
    <div class="cta-links">
        <a href="mailto:echo@bitcoinecho.org" class="button">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                <polyline points="22,6 12,13 2,6" />
            </svg>
            Email Us
        </a>
        <a href="https://github.com/bitcoinecho" target="_blank" rel="noopener noreferrer" class="button">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z" />
            </svg>
            GitHub
        </a>
        <a href="https://x.com/bitcoinechoorg" target="_blank" rel="noopener noreferrer" class="button">
            <span>𝕏</span>
            Follow
        </a>
    </div>
</section>
<?php endif; ?>
<section class="donation" id="donation">
    <h3 class="label">Support the Work</h3>
    <p>
        If you would like to support the work, you can send bitcoin to this&nbsp;address. <a href="/support">What support pays&nbsp;for</a>.
    </p>
    <div class="donation-content">
        <img class="donation-qr" src="/bitcoin-echo-btc-qr.png" alt="Bitcoin QR Code">
        <div class="donation-address-wrapper">
            <div class="label">Bitcoin Address</div>
            <div class="donation-address" id="btc-address" role="button" tabindex="0" data-address="bc1q6lxs3kmjwya43p5l278fydcagxaawaateq7gse">
                bc1q6lxs3kmjwya43p5l278fydcagxaawaateq7gse
            </div>
            <div class="donation-hint">Copy the address</div>
        </div>
    </div>
</section>
</div>
<?php endif; ?>

<footer class="site-footer">
    <div class="footer-brand">
        <svg class="mark" viewBox="0 0 96 96" role="img" aria-label="Bitcoin Echo"><circle class="mark-disc" cx="48" cy="48" r="12"/><circle class="mark-ring" cx="48" cy="48" r="28" stroke-width="8"/><circle class="mark-ring" cx="48" cy="48" r="46" stroke-width="4"/></svg>
        <span>© <span id="year"></span> Bitcoin Echo. A Bitcoin full node written to be finished.</span>
    </div>
    <div class="footer-links">
        <a href="mailto:echo@bitcoinecho.org">echo@bitcoinecho.org</a>
        <a href="https://github.com/bitcoinecho" target="_blank" rel="noopener noreferrer">GitHub</a>
        <a href="https://x.com/bitcoinechoorg" target="_blank" rel="noopener noreferrer">𝕏</a>
        <a href="/support">Support</a>
    </div>
</footer>

<script>
    // Theme control: System clears the stored choice, Light and Dark store it.
    // A chosen theme also sets the browser's frame to that theme's ground.
    const themeButtons = document.querySelectorAll('.theme-switch button');
    const themeColors = document.querySelectorAll('meta[name="theme-color"]');
    for (const meta of themeColors) meta.dataset.system = meta.content;
    const showTheme = (choice) => {
        for (const b of themeButtons) b.setAttribute('aria-pressed', String(b.dataset.set === choice));
        const ground = getComputedStyle(document.documentElement).getPropertyValue('--color-ground').trim();
        for (const meta of themeColors) meta.content = choice ? ground : meta.dataset.system;
    };
    showTheme(document.documentElement.dataset.theme || '');
    for (const button of themeButtons) {
        button.addEventListener('click', () => {
            const choice = button.dataset.set;
            if (choice) document.documentElement.dataset.theme = choice;
            else delete document.documentElement.dataset.theme;
            try {
                if (choice) localStorage.setItem('theme', choice);
                else localStorage.removeItem('theme');
            } catch (e) {}
            showTheme(choice);
        });
    }

    // Evergreen year
    document.getElementById('year').textContent = new Date().getFullYear();

    <?php if ($show_donation): ?>
    // Copy the address, by pointer or keyboard, and say so in its place for a moment.
    const btcAddress = document.getElementById('btc-address');
    const copyAddress = async () => {
        if (btcAddress.dataset.state) return;
        const originalText = btcAddress.textContent;
        try {
            await navigator.clipboard.writeText(btcAddress.dataset.address);
        } catch (err) {
            console.error('Failed to copy address:', err);
            return;
        }
        btcAddress.dataset.state = 'copied';
        btcAddress.textContent = 'Copied';
        setTimeout(() => {
            delete btcAddress.dataset.state;
            btcAddress.textContent = originalText;
        }, 2000);
    };
    btcAddress.addEventListener('click', copyAddress);
    btcAddress.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            copyAddress();
        }
    });
    <?php endif; ?>
</script>
</body>
</html>
