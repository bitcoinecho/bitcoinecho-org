# Questions

<p class="standfirst">Short answers. What has been shown, and what has not, is on <a href="/evidence">How It Is Checked</a></p>

---

<section class="standing">

## Can I run it today?

No. Bitcoin Echo is being built in private. Its source is not yet open, and there is nothing to download.

The source opens when the node is whole. The first edition is sealed after that, once independent reviewers have read it. Until the source is open, the results on [How It Is Checked](/evidence) are our own, and nobody else can rerun them.

</section>

<nav class="contents" aria-label="Contents">
<ol>
<li><a href="#can-i-run-it-today">Can I run it today?</a></li>
<li><a href="#what-does-finished-mean-what-is-an-edition">What does "finished" mean? What is an edition?</a></li>
<li><a href="#will-it-go-obsolete-what-happens-after-a-soft-fork">Will it go obsolete? What happens after a soft fork?</a></li>
<li><a href="#what-about-quantum-computers">What about quantum computers?</a></li>
<li><a href="#who-fixes-bugs-and-how-will-i-know-a-fix-is-genuine">Who fixes bugs, and how will I know a fix is genuine?</a></li>
<li><a href="#is-the-cryptography-home-made">Is the cryptography home-made?</a></li>
<li><a href="#was-it-written-by-ai-why-should-i-trust-it">Was it written by AI? Why should I trust it?</a></li>
<li><a href="#how-do-you-know-it-agrees-with-bitcoin-core">How do you know it agrees with Bitcoin Core?</a></li>
<li><a href="#what-is-the-orange-paper-and-what-is-echo-to-it">What is the Orange Paper, and what is Echo to it?</a></li>
<li><a href="#i-run-bitcoin-core-will-i-be-able-to-keep-my-blocks-and-my-settings">I run Bitcoin Core. Will I be able to keep my blocks and my settings?</a></li>
<li><a href="#does-it-have-a-wallet-will-my-wallet-or-lightning-node-be-able-to-use-it">Does it have a wallet? Will my wallet or Lightning node be able to use it?</a></li>
<li><a href="#can-i-mine-with-it">Can I mine with it?</a></li>
<li><a href="#how-is-it-different-from-bitcoin-core">How is it different from Bitcoin Core?</a></li>
<li><a href="#why-c">Why C?</a></li>
<li><a href="#what-are-its-limits">What are its limits?</a></li>
</ol>
</nav>

## What does "finished" mean? What is an edition?

An edition of Bitcoin Echo enforces the consensus rules active on Bitcoin's main network on the day it is sealed. After that it gets no new features. It changes only to fix defects, and each fix is a signed erratum: the smallest change that corrects the defect, with a test that fails before it and passes after.

An edition's version number counts only fixes. `1.0.0` is the first edition as sealed, and `1.0.3` is that edition with its third erratum. The first number is the edition. The middle number stays at zero, and if it ever moves, the erratum that moves it will say why. The number is a name: what identifies an edition is the `SHA-256` hash of its sealed source. When Bitcoin adopts new rules, a new edition is built, verified and sealed. Old editions aren't deprecated. They're finished.

No edition is sealed yet. The first is being built.

The idea is old. Donald Knuth asked that his typesetting program, TeX, be treated as a fixed point, and that anyone extending it use another name. The C language standard is published in editions too: `C11`, then `C17`.

## Will it go obsolete? What happens after a soft fork?

An edition does not stop working when Bitcoin adds a rule. Bitcoin adds rules by soft fork, and a soft fork only adds restrictions: every block valid under the new rules is also valid under the old ones. So a sealed edition keeps following the same chain as upgraded nodes.

What it loses is the new rule itself:

