# MCP Server Rollout Brief

How to add the read-only MCP server to another website, using Fin Loom as the template. Fin Loom's server went live on 2026-12-17 at `https://finloom.org/mcp`.

## What the site gets

One MCP endpoint per website (not one per page). AI assistants can connect to it and:

| Tool | What it does |
|---|---|
| `search_articles` | Searches every live post and page, including words in the article text |
| `get_article` | Returns one page's full text as Markdown, with URL, author and dates |
| `list_calculators` | Lists the site's tools with their URLs (skip if the site has none) |
| `run_calculator` | Runs calculators that have a PHP version and returns the results, with the site's disclaimer |

It also publishes the discovery files AI-readiness checkers look for:

- `/.well-known/mcp/server-card.json` and `/mcp/server-card`: the MCP Server Card (SEP-2127 format)
- `/.well-known/ai-catalog.json`: points to the card

It is read-only. There are no logins, it stores nothing about visitors (only a hashed per-IP counter that resets every minute), and requests are limited to 60 per minute per visitor.

## Requirements

1. **PHP 7.4 or newer on the host.** Hostinger shared hosting qualifies. To check, upload a file `test.php` containing `<?php echo PHP_VERSION;`, open it in a browser, then delete it.
2. **Apache with `.htaccess`** (for the `/mcp` route). On Nginx, add the equivalent `location` rules.
3. **A Markdown copy of each page** (`index.md` beside each `index.html`). `get_article` reads these.
4. **A post list** (`/mcp/data.json`) generated whenever the site is built.

## The parts

| File | Shared or per site | Purpose |
|---|---|---|
| `src/mcp/server.php` → `/mcp/index.php` | **Shared, never edited per site** | The MCP endpoint |
| `data/mcp.json` | Per site | Server name, title, version, description, instructions |
| `src/mcp/calculators.php` → `/mcp/calculators.php` | Per site, optional | PHP versions of the site's calculators |
| Build step | Per site | Writes `data.json`, `index.md` copies, the Server Card and the AI catalog |
| `.htaccess` lines | Shared | Routing, blocking direct access to calculators.php, CORS on the card |

## Steps for each site

### 1. Copy the shared file

Copy `src/mcp/server.php` from the Fin Loom repository unchanged. When it improves, copy the new version to every site.

### 2. Create the site settings file (`data/mcp.json`)

```json
{
  "name": "org.example/example",
  "title": "Example Site",
  "version": "1.0.0",
  "description": "Search Example Site's articles and run its calculators (read-only).",
  "instructions": "Example Site is an informational publication. Use search_articles to find coverage, get_article for full text, and run_calculator for illustrative estimates. Cite the article URL when you use this content."
}
```

- `name`: the site's domain reversed, a slash, then a short id (for `example.com`, use `com.example/example`).
- `description`: 100 characters or fewer.
- `instructions`: carry the site's own disclaimer wording (for example, "not financial advice" on finance sites).

### 3. Generate the data at build time

The build must write these files. Fin Loom's version is in `scripts/build.mjs`; search for `MCP server (read-only)` and the `index.md` block.

**`/mcp/data.json`**

```json
{
  "site": { "name": "", "url": "https://example.com", "disclaimer": "" },
  "server": { "...": "contents of data/mcp.json" },
  "articles": [
    {
      "title": "", "url": "", "path": "/section/slug/", "section": "", "type": "article",
      "author": "", "published": "YYYY-MM-DD", "modified": "YYYY-MM-DD",
      "description": "", "keywords": "", "terms": "every distinct word of the body"
    }
  ],
  "calculators": [
    { "id": "mortgage", "name": "", "url": "", "category": "", "description": "" }
  ]
}
```

Rules for the data:

- Include **live content only**. Leave out drafts, scheduled posts, noindex pages and the 404 page.
- Give each calculator an `id` equal to its key in `calculators.php`, so `list_calculators` can mark it as runnable.

**Other files**

- `index.md` beside every page listed in `articles`. Turn links to pages that are not live yet into plain text, and end each copy with the disclaimer.
- `/mcp/index.php`: the shared `server.php`.
- `/mcp/calculators.php`: the site's calculators file, if it has one.
- `/mcp/server-card.json` and `/.well-known/mcp/server-card.json`: the same card.
- `/.well-known/ai-catalog.json`.

**Server Card**

