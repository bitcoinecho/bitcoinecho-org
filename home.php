<?php
/**
 * Bitcoin Echo — Homepage
 */

// Reached only through index.php: asked for by its own name, it is not a page.
if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    exit('404 — Not found');
}

// Set page metadata for header
$page_title = 'Bitcoin Echo — A Bitcoin full node written to be finished';
$page_description = 'A Bitcoin full node in C, written to be finished. Each edition will enforce the consensus rules active on Bitcoin\'s main network when it is sealed, and then change only to fix defects. The first edition is being built and checked against the real chain.';
$active_nav = null; // No active nav on homepage
$show_donation = true; // Show donation section on homepage
$show_contact = true; // Show the contact section beside it

// Include header
include __DIR__ . '/header.php';
?>

<main>
<section class="hero">
    <svg class="mark" viewBox="0 0 96 96" role="img" aria-label="Bitcoin Echo Symbol"><circle class="mark-disc" cx="48" cy="48" r="12"/><circle class="mark-ring" cx="48" cy="48" r="28" stroke-width="8"/><circle class="mark-ring" cx="48" cy="48" r="46" stroke-width="4"/></svg>
    <h1 class="hero-title">
        Bitcoin Echo
        <span>A Bitcoin full node written to be finished.</span>
    </h1>
    <p class="hero-description">
        Each edition will enforce the consensus rules active on Bitcoin's main network when it is sealed, and then change only to fix defects. The first edition is being built now, and checked against the real chain and against Bitcoin Core.
    </p>
    <div class="hero-actions">
        <a href="/evidence" class="button button-primary">What has been shown</a>
        <a href="/why" class="button">Why finish software</a>
    </div>
</section>

<section class="home-section" id="philosophy">
    <header class="section-head">
        <p class="label">Philosophy</p>
        <h2>Written to Be Finished</h2>
    </header>
    <div class="columns columns-side">
        <div class="prose">
            <blockquote>
                <p>"The rules are stable. The software is not. We believe this is a problem."</p>
                <footer>— Bitcoin Echo Manifesto</footer>
            </blockquote>
        </div>
        <div class="prose">
            <p>No edition is sealed yet. This is what the first is being built to be: a node that enforces exactly the consensus rules in force when it is sealed, and then never changes except to fix defects.</p>
            <p>Bitcoin upgrades by soft fork, which only ever adds restrictions, so a sealed edition keeps following the same chain; it simply doesn't enforce rules added after it. When the network adopts new rules, a new edition is built, verified, and sealed. Old editions aren't deprecated. They're finished.</p>
        </div>
        <div class="prose">
            <blockquote>
                <p>"An edition is fully sufficient while its rules are the network's rules. When new rules activate, run the successor."</p>
            </blockquote>
        </div>
        <div class="prose">
            <p>After a soft fork, an older edition doesn't check the new rules. It may accept unconfirmed transactions that upgraded nodes reject, and it treats spends that use the new rules as spendable by anyone. It is designed to warn when it sees signs of rules it doesn't know.</p>
        </div>
    </div>
</section>

<section class="home-section" id="today">
    <header class="section-head">
        <p class="label">Today</p>
        <h2>Where It Stands</h2>
    </header>
    <div class="columns columns-side">
        <div class="prose">
            <p class="intro">Bitcoin Echo is being built in private. Its source is not yet open, and there is nothing to download. The source opens when the node is whole. The first edition is sealed only after independent reviewers have read it.</p>
            <p>Until the source is open, nobody else can rerun Echo's checks. So this site keeps two things apart: what Echo is designed to be, and what has been shown so far. The second is a list of our own results, and each will come with the command that reproduces it.</p>
        </div>
        <div class="prose standing">
            <p class="dateline">Shown so far, as of 16 December 2026:</p>
            <ul data-status="done">
                <li>Echo has validated every block of Bitcoin's main chain, running every script, from a Bitcoin Core node's block files and again from public peers it found for itself.</li>
                <li>Its set of unspent coins equalled Bitcoin Core's at every height compared, among them the network's tip at block 978,852.</li>
                <li>Pruning is optional, and a pruned sync reached the same set of coins as Bitcoin Core.</li>
                <li>It passes every case in Bitcoin Core's consensus test vectors, with none skipped.</li>
                <li>Its tests catch each of 3,128 faults put into the code on purpose.</li>
            </ul>
            <p><a href="/evidence">The whole list, and what is still to be shown</a></p>
        </div>
    </div>
</section>

