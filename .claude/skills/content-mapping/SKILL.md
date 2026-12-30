---
name: content-mapping
description: Owner's 2027 content mapping, content gap analysis and research authority process for Fin Loom (and sister publications Stack Row, Verdict Point, Wellness Signal). Use before proposing, approving or drafting any new topic, before a topic plan or content calendar, and whenever the owner asks for content mapping, gap analysis, cannibalization checks, research briefs or a topical authority plan.
---

# Content Mapping, Gap Analysis and Research Authority (owner SOP, 2026-12-30)

Goal: be the publication with the most useful, verifiable information for the questions our audience asks, not the one with the most articles. Do not treat this as generating keyword-targeted blogs.

Scope: Fin Loom (finloom.org) categories Money & Banking, Investing, Markets & Stocks, Fintech, Payments, Crypto & Digital Assets. Commercial priorities: fintech, payment infrastructure, financial software. Every live category must appear in the plan. Sister publications (Stack Row, Verdict Point, Wellness Signal) follow the same process in their own repositories; Arizona Direct is excluded. Verify categories against live navigation and `data/navigation.json`.

Repository rules (CLAUDE.md, AGENTS.md, SEARCH-PUBLISHING-SOP.md, EDITORIAL-QA-SOP.md, owner memory) stay in force and win where stricter (for example the 2,500-word Fin Loom minimum over this SOP's 1,500).

## Phase 1: Audit the existing inventory

Read the repo instructions, the latest January 2027 plans and existing keyword research. Crawl the live sitemap, category pages and all posts, including scheduled and draft ones. Reconcile with GSC, GA4, Ubersuggest and Ahrefs where authorized.

Per URL record: category, cluster, title, canonical URL, published/modified dates; primary and secondary keywords, intent, audience, decision supported; format, coverage depth, internal links, parent hub, supporting pages; index status, clicks, impressions, ranking queries, AI visibility, referrals; source quality, outdated stats, missing entities and questions, unique contribution; paid placements or contractual obligations to preserve.

Classify each URL: KEEP, REFRESH, EXPAND, CONSOLIDATE, TECHNICAL FIX or HOLD. Protect cited and ranked URLs. Never create duplicates or change canonicals to chase alternate wording.

## Phase 2: Keyword, entity and intent research

Start from existing Ubersuggest research (10,543 suggestions gathered), then refresh with Ahrefs, Semrush and GSC as available. Per category: map seeds into topic families and subtopics; record US volume, difficulty, CPC, traffic potential with tool, market, date and units kept separate; review SERPs, People Also Ask, related searches, Reddit, forums, product docs and buyer discussions; research complex questions in ChatGPT, Gemini, Perplexity, AI Overviews and AI Mode with repeatable, documented tests; cover the full decision journey (education, troubleshooting, comparisons, pricing, implementation, alternatives, purchase evaluation); identify entities, products, regulations, relationships and trends.

High CPC is not a confirmed advertiser budget or AI demand. Never invent AI prompt volumes. Low-volume specific questions can be valuable.

## Phase 3: Competitor and information gap analysis

For every priority topic review at least five organic competitors plus the sources actually cited in AI answers. Find: topics they cover that we do not; our thin or outdated pages; questions they avoid; inaccurate or unverified statistics; missing pricing, limitations, use cases, examples; gaps in decision criteria, methodology, tables, downloads; chances for better data or original analysis. Record competitor URLs, evidence, what is missing and exactly how our page will be more useful. Do not copy structures or conclusions.

Separate keyword gaps (missing search opportunity) from information gaps (readers cannot find a satisfactory answer). Prioritize information gaps.

## Phase 4: Original information assets (most important)

Each major cluster needs an original asset that gives others a reason to cite us. Fin Loom examples: fintech fee index, payment processing cost comparisons, SEC filing and company financial datasets, ETF expense and holdings comparisons, financial platform feature and pricing database. These are proposals until demand, data availability and maintenance are validated.

Per flagship asset define: research question, original contribution, source universe, methodology, sample, inclusion and exclusion criteria, data fields, units, measurement period, limitations, update frequency. Fin Loom primary sources first: SEC EDGAR, Federal Reserve, BLS, FDIC, CFPB, issuer disclosures, exchange data, official fee schedules. Extract data into structured datasets, reconcile conflicts and explain differences. Publish a human-readable methodology and source notes; propose a CSV or calculator when useful. Never fabricate surveys, quotes, tests, screenshots or statistics.

## Phase 5: Topical cluster map

Pillar or research hub → topic guides → comparisons and alternatives → specific decision questions → FAQs and supporting resources. A reader entering anywhere finds the next answer without returning to Google. Per cluster identify the flagship page or hub, educational support, commercial comparisons (best X, X vs Y, alternatives, cost), complex questions and scenarios, statistics/benchmarks/calculators/templates/research, and internal links and entities. One canonical page covers closely related questions; no pages for minor variants with the same intent.

## Phase 6: Score and queue

Score each topic out of 100: information gap and original contribution 25; topical relevance and cluster strength 20; verified demand and intent 15; observed AI visibility and source opportunity 15; commercial relevance and audience fit 15; feasibility, sources and update capacity 10. Explain the evidence; leave missing inputs unscored.

Queues: (1) refreshes and quick wins, (2) new articles completing clusters, (3) commercial comparison guides, (4) flagship research, datasets, tools. Mix hypothesis per 100: 25 comparisons/alternatives, 20 original research, 20 complex questions, 15 practical guides, 10 tools/templates, 10 workflow evaluations. Adjust by evidence, not quotas.

## Required research brief for every priority article (before drafting)

- H1, title tag, URL, category, cluster.
- Primary and related keywords, intent, documented AI questions.
- Target reader, exact problem, expected decision.
- URL overlap check and cannibalization conclusion.
- Five competitor/source reviews with specific evidence gaps.
- Unique contribution and why someone would reference the page.
- H2/H3 outline, direct answer and evidence required per section.
- Claim ledger: claim, source URL, exact section, data year, retrieval date, limitations, verification status.
- Tables, statistics, original graphics, real screenshot needs, worked examples.
- At least 12 distinct researched FAQs (January 2027 articles), accordion format.
- Internal links, planned citations, schema, hub cross-links.
- Editorial review and refresh schedule.

## Technical discoverability

Audit crawlability, sitemap, canonicals, navigation, rendered content, mobile, schema, breadcrumbs, index status, author transparency. Answers, tables and evidence go in crawlable HTML; each substantial section has a subject, direct answer, conditions, units, source and limitations. Re-check each URL against the live inventory immediately before commissioning. Preserve sponsored disclosures. Never imply testing we did not do.

## Measurement and 90-day roadmap

Baselines before editing: GSC web clicks, impressions, top pages and queries, CTR, position; GSC AI-feature metrics as a subset of Web; Ahrefs AI response URL matches, cited URLs and brand mentions kept separate; GA4 organic, AI referrals, reader actions; backlinks, editorial references and partnership inquiries separately. Run a fixed set of unbranded buyer questions across selected AI platforms; save responses, cited URLs, dates. No promised rankings or citations.

90-day roadmap from January 2027: reconcile scheduled work first; dates, dependencies, research effort, refresh cadence, five buffer topics; review at 7 and 28 days.

## Deliverables

One master tracker plus a Markdown brief per publication. Tracker tabs: existing inventory; category and cluster map; keyword and intent research; organic and AI competitor research; information gap matrix; original research and asset backlog; optimization queue; new article backlog; cannibalization and internal linking map; 90-day roadmap; source and claim ledger; search and AI visibility measurement. Include the top 10 opportunities per publication with justification, a flagship asset shortlist and undercovered categories. Keep private analytics, contracts and prospect data out of this public repo.

Completion: every live category mapped; every topic has an overlap check, reader purpose and original contribution; all material claims sourced; every priority topic has a brief. Missing analytics, inaccessible sources or unsupported claims are marked HOLD.

**Deliver the research plan and proposed titles to the owner for review before drafting, restructuring or publishing new content.**