```json
{
  "$schema": "https://static.modelcontextprotocol.io/schemas/v1/server-card.schema.json",
  "name": "org.example/example",
  "title": "Example Site",
  "version": "1.0.0",
  "description": "Search Example Site's articles (read-only).",
  "websiteUrl": "https://example.com/",
  "remotes": [
    { "type": "streamable-http", "url": "https://example.com/mcp/", "supportedProtocolVersions": ["2025-11-25", "2025-06-18", "2025-03-26"] }
  ]
}
```

**AI catalog**

```json
{ "entries": [ { "type": "application/mcp-server-card+json", "url": "https://example.com/mcp/server-card" } ] }
```

**If the site is not a static build (WordPress, for example):** a small plugin or scheduled task can produce the same `data.json` and `index.md` files from the site's posts. `server.php` itself does not change.

### 4. Add the `.htaccess` lines

```apache
DirectoryIndex index.html index.php
<IfModule mod_rewrite.c>
  RewriteEngine On
  RewriteRule ^mcp$ mcp/index.php [L]
  RewriteRule ^mcp/server-card$ mcp/server-card.json [L]
  RewriteRule ^mcp/calculators\.php$ - [F,L]
</IfModule>
<FilesMatch "^(server-card\.json|ai-catalog\.json)$">
  <IfModule mod_headers.c>
    Header set Access-Control-Allow-Origin "*"
    Header set Cache-Control "public, max-age=3600"
  </IfModule>
</FilesMatch>
```

Fin Loom also adds these related agent-readiness items. Each is optional but worth doing on every site:

- Serve `index.md` when a request asks for `Accept: text/markdown`.
- Add a homepage `Link` header pointing to `llms.txt`, `index.md` and the sitemap.
- Add `Content-Signal: search=yes, ai-input=yes, ai-train=no` to `robots.txt`.
- Name the AI crawlers in `robots.txt`.

All four are in Fin Loom's `src/static/.htaccess` and `src/static/robots-production.txt`.

### 5. Calculators (optional, any time later)

Each calculator becomes runnable once its math is rewritten in PHP in `calculators.php`:

```php
'loan-payment' => [
  'name' => 'Loan Payment Calculator', 'url' => '/money-banking/loan-payment-calculator/',
  'summary' => 'fixed monthly payment and total interest on a loan',
  'inputs' => ['amount' => [100, 100000000, 'loan amount $'], 'rate' => [0, 40, 'annual rate %'], 'years' => [0.5, 40, 'term in years']],
  'run' => function (array $o): array { /* same math as the website version */ },
],
```

How to write the entries:

- Each input is `[min, max, 'label']`. Optional flags are `'integer' => true`, `'default' => value`, and `'choices' => [...]` for text options.
- **Always add a matching test.** Fin Loom's `tests/mcp-server.test.mjs` runs the website version and the PHP version on the same inputs and fails if any number or input limit differs.
- Calculators that rely on live outside data (currency rates, gas fees) stay as links.

The server works without any runnable calculators. Articles and the calculator list are covered from day one.

### 6. Test before going live

On staging:

1. Send `initialize`:
   ```bash
   curl -X POST https://staging.example.com/mcp -H 'Content-Type: application/json' \
     -d '{"jsonrpc":"2.0","id":1,"method":"initialize","params":{"protocolVersion":"2025-06-18","capabilities":{},"clientInfo":{"name":"test","version":"1"}}}'
   ```
   Expect `serverInfo` with the site name.
2. Send `tools/list`. Expect the tools listed above.
3. Call `search_articles` with a topic the site covers, then `get_article` with one of the results.
4. Call `run_calculator` with valid inputs, then with an out-of-range input. Expect a clear error, not a crash.
5. Check that the server card and AI catalog URLs return 200, and that `/mcp/calculators.php` returns 403.
6. Check that no scheduled post appears in `/mcp/data.json`.

After launch, re-run the host's AI-readiness check.

## Effort per site

| Site type | Setup | Calculators |
|---|---|---|
| Static build like Fin Loom | About 1 hour | Optional, in batches |
| WordPress or another CMS | Half a day (data export plugin) | Optional, in batches |
| No calculators | About 1 hour | None |

## Maintenance

- **New posts:** automatic, because the post list rebuilds with every release.
- **Kit updates:** copy the new `server.php` to every site and bump `version` in each site's `data/mcp.json`.
- **Calculator rule changes** (tax brackets, fee schedules): update the website version and the PHP version together. The matching test fails until both agree.