<section class="home-section" id="principles">
    <header class="section-head">
        <p class="label">Principles</p>
        <h2>Designed to Be Checked</h2>
    </header>
    <div class="principles">
        <article class="principle">
            <span class="label">01</span>
            <h3 class="card-title">One Vendored Library</h3>
            <p>Echo's build is designed to fetch nothing. Its only outside code is <code>libsecp256k1</code>, the signature library Bitcoin Core uses, kept in the tree identical to a pinned upstream release and used only to verify. The hash functions are Echo's own and match their official test vectors.</p>
        </article>
        <article class="principle">
            <span class="label">02</span>
            <h3 class="card-title">Consensus Separated from Platform</h3>
            <p>The consensus core is pure computation: no I/O, no memory allocation, no clock, no threads, no global state. The same block always gets the same verdict. Only the platform layer touches sockets, threads, time or files.</p>
        </article>
        <article class="principle">
            <span class="label">03</span>
            <h3 class="card-title">Measured Against Bitcoin Core</h3>
            <p>Echo validates every block from genesis by default. Its agreement with Bitcoin is measured, not asserted: its set of unspent coins against Bitcoin Core's, its verdicts against Core's test vectors and Core's own validation library. Each check will be published with the means to rerun it.</p>
        </article>
        <article class="principle">
            <span class="label">04</span>
            <h3 class="card-title"><code>C11</code>, Checked</h3>
            <p>C was chosen because its standard is fixed and compilers for it are everywhere. Its hazards are answered with evidence rather than care. Today the tests run under sanitizers that stop at the first memory error or undefined behavior. Bounded proofs, and identical verdicts across compilers and processors, are to be shown before the seal.</p>
        </article>
        <article class="principle">
            <span class="label">05</span>
            <h3 class="card-title">Errata, Not Features</h3>
            <p>Once an edition is sealed, it will change only to fix defects. Each fix will be a signed erratum: the smallest change that corrects the defect, with a test that fails before it and passes after. The signing keys will be kept, and the people who hold them named.</p>
        </article>
    </div>
</section>

<section class="home-section" id="architecture">
    <header class="section-head">
        <p class="label">Architecture</p>
        <h2>Three Layers, One Pure Core</h2>
    </header>
    <div class="architecture-diagram">
        <div class="layer">
            <span class="label">Application</span>
            <span>Node operation, <span data-status="waiting">the API</span>, <span data-status="waiting">the settings file</span></span>
        </div>
        <div class="layer">
            <span class="label">Protocol</span>
            <span>Peer-to-peer messages, <span data-status="waiting">mempool and relay</span></span>
        </div>
        <div class="layer consensus">
            <span class="label">Consensus Core</span>
            <span>Header, block, script and transaction checks — sealed with each edition</span>
        </div>
        <div class="layer">
            <span class="label">Beside the Layers</span>
            <span>Cryptography · Storage · Platform (sockets, threads, time, files)</span>
        </div>
    </div>
    <div class="prose architecture-note">
        <p>This is the design. The consensus core, the store of coins and the sync from peers exist today. The mempool, relay, the API and the settings file are not yet built.</p>
        <p>The node will serve no interface of its own. A separate GUI, and any other software, will talk to it through one documented API, frozen with the edition.</p>
    </div>
</section>

<section class="home-section" id="manifesto">
    <header class="section-head">
        <p class="label">From the Manifesto</p>
        <h2>Why Finish Software</h2>
    </header>
    <div class="prose manifesto-excerpt">
        <p>Bitcoin asks us to trust mathematics, not institutions. To verify, not believe. To run our own nodes and check the chain ourselves.</p>

        <p>But what good is verification if the verifier changes every six months?</p>

        <p class="lead">
            We want a verifier you can check once and rely on for as long as its rules are Bitcoin's rules.
        </p>

        <p class="lead">
            An echo does not editorialize. It does not improve upon the original. It faithfully reproduces what was said. And when the sound travels further than expected, a new echo carries it forward—faithful to the last, as the last was faithful to the first.
        </p>
    </div>
    <div class="card-grid read-on">
        <a href="/why" class="card">
            <span class="label">Read the</span>
            <span class="card-title">Manifesto</span>
        </a>
        <a href="/evidence" class="card">
            <span class="label">See</span>
            <span class="card-title">How It Is Checked</span>
        </a>
        <a href="/faq" class="card">
            <span class="label">Read the</span>
            <span class="card-title">Questions</span>
        </a>
    </div>
</section>
</main>

<?php
// Include footer
include __DIR__ . '/footer.php';
?>
