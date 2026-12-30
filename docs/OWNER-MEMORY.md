# Owner Memory: Standing Rules and Decisions

This file is the project memory for Fin Loom. Claude Code loads it at the start of every session through `CLAUDE.md`. Add a dated line whenever the owner sets a rule or makes a lasting decision. Keep it to editorial and workflow decisions only: no contracts, fees, prospect data, analytics exports or other private records, because this repository is public.

How to add a memory: tell Claude "remember this" (or similar) and it adds a dated entry under the right heading, then commits it on a feature branch with the next PR.

## Release workflow

- Feature branch, then PR into `staging`, then a release PR from `staging` into `main`.
- "Merge" or "merge to staging" means merge into staging only.
- Merge to `main` (production) only when the owner says "push to live", "push to main", "publish" or "merge and publish".
- Hosting SSH timeouts on deploy are host-side; one re-run of the failed job is allowed.

## Writing rules

- No buy, sell or hold advice. Label estimates, forecasts and illustrative examples.
- No em dashes.
- Never use the word "matter" in any form. "actually" and "crucial" are on the kill list.
- Never fabricate. Remove anything unverifiable and tell the owner.
- Run the final AI QA and fact-check layer on every owner-supplied post.
- At least two contextual external links per post, with no upper limit (2026-12-21).
- In a listicle or comparison, link every listed item to its official page in the body (2026-12-21).
- Calculator links are exempt from the 3-post-link spoke cap (2026-12-09).
- The `published` date is the go-live day (2026-12-14).

## Images and screenshots

- Real public screens or owner-supplied captures only. No bypassing logins, bot checks or cookie walls by clicking through terms.
- Product posts need a real screenshot of each product, registered in `data/assets.json`, with a caption naming the product and capture date.
- Owner-supplied vendor product images (for example demo app screens) may be used as illustrations, captioned as sample data. Never quote rates, balances or figures shown in them as data.
- Featured images are normally supplied by the owner (AI-generated editorial images are acceptable when the owner supplies them).

## Facts about the owner and site

- Contact email for the site: finloom53@gmail.com.
- Darlene Lleno is the owner's maiden name; the Muck Rack link stays.
- Author byline: Darlene Aberin.

## Decisions log

- 2026-12-30: Content mapping and gap analysis follow the owner's 2027 research authority SOP, saved as the `content-mapping` skill (`.claude/skills/content-mapping/SKILL.md`). Every new topic needs a full research brief (overlap check, five competitor reviews, information gaps, claim ledger, 12+ FAQs), and the plan and titles go to the owner for review before drafting.

- 2026-12-30: Owner approved the Fin Loom 2027 content map as proposed: top 10 (fintech fee index and transfer apps, processing cost benchmarks, savings rate benchmark, Roth IRA ETFs refresh, margin call, small business bank accounts, Roth conversion, inflation pair, Big Tech SEC dataset, wire cluster), eight research assets and the January to March roadmap. The plan and tracker hold Search Console data, so they stay outside the repo.
- 2026-12-21: No separate stock-data-discrepancies page. Website-wide FAQ accordion rolls out in batches.
- 2026-12-26: FAQ pages built to at least 12 sourced questions per topic.
- 2026-12-28: Fee report switched from Wise vs Revolut to Wise vs Remitly. Exchange rates change, so the report compares published fees, uses owner-supplied app images as illustrations, and tells readers to check the live rate in each app.
- 2026-12-28: New blogs pause. Optimize existing posts and pages first, using the validated editorial brief and Search Console data. New blog topics move to February 2027; January 2027 is reserved for the owner's "in 2027" posts.
- 2026-12-28: The validated brief's 170 new-keyword candidates are paused. The owner is writing the January 2027 posts; Claude works through the remaining existing-content optimization briefs meanwhile.
- 2026-12-28: January 2027 posts (31 owner drafts) are scheduled two per day. Claude rewrites each draft until it passes every check; none publish until they pass.
- 2026-12-28: January 2027 posts may use FAQ answers of 40 words or more (plan record field faq_answer_words: [40, 120]); older supplementary posts keep the 20 to 30 word rule.
- 2026-12-28: URLs drop the year (for example /money-banking/estate-and-gift-tax-limits/, not /2027-estate-and-gift-tax-limits/). The year stays in the SEO title, H1, description, schema, llms.txt and on-page copy, so the URL can be refreshed each year.
- 2026-12-28: Where a new draft overlaps an existing page, Claude checks each one and decides: keep it separate if the reader decision is distinct, otherwise fold the new material into the existing page.
- 2026-12-28: The brief's FL-O089 (SCHD vs VYM title pointing to the boat loan calculator) is on hold until the owner confirms the target.
- 2026-12-29: January 2027 set finished at 25 posts (January 1 to 13). Folded under the overlap rule: inflation outlook (covered by the 2027 interest rate forecast), instant payments (added as a dated update to FedNow vs RTP) and real-world asset tokenization (keyword added to tokenized treasury funds). Banking-as-a-service risk was folded earlier; crypto regulation and open banking stay on hold.
- 2026-12-29: Owner asked Claude to fill the open January slots. Added 2027 FSA limits (January 13), 2027 SIMPLE IRA contribution limits and earned income credit 2027 (January 14), all built on IRS primary sources. January now has 28 posts, two per day from January 1 to 14.
- 2026-12-30: Owner approved the remaining 12 MCP calculators; the MCP server now runs all 88 website calculators (server version 1.1.0).
- 2026-12-30: FAQ accordion rolled out to every post with an FAQ section: batch 2 Markets & Stocks, batch 3 Investing, batch 4 Money & Banking, batch 5 Payments, Crypto and Fintech. New posts with an FAQ should be added to data/faq-accordion.json.
- 2026-12-30: Owner supplied Yahoo Finance and Stock Analysis app showcase images; used in the stock analysis apps guide as illustrations captioned as sample data.
- 2026-12-30: Owner supplied 13 replacement featured images; all January 2027 posts now have their own images (the cropped and borrowed ones were removed).
- 2026-12-29: Third-party captures marked "not a publication licence" (ETFGI, OECD, Stripe, iShares, KPMG, Chime) are used only to check figures. ICE data via FRED is never republished without ICE's written permission.

## Open items waiting on the owner

- In Search Console, request indexing for the bare URLs of /money-banking/inflation-rate-by-year/ and /markets-stocks/stock-market-return-by-year/ (still reported under www).
