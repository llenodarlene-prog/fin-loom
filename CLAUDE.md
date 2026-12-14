# CLAUDE.md: Fin Loom

This is the source-of-truth repository for Fin Loom. Implement approved work without inventing brand facts, content evidence, publication dates, authors, or deployment credentials.

## Authority order

1. The current task packet.
2. The Portfolio Content Publishing Standards and the master, research, keyword, and drafting guidelines linked in `docs/GUIDELINES.md`.
3. `data/tracker-provenance.json` and tracker-derived files in `data/`.
4. `data/site.json`, `data/navigation.json`, and `data/site-architecture.json`.
5. Approved sources recorded in each content research record and `data/claims.json`.
6. Repository implementation docs.

If sources conflict, stop and report the exact conflict. The tracker controls title, primary keyword, cluster, status, URL slug, launch links, silo, SEO title, and meta description.

## Required sequence

1. Inspect the tracker record and status. Do not draft `Hold / SERP Review` or `Backlog` items without approval.
2. Confirm the exact URL, keyword, content type, evidence plan, silo role, and approved link targets.
3. Create a `feature/*` branch. Never push directly to `staging` or `main`.
4. Research before drafting. Complete every field in `docs/RESEARCH-RECORD.md`, including Ubersuggest retrievals (the required SEO platform; preserve historical Ahrefs data with its original attribution, but do not require new Ahrefs access), five competitor maps, statistics methodology, content gaps, value-add, and section-level evidence planning.
5. Use `npm run new:content -- <article|blog> <1-10>` for launch content. Do not hand-invent paths.
6. Keep `draft: true` until evidence, links, metadata, dates, images, disclosures, and all checks are complete.
7. Run `npm run verify`; do not weaken a failing check.
8. Review generated drift with `git diff --exit-code` after a clean build.
9. Open a PR into `staging`. Production requires human approval.

## Owner-supplied posts: final AI QA and fact-check layer

When the owner supplies blogs or articles, treat them as researched and fact-checked by the owner, then always run one more independent QA and fact-check layer before anything is scheduled or pushed (owner rule, 2026-10-20). Never skip it because the owner already checked. Follow `docs/CONTENT-WORKFLOW.md` ("Final QA layer for owner-supplied posts"): re-verify every figure, price, date, quote and product claim against the primary source; remove or correct anything that cannot be confirmed; check the editorial, link, schema and compliance rules; and report every change and every unverifiable claim to the owner before sign-off. The owner gives the final approval. Every draft and QA pass also follows `docs/EDITORIAL-QA-SOP.md` (owner rule, 2026-10-21): direct answers, title promise, verified evidence, added reader value, the three-part link test, and a PASS / REVISE / HOLD status. Do not send the owner the QA summary unless asked.

## Editorial rules

- Publishable pieces are 2,000–2,500 words; never exceed 2,600 without approval.
- Use the exact primary keyword in SEO title, meta description, H1, slug, introduction, and body. Use eight exact occurrences when the project rule applies.
- Articles place `Key Statistics and Data` immediately after the introduction. Blogs place `Key Takeaways` there and use `Frequently Asked Questions` before Resources.
- `Key Takeaways` and `Frequently Asked Questions` never have an introduction: the first bullet or the first question comes directly after the heading (owner rule, 2026-10-12, enforced by `npm run check:content`).
- Every H3 section outside the FAQ carries at least 40 words of real content, with no padding or invented claims (owner rule, 2026-10-12, enforced by `npm run check:content`).
- Internal links follow the hub-and-spoke silo SOP in `docs/SEO-AEO-GEO-SOP.md` (owner rule, 2026-10-18, enforced by `npm run check:silo`): every spoke links in its body to its silo pillar, every pillar links to each live spoke, spokes carry 2 to 3 post links (contextual calculator links are exempt from this cap, owner rule 2026-12-09), and every live post receives body links from at least 2 other posts. Category hubs, menus, and Resources do not count. When a spoke publishes, add the pillar's link to it in the same release.
- Use every approved launch target naturally and no unrelated launch-set links. Avoid mechanical anchors such as “click here,” “learn more,” “our guide,” “our page,” or “deep dive.”
- Use two or three reputable external links contextually before Resources. Put additional approved sources in Resources. Every cited URL must match a verified research source; Resources never substitutes for body citations.
- Preserve the real evidence year. Label estimates, forecasts, calculations, partial-year data, and sponsored studies.
- Never fabricate anecdotes, experience, testimonials, results, authors, credentials, contacts, prices, statistics, dates, sources, or financial claims.
- Fin Loom is an informational financial publication, not a financial adviser. Never write a recommendation to buy, sell, or hold any asset, never promise or imply a return, and keep the approved disclaimer on every page. Label forecasts, estimates, and illustrative calculations as such.
- The fifteen owner-supplied articles in `FinLoom Files/03 Blogs` are Fin Loom blog posts recorded in `data/supplementary-content-plan.json`. They pass the same checks as tracker items; see `docs/SOURCE-OF-TRUTH.md`.
- No em dashes. Target clear Grade 8–9 prose, short paragraphs, active voice, and varied sentence rhythm.
- High- and medium-severity repository AI kill-list entries are enforced. If a flagged term is technically necessary, add the exact term to the semicolon-separated `ai_exceptions` field and explain it in `ai_exception_reason`.

## Technical and deployment rules

- Canonical URL and `og:url` must exactly equal the production URL plus approved slug.
- Published articles require truthful `published` and `modified` ISO dates, Article schema, and a verified author. The `published` date is always the day the post goes live (its scheduled date); listings and bylines show that date. If a post is rescheduled, move `published` to the new go-live day and set `modified` to the same day or later (owner rule, 2026-12-14, enforced by the build).
- Every informative image requires a tracked asset, local file, dimensions, rights status, and useful alt text.
- Articles and blogs that list, review, compare, or highlight a tool, app, or platform include a real screenshot of each product covered, with a caption naming the product and capture date (owner rule, 2026-11-01). Follow `docs/CONTENT-WORKFLOW.md` ("Tool and app screenshots"): real public screens or owner-supplied captures only, no personal data, no bypassing logins or bot protection, and every screenshot registered in `data/assets.json`.
- Never commit secrets or generate SSH host keys dynamically. Use the pinned `SSH_KNOWN_HOSTS` environment secret.
- Do not edit `dist/`; it is deterministic output. Do not deploy around staging, checks, or production approval.
- Staging is always `noindex`: the page meta tag, the `X-Robots-Tag` header, and the staging target check all enforce it. Do not touch production; it deploys only from `main` after human approval.
- Production requires every structured approval in `data/release.json` and its `launch_policy`: every required core, navigation, category, and legal page complete; approved disclaimer wording, brand clearance, and brand files; valid production links and metadata; and at least `minimum_published_blogs` (currently 1) fully researched, fact-checked, published blog. The 20-item tracker plan is the editorial backlog, not a launch requirement; drafts stay out of production HTML, listings, sitemap, RSS, structured data, and internal links. After launch, publish one completed article or blog per day; every published item must pass all research, citation, content, SEO, and AI-language checks or the production deploy fails. Never replace approvals with prose edits or booleans alone.

## Completion report

Return: outcome; branch/commit; files and URLs changed; tracker record; research/evidence; checks and results; staging review; unresolved items; rollback ref; PR link.
