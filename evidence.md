# How It Is Checked

<p class="standfirst">What Bitcoin Echo claims, what has been shown so far, and what has not</p>

---

Bitcoin Echo makes no claim about itself without a check behind it. Each claim is paired with a check, and before a check is trusted it is run once against a deliberately broken input to show that it can fail.

Echo is built with AI assistance. No claim on this page rests on trust in who, or what, wrote the code. Each rests on a check that runs against the code itself.

The source is not yet open, so today nobody outside the project can rerun these checks. Everything under [Shown So Far](#shown-so-far) is our own result and should be read as that. When the source opens, each result comes with the means to rerun it, and one command runs every check and prints each result.

Everything under [Still to Be Shown](#still-to-be-shown) is a claim Echo intends to make and does not make yet.

<nav class="contents contents-grouped" aria-label="Contents">
<ol>
<li><a href="#shown-so-far">Shown So Far</a>
<ol data-status="done">
<li><a href="#it-has-validated-every-block-of-bitcoins-main-chain-from-the-first-running-every-script">It has validated every block of Bitcoin's main chain, from the first, running every script.</a></li>
<li><a href="#its-set-of-unspent-coins-equalled-bitcoin-cores-at-every-height-compared">Its set of unspent coins equalled Bitcoin Core's at every height compared.</a></li>
<li><a href="#its-replay-tool-validates-an-existing-bitcoin-core-blocks-folder-without-downloading-anything-and-without-changing-the-folder">Its replay tool validates an existing Bitcoin Core blocks folder without downloading anything, and without changing the folder.</a></li>
<li><a href="#it-passes-every-case-in-bitcoin-cores-consensus-test-vectors-with-none-skipped">It passes every case in Bitcoin Core's consensus test vectors, with none skipped.</a></li>
<li><a href="#compared-with-bitcoin-cores-own-validation-library-it-has-never-given-a-different-verdict-on-a-transaction-or-a-script">Compared with Bitcoin Core's own validation library, it has never given a different verdict on a transaction or a script.</a></li>
<li><a href="#every-answer-bitcoin-core-can-give-to-a-block-is-triggered-by-a-test-block-and-echo-agrees">Every answer Bitcoin Core can give to a block is triggered by a test block, and Echo agrees.</a></li>
<li><a href="#undoing-blocks-restores-the-exact-earlier-set-of-coins">Undoing blocks restores the exact earlier set of coins.</a></li>
<li><a href="#after-a-killed-process-or-a-power-cut-its-store-opens-with-the-coins-of-a-point-it-had-saved-and-never-with-any-others">After a killed process or a power cut, its store opens with the coins of a point it had saved, and never with any others.</a></li>
<li><a href="#the-store-never-loses-a-coin-or-brings-back-a-spent-one">The store never loses a coin or brings back a spent one.</a></li>
<li><a href="#a-node-that-keeps-its-block-files-can-delete-its-store-of-coins-and-rebuild-it-from-them">A node that keeps its block files can delete its store of coins and rebuild it from them.</a></li>
<li><a href="#the-tests-notice-when-the-code-is-wrong">The tests notice when the code is wrong.</a></li>
<li><a href="#the-consensus-core-is-pure-computation-no-io-no-memory-allocation-no-clock-no-threads-and-no-global-state">The consensus core is pure computation: no I/O, no memory allocation, no clock, no threads, and no global state.</a></li>
<li><a href="#nothing-the-nodes-code-can-call-signs-or-generates-keys">Nothing the node's code can call signs or generates keys.</a></li>
<li><a href="#sha-256-ripemd-160-and-sha-1-are-implemented-in-the-tree-and-match-their-official-test-vectors"><code>SHA-256</code>, <code>RIPEMD-160</code> and <code>SHA-1</code> are implemented in the tree and match their official test vectors.</a></li>
<li><a href="#a-block-that-arrives-tampered-with-or-too-early-is-never-held-against-the-genuine-block">A block that arrives tampered with, or too early, is never held against the genuine block.</a></li>
<li><a href="#it-holds-its-own-against-hostile-peers">It holds its own against hostile peers.</a></li>
<li><a href="#pruning-is-optional-and-a-pruned-sync-reached-the-same-set-of-coins-as-bitcoin-core">Pruning is optional, and a pruned sync reached the same set of coins as Bitcoin Core.</a></li>
<li><a href="#it-can-show-its-work-on-any-script-step-by-step">It can show its work on any script, step by step.</a></li>
<li><a href="#its-code-names-the-orange-papers-rule-beside-each-consensus-rule-it-enforces-where-the-paper-states-that-rule">Its code names the Orange Paper's rule beside each consensus rule it enforces, where the paper states that rule.</a></li>
</ol>
</li>
<li><a href="#still-to-be-shown">Still to Be Shown</a>
<ol data-status="waiting">
<li><a href="#the-node">The node</a></li>
<li><a href="#coming-from-bitcoin-core">Coming from Bitcoin Core</a></li>
<li><a href="#the-c">The C</a></li>
<li><a href="#the-build">The build</a></li>
<li><a href="#stewardship">Stewardship</a></li>
</ol>
</li>
<li><a href="#what-echo-does-not-claim">What Echo Does Not Claim</a></li>
</ol>
</nav>

---

## Shown So Far

*Our own results, as of 16 December 2026. Each is run again on the source of the first edition before it is sealed.*

<article class="claim" data-status="done">

### It has validated every block of Bitcoin's main chain, from the first, running every script.

Five times so far. Twice a replay tool, built from the same consensus code and store as the node, read a Bitcoin Core node's block files directly. Three times the node itself downloaded the chain: twice from that Core node, the second time pruned, and once from public peers it found for itself. The run from public peers brought it level with the network at block 978,852 on 5 December 2026.

Bitcoin Core, by default, skips script checks for blocks buried beneath a block hash built into each release, a setting called assume-valid. Echo has no such hash.

**How it was checked.** Each run counts the scripts it runs, and the count equals the number of inputs that are not coinbase inputs. On a test chain, for each rule that begins at a block height, a block that breaks the rule is accepted one block below that height and rejected at it. The rules of `P2SH`, witness spending and Taproot have no height, as in Bitcoin Core: they are asked of every block except two named ones, which broke them before they were rules.

</article>

<article class="claim" data-status="done">

### Its set of unspent coins equalled Bitcoin Core's at every height compared.

The set of unspent coins, called the UTXO set, is the list of every coin that exists and can still be spent. If two nodes hold the same set at the same height, they agree on who owns what.

**How it was checked.** At each height, Echo's set is hashed by reading every coin in its store, never from a running total. The hash is compared with the one Bitcoin Core reports for the same height through `gettxoutsetinfo` with `MuHash`. Each run from block files was compared at nineteen heights. Each run from peers was compared at eight, the last of them the tip.

</article>

<article class="claim" data-status="done">

### Its replay tool validates an existing Bitcoin Core blocks folder without downloading anything, and without changing the folder.

The node program itself does not read a Bitcoin Core folder yet.

**How it was checked.** The runs from block files read Bitcoin Core's folder directly. Every one of its 11,756 files had the same `SHA-256` hash before and after each run.

</article>

<article class="claim" data-status="done">

### It passes every case in Bitcoin Core's consensus test vectors, with none skipped.

**How it was checked.** The tests run Bitcoin Core's `script_tests.json`, `tx_valid.json`, `tx_invalid.json` and `sighash.json`, the `BIP 341` Taproot vectors, and the Taproot script-path corpus `script_assets_test.json`, each pinned to a known version. They print each file's case count beside its pass count, and the two are equal for every file.

</article>

<article class="claim" data-status="done">

### Compared with Bitcoin Core's own validation library, it has never given a different verdict on a transaction or a script.

**How it was checked.** Differential tests give the same inputs to Echo and to `libbitcoinkernel`, Bitcoin Core's validation library, built from a pinned Core release and linked into the test tools only, never into the node. When parsing, both must accept or reject the same inputs and compute the same transaction IDs. When running scripts, both must reach the same verdict. The script fuzzer includes validly signed cases as well as random ones, and reports how many accepting cases it reached for each opcode and signature type. Each run of the checks puts the same 3,108,914 cases to both: transactions, blocks, headers, scripts and signature hashes, most of them transactions and blocks damaged in one place. The two give the same answer on every one.

</article>

<article class="claim" data-status="done">

### Every answer Bitcoin Core can give to a block is triggered by a test block, and Echo agrees.

**How it was checked.** Bitcoin Core's own test suite builds sequences of valid and invalid blocks on a test chain. Those sequences are recorded once and replayed into Echo. Echo's answer and its chain tip are compared with Core's after every block, and its set of coins after each new tip. Bitcoin Core's code holds four more reasons for rejecting a block that no block can reach. They are named, with the argument for each.

</article>

<article class="claim" data-status="done">

### Undoing blocks restores the exact earlier set of coins.

When the network switches to a competing branch, a node has to undo blocks it already applied. A mistake here would leave coins that should not exist, or remove coins that should.

**How it was checked.** In the runs from block files, after each of the nineteen heights, up to 288 blocks were undone and the coins left were Bitcoin Core's for the lower height. The recorded block sequences include competing branches, one of them 1,088 blocks deep, which make Echo switch chains.

</article>

<article class="claim" data-status="done">

### After a killed process or a power cut, its store opens with the coins of a point it had saved, and never with any others.

**How it was checked.** On a simulated drive that loses what a real drive may lose with its power, a store is stopped at every call by which it changes the drive, started again, and compared coin by coin with a plain list held in memory. On a real drive, the operating system killed the store's process at those calls 12,000 times. In runs over the whole chain, processes were also killed and started again, and the coins still equalled Bitcoin Core's at the next height compared.

<p class="note"><strong>Not shown.</strong> No check cuts the power of a real drive, or can see whether a drive does what it is asked when told to save.</p>

</article>

<article class="claim" data-status="done">

### The store never loses a coin or brings back a spent one.

**How it was checked.** The store and a deliberately simple list held in memory are given the same blocks, made at random, and must agree on every coin after every save, restart, undo and crash. Blocks that spend a coin twice, or spend a coin that does not exist, are run through the real store across power cuts and restarts.

</article>

<article class="claim" data-status="done">

### A node that keeps its block files can delete its store of coins and rebuild it from them.

**How it was checked.** A store is built from block files, damaged, deleted and built again. The second store's files are the same as the first's, byte for byte.

</article>

<article class="claim" data-status="done">

### The tests notice when the code is wrong.

A test suite that passes no matter what proves nothing.

**How it was checked.** A list of 3,128 deliberate faults is applied to the source, one at a time: a dropped opcode, signature hashing given one spent amount where it needs all of them, limits off by one, and more. Every one makes a test fail, with Clang on macOS and with GCC on Linux.

</article>

<article class="claim" data-status="done">

### The consensus core is pure computation: no I/O, no memory allocation, no clock, no threads, and no global state.

Because of this, the core's verdict depends only on what it is given. The same block always gets the same verdict.

**How it was checked.** A scan of the compiled consensus code, with all it reaches in the signature library, permits calls outside itself only to functions that copy, compare or measure memory, to the compiler's stack guard, and to the stop taken if the library reports misuse. It finds no data that can be written to. The scan was shown to fail on a build that breaks the rule.

</article>

<article class="claim" data-status="done">

### Nothing the node's code can call signs or generates keys.

**How it was checked.** A scan of the compiled code, covering everything the consensus and signature code can call, finds no signing or key-generation functions. The scan was first run on a build that deliberately included signing, and it caught it. The same scan of the finished binary is made before the seal.

</article>

<article class="claim" data-status="done">

### `SHA-256`, `RIPEMD-160` and `SHA-1` are implemented in the tree and match their official test vectors.

Bitcoin uses all three: `SHA-256` throughout, `RIPEMD-160` in addresses and scripts, and `SHA-1` in one script opcode.

**How it was checked.** Unit tests run the NIST test vectors for `SHA-256` and `SHA-1` and the vectors published by `RIPEMD-160`'s authors.

</article>

<article class="claim" data-status="done">

### A block that arrives tampered with, or too early, is never held against the genuine block.

A peer can send a real block with its contents altered, or a block whose timestamp is too far ahead of the clock. Echo never remembers either as invalid, so the genuine block, or the same block sent again later, is still accepted.

**How it was checked.** Tests run the whole node against scripted peers. One sends a tampered copy followed by the genuine block. Another sends a block more than two hours early and sends it again later. Both genuine blocks are accepted.

</article>

<article class="claim" data-status="done">

### It holds its own against hostile peers.

**How it was checked.** Tests run the node as it is built, over real connections on one machine, against peers of their own. One offers the first 100,000 headers of Bitcoin's main chain, which carry far less work than a chain must show before Echo keeps its headers: Echo keeps none of them and leaves the peer. One offers a branch with more work that holds a block breaking a rule, while another has the valid chain: Echo ends on the valid chain. One withholds the blocks it was asked for and holds up the rest: two seconds later, Echo leaves it.

<p class="note"><strong>Not shown.</strong> No check has a peer flood the node with messages over a real connection, as fast as the connection allows.</p>

</article>

<article class="claim" data-status="done">

### Pruning is optional, and a pruned sync reached the same set of coins as Bitcoin Core.

A pruned node validates every block, like any other node, and then deletes its oldest block files to save disk space, keeping the newest blocks and the headers of every block.

**How it was checked.** The node took Bitcoin's whole main chain from a Bitcoin Core node on the same machine, with its pruning set to 550 MiB, the least Bitcoin Core allows. It was stopped eight times, the last at that Core node's tip, block 978,856. At each stop, every coin in its store was read and hashed, and the hash equalled Bitcoin Core's for the same height. It was killed once on the way, and went on from the last point it had saved. Its block files came to 786 MiB at the most: the setting is where deleting begins, not a hard limit, and the newest blocks, which it may still have to undo, are kept whatever the setting.

<p class="note"><strong>Not shown.</strong> No pruned node has taken the main chain from public peers, followed new blocks at the tip for days, or switched to a competing branch of the main chain.</p>

</article>

<article class="claim" data-status="done">

### It can show its work on any script, step by step.

**How it was checked.** Trace tests compare the stack at each step with known results. Verdicts are identical with tracing on and off.

</article>

<article class="claim" data-status="done">

### Its code names the Orange Paper's rule beside each consensus rule it enforces, where the paper states that rule.

The [Orange Paper](https://github.com/BTCDecoded/blvm-spec) is a written specification of Bitcoin's consensus rules, and gives each rule a name. Echo's code cites one named commit of the paper. Where the paper and the chain differ, Echo follows the chain, and a document in the source lists each difference.

No other result on this page rests on the paper. Each is measured against the chain and Bitcoin Core.

**How it was checked.** Since 6 December 2026, the command that runs every check also runs three against a copy of the paper. The paper's files are the ones the code cites, by their `SHA-256` hashes. Every rule the code names is in the paper's register of rules. Every rule in the register is named in the code, or listed in that document with the reason it is not, among them the rules not in force on Bitcoin's main network and those of relay rather than of blocks.

</article>

---

## Still to Be Shown

*Claims Echo intends to make before the first edition is sealed. None is made today.*

### The node

<ul data-status="waiting">
<li><strong>Relay policy and storage choices live in one plain settings file, and policy never affects which blocks are valid.</strong> Blocks containing transactions that the policy would refuse to relay must still validate.</li>
<li><strong>The node serves no interface of its own. Everything a GUI shows comes through one documented API, frozen with the edition.</strong> The API is defined by a contract file in the source, and a conformance test checks every message of a recorded session against it.</li>
<li><strong>Through that API it shows the verdict of each rule for any block.</strong></li>
<li><strong>It warns when it sees signs of rules it does not know.</strong> Tests send blocks that signal an unknown upgrade, and transactions that spend through each place Bitcoin's rules leave open for future soft forks. Each must raise a warning.</li>
<li><strong>Mining software can ask whether a proposed block is valid. Echo does not build blocks.</strong> Tests submit valid and invalid candidate blocks.</li>
<li><strong>Every rule of the Orange Paper that forbids something, among those active on Bitcoin's main network, has a test in which Echo refuses it.</strong> A check fails if one has none.</li>
</ul>

### Coming from Bitcoin Core

<ul data-status="waiting">
<li><strong>The GUI translates an existing <code>bitcoin.conf</code> into Echo's settings file, and lists anything it cannot carry over.</strong> Every option in Bitcoin Core's help output is either carried over, with a test showing the same effect, or shown on that list.</li>
<li><strong>Software written for Bitcoin Core's RPC interface works through an adapter shipped beside the node.</strong> Only tools on a published list are claimed, each run unmodified against Echo.</li>
</ul>

### The C

<ul data-status="waiting">
<li><strong>Tests and fuzzers find no undefined behavior, memory errors or uninitialized reads.</strong> Today the tests run under AddressSanitizer and UndefinedBehaviorSanitizer. Still to come: MemorySanitizer or Valgrind, and a fuzz target for every parser that reads from the network, the disk or the API.</li>
<li><strong>Parsers, arithmetic and the script stack are proven free of out-of-bounds access and integer overflow, within stated bounds.</strong> The proofs use CBMC, a bounded model checker. Each is listed with its bound, so you can judge what it covers.</li>
<li><strong>Verdicts are identical on every supported compiler and processor.</strong> The test vectors and fuzz corpus must give the same verdicts, and the same script traces, under GCC and Clang, on <code>x86-64</code> and <code>ARM64</code>, with and without optimization.</li>
</ul>

### The build

<ul data-status="waiting">
<li><strong>Nothing is fetched at build time.</strong> The build must succeed with the network off. The one vendored library, <code>libsecp256k1</code>, already hashes to the same value as its pinned upstream release.</li>
<li><strong>It builds with a <code>C11</code> compiler on macOS, Linux and Windows.</strong> Today it is built and tested on macOS and Linux. Windows is to come, with one full pruned sync.</li>
<li><strong>There is one binary per platform, and anyone can rebuild it and get the same file.</strong> The build is run twice in different directories, then by an independent reviewer on their own hardware. The hashes must match.</li>
<li><strong>Any published size or sync time is a measurement.</strong> A size is the output of one counting script. A time comes from a run log naming the hardware, the build and the date.</li>
</ul>

### Stewardship

<ul data-status="waiting">
<li><strong>An edition changes only to fix defects.</strong> When an edition is sealed, the <code>SHA-256</code> hash of its source is published. Every later change is a signed erratum: a minimal change to that source, with a test that fails before it and passes after.</li>
<li><strong>The signing keys are kept, and who holds them is published.</strong></li>
<li><strong>Before an edition is sealed, independent reviewers read its consensus core on their own hardware.</strong> Their names, their findings and the fixes that resulted are published.</li>
<li><strong>An edition can verify its era of Bitcoin's history for as long as a <code>C11</code> compiler exists.</strong> Tests compute the block subsidy at every halving through and beyond the 64th, run a test chain past the far-future height at which Bitcoin's check for duplicate transactions applies again, and run with clocks set past 2038 and near 2106.</li>
</ul>

---

## What Echo Does Not Claim

- **An edition does not enforce soft forks that activate after it is sealed.** It keeps following the chain, but it does not check the new rules. It may accept unconfirmed transactions that upgraded nodes reject, and it treats spends that use the new rules as spendable by anyone. For a short time it can accept a block that upgraded nodes reject: in July 2015, just after the `BIP 66` soft fork, nodes that had not upgraded [briefly accepted blocks](https://bitcoin.org/en/alert/2015-07-04-spv-mining) that upgraded nodes rejected.
- **It does not detect every soft fork.** A soft fork that only tightens existing rules leaves no sign a node can see.
- **It does not run past February 2106 unchanged.** Block timestamps are unsigned 32-bit counts of seconds and run out on 7 February 2106. Bitcoin's rules must change before then, and an edition sealed earlier does not follow that change.
- **It does not work without the chain.** It needs block files, or peers that still speak its peer-to-peer protocol.

An edition is fully sufficient while its rules are the network's rules. When new rules activate, run the successor.
