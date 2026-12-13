# Why Bitcoin Echo Freezes

<p class="standfirst">A Manifesto for Finished Software</p>

---

Bitcoin's rules barely move.

Oh, the software does. Thousands of commits. Dependencies updated, APIs refactored, optimizations applied. The code churns like a living thing, because that's what living things do.

But the rules? What makes a block valid, what makes a transaction real, what makes the chain true? Since a pseudonymous programmer sent an email to a cryptography mailing list in 2008, they have changed rarely, and for more than a decade always by soft fork, which only adds restrictions. The last such change, Taproot, activated in November 2021.

The rules are stable. The software is not.

We believe this is a problem.

---

## The Case for Finished Software

Bitcoin asks us to trust mathematics, not institutions. To verify, not believe. To run our own nodes and check the chain ourselves.

But what good is verification if the verifier changes every six months?

Every update is a risk. Every refactor is a chance for divergence. Every new dependency is a bet that strangers will keep maintaining compatible software. We trust the rules because they rarely change. We trust the software even though it never stops changing.

What if we built software the way Bitcoin builds its chain? A block, once buried, is final. New blocks are added; old ones are never rewritten.

---

## What We're Building

Bitcoin Echo is a Bitcoin full node written to be finished. The first edition is being built now, and no edition is sealed yet. What follows is what an edition is built to be.

Each edition enforces exactly the consensus rules in force when it is sealed, and then never changes except to fix defects. Bitcoin upgrades by soft fork, which only ever adds restrictions, so a sealed edition keeps following the same chain; it simply doesn't enforce rules added after it. When the network adopts new rules, a new edition is built, verified, and sealed. Old editions aren't deprecated. They're finished.

No roadmap. No feature releases. The version number counts only fixes: `1.0.0` is the sealed first edition, and `1.0.3` is that edition with its third erratum. A sealed edition is finished the way a printed edition of a book is finished. Errors are corrected in an errata list, and a revised text is a new edition.

Not because no improvement is possible, but because the work has boundaries, and the edition has reached them.

---

## How We're Building It

**`C11`.** Not because it's the best language, but because we expect it to outlast us. The standard is fixed once published, and compilers for it exist for nearly every computer. C's hazards are real, so we answer them with checks rather than care. The tests run under sanitizers that stop at the first memory error or undefined behavior. Before an edition is sealed, bounded proofs must cover the parsers, arithmetic and script stack, and every supported compiler and processor must give identical verdicts.

**One vendored library.** Every library is a liability. Every package manager is a bet on someone else's decisions. So Echo makes exactly one such bet: `libsecp256k1`, the signature library Bitcoin Core uses, kept identical to a pinned upstream release and used only to verify. The hash functions are in Echo's own source and match their official test vectors. The build is designed to fetch nothing. There is no `npm install`.

**Consensus separated from platform.** The core validation logic is pure computation: no I/O, no memory allocation, no clock, no threads, no global state. Bytes in, verdict out. It can be tested in isolation, and the same block always gets the same verdict. Only the platform layer touches sockets, threads, time or files. Operating systems change. The consensus core does not.

**Checked, not trusted.** Small, plain code is easier to read, and we write it that way: no abstraction for its own sake, no cleverness. But reading is not evidence. Every claim Echo makes is paired with a check, and a list of deliberate faults shows the tests catch real mistakes. When the source opens, the checks open with it, so that anyone can rerun them. Before an edition is sealed, independent reviewers read its consensus core, and their findings are published.

---

## What We're Not Building

We are not building a wallet. We are not building a block explorer. We are not building an extensible platform or a plugin architecture. Echo does not build blocks either; it checks them.

We are not competing with Bitcoin Core. Core is a living project, actively developed, continuously improved. It serves a vital role, and Echo measures itself against Core at every step.

We are building something else: a verifier that stays put. An edition is meant to verify its era of Bitcoin's history for as long as a `C11` compiler exists, without trusting that later developers made compatible choices. Its limits are stated beside that claim: it does not enforce soft forks that come after it, block timestamps run out in 2106, and it needs block files or peers that still speak its protocol.

---

## The Deeper Mission

Finishing software is the surface of this project. Underneath it is a conviction: no single team should decide what Bitcoin is.

Today, most of the nodes that verify the chain run one codebase, Bitcoin Core, and the people who maintain it decide what goes into the software most of the network runs. They have used that trust carefully. But a system built so that no one has to be trusted should not depend on any one team using it well, theirs or ours. "Don't trust, verify" has a natural next step: don't trust the verifier either.

We would like Echo to be one of many: dozens of independent implementations, even a hundred, each written separately and checked against the chain, against each other, and against a written specification anyone can read. With that many, a change to the rules would have to win over many independent teams, and the people who run their software, before most of the network enforced it. When the implementations agree, the agreement is evidence. When they disagree, one of them has a bug, and finding it is the point.