- It does not check rules added after it.
- It may accept unconfirmed transactions that upgraded nodes reject.
- It treats spends that use the new rules as spendable by anyone, because it cannot check them.
- For a short time it can accept a block that upgraded nodes reject. In July 2015, just after the `BIP 66` soft fork, nodes that had not upgraded [briefly accepted blocks](https://bitcoin.org/en/alert/2015-07-04-spv-mining) that upgraded nodes rejected.

Echo is designed to warn when it sees signs of rules it does not know: miners signaling an unknown upgrade, or spends through the parts of Bitcoin's rules reserved for future upgrades. A soft fork that only tightens existing rules leaves no such sign.

An edition is fully sufficient while its rules are the network's rules. When new rules activate, run the successor.

## What about quantum computers?

Bitcoin's signatures rely on elliptic-curve cryptography, which a large enough quantum computer could break. That is a property of Bitcoin, not of any one node: a node cannot be more secure than the rules it enforces.

Protecting coins against that would take new consensus rules. Echo enforces Bitcoin's rules as they are, and does not get ahead of them.

## Who fixes bugs, and how will I know a fix is genuine?

Defects in a sealed edition are fixed by errata. Each erratum is the smallest change that fixes the defect, with a test that fails before it and passes after, and each is signed. The signing keys are kept, not published, because a published key would let anyone sign a false fix. The people who hold the keys will be named, with each key's fingerprint.

A defect is one of three things. Echo rejects something Bitcoin accepts, or accepts something Bitcoin rejects. A flaw lets a peer, a file or a caller of the API corrupt the node, stop it, or run code in it. Or a supported operating system changes so that the edition no longer builds or runs.

Slow sync is not a defect, and neither is a missing feature. New consensus rules never arrive as errata. They go into a new edition.

To check a fix, verify its signature against the named keys, and check that it names the sealed source you have by its hash.

## Is the cryptography home-made?

The signature checks are not. All elliptic-curve signature verification, both ECDSA and Schnorr, is done by `libsecp256k1`, the library Bitcoin Core uses. It is vendored identical to a pinned upstream release and used only to verify. Nothing the node's code can call signs or generates keys.

The hash functions, `SHA-256`, `RIPEMD-160` and `SHA-1`, are implemented in Echo's own source and checked against their official test vectors.

## Was it written by AI? Why should I trust it?

Echo is built with AI assistance. Trust in it does not rest on who, or what, wrote the code. It rests on checks: Bitcoin Core's consensus test vectors, differential tests against Core's own validation library, the whole chain validated and matched against Core's set of unspent coins, and a list of deliberate faults, each of which the tests must catch, to show the checks can fail.

Today those results are ours, and you cannot rerun them. We do not ask you to take them on faith for long: when the source opens, every check comes with the means to rerun it. Before an edition is sealed, independent reviewers read its consensus core, and their names, their findings and the resulting fixes are published.

## How do you know it agrees with Bitcoin Core?

It is measured against Core in several independent ways:

- **The whole chain.** At every height compared, the last of them the network's tip, the set of every unspent coin in Echo's store hashed to the same value Bitcoin Core reports.
- **Transactions and scripts.** Differential tests give the same inputs to Echo and to `libbitcoinkernel`, Core's own validation library, and compare the results.
- **Blocks.** Block sequences generated by Core's own test suite draw every answer Core can give to a block, and Echo's answer and chain tip are compared with Core's after every block.
- **Core's test vectors.** Echo passes every case, with none skipped.

See [Shown So Far](/evidence#shown-so-far).

## What is the Orange Paper, and what is Echo to it?

The [Orange Paper](https://github.com/BTCDecoded/blvm-spec) is a written specification of Bitcoin's consensus rules. It gives each rule a name, so the same rule can be pointed to in a document and in code.

Echo is allied with it and written against it. Beside each consensus rule it enforces, where the paper states that rule, Echo's code names the paper's rule, read at one named commit of the paper. A check confirms that every rule in the paper is named in the code or listed with the reason it is not.

Echo does not depend on it. Where the paper and the chain differ, Echo follows the chain and writes the difference down. Every other claim Echo makes is measured against the chain and Bitcoin Core, and stands without the paper.

As with everything on [How It Is Checked](/evidence), nobody outside the project can check this until the source opens.

## I run Bitcoin Core. Will I be able to keep my blocks and my settings?

That is the plan, and part of it exists. Echo's replay tool already validates an existing Bitcoin Core blocks folder in full, from genesis, without downloading the chain again and without changing the folder.

The rest is not built yet. The node itself is to read that folder. A separate GUI is to import it, and to translate your existing `bitcoin.conf` into Echo's settings file, listing any option it cannot carry over instead of dropping it silently.

Relay policy in Echo will live in one plain settings file, with every setting and its default documented. Whatever policy you choose, it will never change which blocks are valid.

## Does it have a wallet? Will my wallet or Lightning node be able to use it?

Echo has no wallet, and nothing the node's code can call signs or generates keys.

Software written for Bitcoin Core's RPC interface is to connect to Echo through an adapter shipped beside the node. The adapter is not built yet. When it is, a list of tools tested unmodified against Echo will be published with it, and only tools on that list will be claimed to work.

## Can I mine with it?

Echo does not build blocks or hand out block templates, and will not. Mining software will be able to ask Echo whether a block it proposes is valid. Building the block is left to other software.

## How is it different from Bitcoin Core?

Bitcoin Core is actively developed and changes from release to release. Echo enforces the same consensus rules, and once an edition is sealed it changes only to fix defects. Echo relies on Core's work: its agreement with Bitcoin is measured against Core at every step.

Other differences:

- Echo validates every block's scripts by default. Bitcoin Core, by default, skips script checks for blocks buried beneath a block hash built into each release (assume-valid).
- Echo has no wallet.
- The node has no interface of its own. A separate GUI, and any other software, will talk to it through one documented API.
- Echo speaks only the original, unencrypted peer-to-peer protocol. The encrypted one, `BIP 324`, needs secret-key operations, which Echo does not contain.
- The first edition runs on mainnet and on a private regression-test chain. It does not support testnet or signet.

## Why C?

The `C11` standard is fixed: once published, it does not change, and later standards are separate editions. Compilers for it exist for nearly every computer. In C, what you read is close to what runs, with no hidden constructors, exceptions or garbage collector.

C's dangers are real, so Echo answers them with checks rather than care. Today its tests run under sanitizers that stop at the first memory error or undefined behavior, and they are run with Clang on macOS and with GCC on Linux. Before the first edition is sealed, bounded proofs are to cover the parsers, arithmetic and script stack, and the test vectors must give identical verdicts under GCC and Clang, on `x86-64` and `ARM64`.

## What are its limits?

- An edition does not enforce soft forks that activate after it is sealed, and a soft fork that only tightens existing rules leaves no sign it can detect.
- Block timestamps run out on 7 February 2106. Bitcoin's rules must change before then, and an earlier edition does not follow that change.
- It needs block files, or peers that still speak its peer-to-peer protocol.
- Its proofs will be bounded: each covers inputs up to a stated size.
- A pruned node will not be able to rebuild its store from block files. If it finds corruption, it will sync again.

The full list is under [What Echo Does Not Claim](/evidence#what-echo-does-not-claim).
