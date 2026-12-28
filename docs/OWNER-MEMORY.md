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

- 2026-12-21: No separate stock-data-discrepancies page. Website-wide FAQ accordion rolls out in batches.
- 2026-12-26: FAQ pages built to at least 12 sourced questions per topic.
- 2026-12-28: Fee report switched from Wise vs Revolut to Wise vs Remitly. Exchange rates change, so the report compares published fees, uses owner-supplied app images as illustrations, and tells readers to check the live rate in each app.
- 2026-12-28: New blogs pause. Optimize existing posts and pages first, using the validated editorial brief and Search Console data. New blog topics move to February 2027; January 2027 is reserved for the owner's "in 2027" posts.
- 2026-12-28: The validated brief's 170 new-keyword candidates are paused. The owner is writing the January 2027 posts; Claude works through the remaining existing-content optimization briefs meanwhile.
- 2026-12-28: The brief's FL-O089 (SCHD vs VYM title pointing to the boat loan calculator) is on hold until the owner confirms the target.

## Open items waiting on the owner

- Phone-app screenshots: Yahoo Finance and Stock Analysis MSFT income statements.
- Go-ahead for the remaining 12 MCP calculators.
- Next FAQ accordion batch.
- In Search Console, request indexing for the bare URLs of /money-banking/inflation-rate-by-year/ and /markets-stocks/stock-market-return-by-year/ (still reported under www).