That specification exists. The [Orange Paper](https://github.com/BTCDecoded/blvm-spec) writes Bitcoin's consensus rules down one by one and gives each a name. Echo is written against it: beside each consensus rule it enforces, where the paper states that rule, Echo's code names the paper's rule. Where the paper and the chain disagree, the chain decides, and the difference is written down. Echo is allied with the paper, not dependent on it.

In 2018, Bitcoin Core fixed a bug that could have let a miner create bitcoin from nothing ([`CVE-2018-17144`](https://bitcoincore.org/en/2018/09/20/notice/)). It was found and fixed before anyone used it on Bitcoin's main network. An independent node that rejected such a block would have made it visible the moment it was mined.

Echo ossifies by design: each edition is finished, and stays finished. Our hope is that Bitcoin's consensus can ossify the same way, not by anyone's decree, but because changing it would take agreement across many finished, independent implementations.

One limit, stated plainly. An edition cannot block a soft fork, and does not try to: it keeps following the chain without enforcing rules added after it. But any block that loosens its rules is a block it rejects, whoever wrote the software that accepted it. Echo has no vote over Bitcoin's rules. It is a witness to them, and one that holds still.

---

## On Change

Some will ask: what happens when the rules change? What about future soft forks?

Immutability does not oppose change. It means the past does not change. New values may accrete; old values remain valid.

The blockchain itself works this way. Block 100,000 is the same today as when it was mined. Yet new blocks arrive. The chain grows. The system evolves without modifying history.

Bitcoin Echo works the same way.

A soft fork only adds restrictions. Every block valid under the new rules is valid under the old ones, so a sealed edition keeps following the same chain after a soft fork. What it loses is the new rule. It doesn't check it, it may accept unconfirmed transactions that upgraded nodes reject, and it treats spends that use the new rules as spendable by anyone. It is designed to warn when it sees signs of rules it does not know, though a fork that only tightens existing rules leaves none.

An edition is fully sufficient while its rules are the network's rules. When new rules activate, run the successor.

### What We Freeze

Each edition enforces the consensus rules active on Bitcoin's main network when it is sealed. Today that is every soft fork through Taproot, which activated in November 2021, among them `P2SH`, the block height in the coinbase, strict signature encoding, CHECKLOCKTIMEVERIFY, CHECKSEQUENCEVERIFY, Segregated Witness and Taproot, with the full script language as those forks left it.

We are not claiming to preserve "the true Bitcoin" or "Satoshi's vision." Satoshi didn't know about Schnorr signatures or segregated witness. An edition enforces Bitcoin as it is when the edition is sealed.

Should the rules change again, a new edition is built, verified and sealed. Each edition enforces the rules of its time, and each validates all the history that came before it.

This is pragmatic ossification: we freeze *this edition* completely, while accepting that Bitcoin itself may continue to change.

We are not building for extensibility.

---

## Pragmatic Ossification

When we say an edition is sealed, we mean something specific.

**What is sealed:**
- Consensus rules and validation logic
- Feature set and capabilities
- Architectural design
- The API, which is frozen with the edition

**What can still change:**
- Consensus defects, where Echo accepts something Bitcoin rejects or rejects something Bitcoin accepts
- Security defects

Each fix is an erratum: the smallest change that corrects the defect, with a test that fails before it and passes after, signed with keys kept for that purpose.

**The numbering tells the story:**
The version number counts fixes and nothing else. `1.0.0` is the first edition as sealed, and `1.0.3` is the same edition with its third erratum. The first number is the edition, and it changes only when a new edition is sealed for new rules. The number is a name. What identifies an edition is the hash of its sealed source. Each erratum is a minimal fix, not an evolution. The consensus rules stay as they were sealed.

This is pragmatic ossification: a firm intention to stop, with a responsible way to fix defects. We keep fixing the software's mistakes; we don't evolve it.

---

## The Closing of Doors

Most projects seek contributors. They welcome pull requests, encourage extensions, publish roadmaps of future work.

A sealed edition does the opposite. It takes no features and no changes in behavior, and it has no roadmap. The only door left open is the one for defects.

Fixes come as signed errata. The signing keys are kept, because a published key would let anyone sign a false fix. The people who hold them will be named, so you know whose signature to expect, and every fix can be checked against the hash of the sealed source.

---

## Why This Matters

Bitcoin's promise is that you don't have to trust. You can verify.

But verification requires a verifier. And if the verifier is a moving target, rewritten release by release and dependent on libraries maintained by strangers, then each release asks for your trust again.

We want a verifier you can check once and rely on for as long as its rules are Bitcoin's rules.

We want software that holds still the way Bitcoin's rules hold still.

We want to build something and then be done, except for fixing what we got wrong. To leave behind an artifact that works not because we're maintaining it, but because we built it right, and showed our work.

---

## An Echo

An echo does not editorialize. It does not improve upon the original. It faithfully reproduces what was said.

And when the sound travels further than expected—further than the original speaker imagined—a new echo carries it forward. Faithful to the last, as the last was faithful to the first.

Echo adds nothing to Bitcoin's rules. It enforces them as they are, and keeps doing so.

Each edition is faithful to Bitcoin's rules as they stand when it is sealed. It doesn't claim to capture an eternal essence, only the rules of its era. When the rules change, the next edition carries them forward, faithful to its time as this one is to ours.

---

<div class="colophon">

**Bitcoin Echo**

*A Bitcoin full node written to be finished.*

bitcoinecho.org

</div>

---

*If this resonates with you, or if you think we have it wrong, we want to hear from you at [echo@bitcoinecho.org](mailto:echo@bitcoinecho.org). Developers. Reviewers. Critics. The work is hard, the scope is finite, and when an edition is done, it's done.*
