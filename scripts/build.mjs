import { faqAccordion } from './lib/faq-accordion.mjs';
import { cp, mkdir, readFile, readdir, writeFile } from 'node:fs/promises';
import path from 'node:path';
import { createHash } from 'node:crypto';
import { escapeHtml, markdownToHtml, readContent } from './lib/content.mjs';
import { contactEmail, faqPlainAnswer, renderAbout, renderAuthor, renderFaq, renderTools, renderContact, renderHome, renderHub, renderPartner } from './lib/pages.mjs';
import { buildCharts } from './lib/illustrations.mjs';
import { renderChart, resetCharts } from './lib/charts.mjs';
import { articleSchema, headMeta, organizationNode } from './lib/seo.mjs';
import { calculatorBlock, toolIds } from './lib/calculators.mjs';
import { assertUniqueRoute, validateRedirects } from './lib/workflow.mjs';
import { publicationState, publishDate } from './lib/schedule.mjs';

const cwd = process.cwd();
const dist = path.join(cwd, 'dist');
const readJson = async file => JSON.parse(await readFile(file, 'utf8'));
// Designed-page copy files exist only once approved copy has been supplied; until then pages render from Markdown.
const readOptionalJson = file => readJson(file).catch(error => { if (error.code === 'ENOENT') return null; throw error; });
const faqCopies = Object.fromEntries(await Promise.all((await readdir('data/faq').catch(() => [])).filter(f => f.endsWith('.json')).map(async f => [f.slice(0, -5), await readJson(`data/faq/${f}`)])));
const [site, nav, redirects, homeCopy, aboutCopy, hubCopy, contactCopy, footerCopy, assetList, chartData, partnerCopy, marketData, authorCopy, toolsCopy] = await Promise.all([
  
  readJson('data/site.json'), readJson('data/navigation.json'), readJson('data/redirects.json'), readOptionalJson('data/home-page.json'), readOptionalJson('data/about-page.json'), readOptionalJson('data/hub-pages.json'), readOptionalJson('data/contact-page.json'), readJson('data/footer.json'), readJson('data/assets.json'), readJson('data/charts.json'), readOptionalJson('data/partner-page.json'), readJson('data/market-data.json'), readOptionalJson('data/author-page.json'), readOptionalJson('data/tools-page.json')
]);
// Charts on designed pages: official series with their sources, plus arithmetic illustrations.
const pageCharts = buildCharts(marketData);
const buildEnv = process.env.BUILD_ENV || 'local';
const siteUrl = String(site.url).replace(/\/$/, '');
if (!/^https:\/\//.test(siteUrl)) throw new Error('SITE_URL must be an absolute HTTPS URL');
if (buildEnv === 'production' && process.env.SITE_URL && process.env.SITE_URL.replace(/\/$/, '') !== siteUrl) throw new Error('SITE_URL differs from approved tracker domain');
const indexable = buildEnv === 'production' && site.launch_status === 'ready';
const robots = indexable ? 'index,follow' : 'noindex,nofollow,noarchive';

async function walk(dir) {
  const entries = await readdir(dir, { withFileTypes: true });
  return (await Promise.all(entries.map(entry => entry.isDirectory() ? walk(path.join(dir, entry.name)) : [path.join(dir, entry.name)]))).flat();
}
const replace = (template, values) => Object.entries(values).reduce((result, [key, value]) => result.replaceAll(`{{${key}}}`, String(value ?? '')), template);
const list = items => items.map(item => `<li><a href="${escapeHtml(item.url)}">${escapeHtml(item.label)}</a></li>`).join('');
const cleanSlug = slug => slug === '/' ? '' : slug.replace(/^\//, '').replace(/\/$/, '');
const canonical = slug => `${siteUrl}${slug === '/' ? '/' : `/${cleanSlug(slug)}/`}`;
const isoDate = value => value ? new Date(`${value}T00:00:00Z`).toISOString() : null;
// The host caches CSS and JavaScript for a week, so each file's URL carries a hash of its content.
const contentVersion = async file => createHash('sha256').update(await readFile(file)).digest('hex').slice(0, 10);
const [styleVersion, scriptVersion, calculatorVersion] = await Promise.all([contentVersion('src/styles/main.css'), contentVersion('src/scripts/main.js'), contentVersion('src/scripts/calculators.js')]);
const calculatorVersions = Object.fromEntries([['core', calculatorVersion], ...await Promise.all(toolIds.map(async id => [id, await contentVersion(`src/scripts/calc-${id}.js`)]))]);
const uniqueFonts = [...new Set(Object.values(site.fonts || {}).filter(Boolean))];
const fontLinks = uniqueFonts.length ? `<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?${uniqueFonts.map(font => `family=${encodeURIComponent(font).replaceAll('%20', '+')}:wght@${site.font_weights?.[font] || '400;500;600;700'}`).join('&')}&display=swap" rel="stylesheet">` : '';

function contentCards(items, heading) {
  if (!items.length) return `<section class="content-list"><h2>${escapeHtml(heading)}</h2><p>No published items are available yet.</p></section>`;
  return `<section class="content-list"><h2>${escapeHtml(heading)}</h2><div class="card-grid">${items.map(item => `<article class="content-card"><p class="eyebrow">${escapeHtml(item.type)}</p><h3><a href="${escapeHtml(item.slug)}">${escapeHtml(item.title)}</a></h3><p>${escapeHtml(item.description)}</p></article>`).join('')}</div></section>`;
}

await mkdir(dist, { recursive: true });
for (const folder of ['styles', 'scripts']) await cp(path.join('src', folder), path.join(dist, folder), { recursive: true });
// Source documentation (README files, notes, briefs) stays in the repository and is never deployed.
const sourceDocumentation = /\.(?:md|markdown|txt|docx?)$/i;
await cp('assets', path.join(dist, 'assets'), { recursive: true, filter: source => !sourceDocumentation.test(source) });
// The Google tag container (which carries the GA4 configuration) loads only in the environments listed in
// data/analytics.json (production), so staging reviews and local previews never send traffic. The ID format
// is checked so a typo cannot inject markup. Snippet as supplied by Google, placed right after <head>.
const analytics = (await readOptionalJson('data/analytics.json')) || {};
const tagId = String(analytics.google_tag_id || '');
if (tagId && !/^GTM-[A-Z0-9]{6,10}$/.test(tagId)) throw new Error(`data/analytics.json: invalid Google tag ID ${tagId}`);
// The container loads after the page's load event (in idle time when available), so its ~80KB of script
// never competes with first paint or interactivity. Page views still record once it runs.
const analyticsTag = tagId && (analytics.environments || []).includes(buildEnv) ? `<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    window.addEventListener('load', function () {
      var go = function () { var s = document.createElement('script'); s.async = true; s.src = 'https://www.googletagmanager.com/gtm.js?id=${tagId}'; document.head.appendChild(s); };
      if ('requestIdleCallback' in window) requestIdleCallback(go, { timeout: 3000 }); else setTimeout(go, 1);
    });
  </script>` : '';
const [base, headerTemplate, footerTemplate] = await Promise.all([
  readFile('src/layouts/base.html', 'utf8'), readFile('src/partials/header.html', 'utf8'), readFile('src/partials/footer.html', 'utf8')
]);
// Footer columns come from the approved copy; any footer navigation link not already in a column (such as the sitemap) sits on the bottom line.
const footerColumnUrls = new Set(footerCopy.columns.flatMap(column => column.links.map(link => link.url)));
const footerColumns = footerCopy.columns.map(column => `<nav class="footer-column" aria-label="${escapeHtml(column.heading)}"><h2>${escapeHtml(column.heading)}</h2><ul>${list(column.links)}</ul></nav>`).join('');
const shared = {
  NAME: site.name, TAGLINE: site.tagline, YEAR: new Date().getUTCFullYear(), PRIMARY_NAV: list(nav.primary),
  FOOTER_NAV: list(nav.footer.filter(item => !footerColumnUrls.has(item.url))), FOOTER_COLUMNS: footerColumns,
  FOOTER_DESCRIPTION: escapeHtml(footerCopy.description), FOOTER_DISCLAIMER: escapeHtml(footerCopy.disclaimer)
};
// Images resolve through data/assets.json so every rendered image carries registered dimensions and alt guidance.
const assetFor = src => {
  const asset = assetList.find(item => item.path === src);
  return asset ? { path: asset.path, width: asset.width, height: asset.height, alt: asset.alt_guidance } : null;
};
const smallVariant = src => assetFor(src.replace(/-(1600|1200)\.jpg$/, '-800.jpg'));
function figure({ alt, src, caption }, { eager = false, className = 'post-figure' } = {}) {
  const asset = assetFor(src);
  if (!asset) throw new Error(`image ${src} is not registered in data/assets.json`);
  const small = smallVariant(src);
  const srcset = small && small.path !== src ? ` srcset="${escapeHtml(small.path)} 800w, ${escapeHtml(src)} ${asset.width}w" sizes="(max-width: 820px) 100vw, 820px"` : '';
  return `<figure class="${className}"><img src="${escapeHtml(src)}"${srcset} width="${asset.width}" height="${asset.height}" alt="${escapeHtml(alt || asset.alt)}" ${eager ? 'fetchpriority="high"' : 'loading="lazy"'} decoding="async">${caption ? `<figcaption>${escapeHtml(caption)}</figcaption>` : ''}</figure>`;
}
// A chart block holds a chart id from data/charts.json, so chart data never counts toward article word totals.
const chartBlock = block => {
  const id = block.trim();
  if (!chartData[id]) throw new Error(`chart "${id}" is not defined in data/charts.json`);
  return renderChart(JSON.stringify(chartData[id]));
};
// Brand files are named in data/site.json once the approved logo set is supplied; each must be registered in data/assets.json.
const brandAsset = key => {
  const src = site.brand_assets?.[key];
  if (!src) return null;
  const asset = assetFor(src);
  if (!asset) throw new Error(`brand asset ${src} is not registered in data/assets.json`);
  return asset;
};
const defaultShareImage = brandAsset('social');
const logoImage = brandAsset('icon');
const headerLogo = brandAsset('logo');
const iconLinks = logoImage ? `<link rel="icon" type="image/png" href="${escapeHtml(logoImage.path)}">\n  <link rel="apple-touch-icon" href="${escapeHtml(logoImage.path)}">` : '';
const header = replace(headerTemplate, { ...shared, WORDMARK: headerLogo ? `<img src="${escapeHtml(headerLogo.path)}" width="${headerLogo.width}" height="${headerLogo.height}" alt="${escapeHtml(site.name)}">` : escapeHtml(site.name) });
const footer = replace(footerTemplate, shared);
const sourceFiles = (await walk('content')).filter(file => file.endsWith('.md')).sort();
const parsed = [];
const orgEmail = (await readOptionalJson('data/release.json'))?.contact?.email || '';
// Verified authors with a bio page get a Person url in Article schema.
const authorPhotos = { [authorCopy?.name]: authorCopy?.photo?.src };
const verifiedAuthors = Object.values((await readOptionalJson('data/authors.json')) || {}).filter(a => a.verified && a.url);
const authorUrls = Object.fromEntries(verifiedAuthors.map(a => [a.name, `${siteUrl}${a.url}`]));
// One Person node per verified author (owner-supplied facts only), shared by posts and the profile page.
const authorPeople = Object.fromEntries(verifiedAuthors.map(a => [a.name, {
  '@type': 'Person', '@id': `${siteUrl}${a.url}#person`, name: a.name, url: `${siteUrl}${a.url}`,
  ...(a.job_title ? { jobTitle: a.job_title } : {}),
  ...(authorPhotos[a.name] ? { image: `${siteUrl}${authorPhotos[a.name]}` } : {}),
  ...(a.same_as?.length ? { sameAs: a.same_as } : {}),
  ...(authorCopy?.name === a.name && authorCopy.topics ? { knowsAbout: authorCopy.topics } : {}),
  worksFor: { '@id': `${siteUrl}/#organization` }
}]));
const reviewer = verifiedAuthors.find(a => a.reviewer)?.name;
const sourceRoutes = new Map();
const faqAccordionSlugs = new Set(((await readOptionalJson('data/faq-accordion.json'))?.batches || []).flatMap(batch => batch.slugs || []));
// Production omits drafts and approved posts whose publication date has not arrived; their routes are
// remembered so links to them can be unlinked below. Staging shows both so they can be reviewed.
const excludedDraftRoutes = new Set();
const today = publishDate();
for (const file of sourceFiles) {
  const { metadata, body } = await readContent(file);
  if (publicationState(metadata, today) !== 'live' && buildEnv === 'production') { if (metadata.slug) excludedDraftRoutes.add(metadata.slug); continue; }
  for (const field of ['title', 'description', 'slug', 'type']) if (!metadata[field]) throw new Error(`${file}: missing ${field}`);
  if (!/^\/(?:$|.*\/)$/.test(metadata.slug)) throw new Error(`${file}: slug must start and end with /`);
  assertUniqueRoute(metadata.slug, file, sourceRoutes);
  parsed.push({ ...metadata, body, source: file, article: ['article', 'blog'].includes(String(metadata.type).toLowerCase()) });
}
const publishedPosts = parsed.filter(page => page.article && page.draft !== true).sort((a, b) => String(b.published || b.modified).localeCompare(String(a.published || a.modified)));
const pages = [];
const markdownPages = [];
for (const page of parsed) {
  const { body, source, article, ...metadata } = page;
  const url = canonical(metadata.slug);
  if (article && metadata.draft !== true) for (const field of ['published', 'modified', 'author']) if (!metadata[field]) throw new Error(`${source}: published content missing ${field}`);
  // Owner rule 2026-12-14: the shown date is the day the post goes live, so an update can never predate it.
  if (article && metadata.draft !== true && String(metadata.modified) < String(metadata.published)) throw new Error(`${source}: modified ${metadata.modified} is earlier than published ${metadata.published}; when a post is rescheduled, set modified to the new publish date`);
  const featured = metadata.image ? assetFor(metadata.image) : null;
  if (metadata.image && !featured) throw new Error(`${source}: featured image ${metadata.image} is not registered in data/assets.json`);
  const hub = nav.primary.find(item => item.url !== '/' && metadata.slug.startsWith(item.url));
  const crumbs = [{ name: 'Home', url: `${siteUrl}/` }, ...(hub && hub.url !== metadata.slug ? [{ name: hub.label, url: canonical(hub.url) }] : []), { name: metadata.title, url }];
  const hubUrl = hub && hub.url !== metadata.slug ? canonical(hub.url) : null;
  // Hubs list their live posts as hasPart; scheduled posts join on their publish date (SOP step 5).
  const hubParts = metadata.schema === 'CollectionPage' ? publishedPosts.filter(post => post.slug.startsWith(metadata.slug) && publicationState(post, today) === 'live') : [];
  const breadcrumbList = { '@type': 'BreadcrumbList', '@id': `${url}#breadcrumb`, itemListElement: crumbs.map((crumb, i) => ({ '@type': 'ListItem', position: i + 1, name: crumb.name, item: crumb.url })) };
  const schema = article ? articleSchema({ metadata, url, site, siteUrl, image: featured, body, crumbs, logo: logoImage, hubUrl, email: orgEmail, authorUrl: authorUrls[metadata.author], person: authorPeople[metadata.author], reviewer: authorPeople[reviewer] }) : {
    '@context': 'https://schema.org',
    '@graph': [
      organizationNode({ site, siteUrl, logo: logoImage, email: orgEmail }),
      { '@type': 'WebSite', '@id': `${siteUrl}/#website`, name: site.name, url: `${siteUrl}/`, publisher: { '@id': `${siteUrl}/#organization` }, inLanguage: site.locale || 'en-US' },
      {
        '@type': metadata.schema || 'WebPage', '@id': `${url}#webpage`, name: metadata.title, description: metadata.description,
        url, isPartOf: { '@id': `${siteUrl}/#website` }, inLanguage: site.locale || 'en-US',
        ...(metadata.slug !== '/' ? { breadcrumb: { '@id': `${url}#breadcrumb` } } : {}),
        ...(metadata.schema === 'ProfilePage' && authorPeople[authorCopy?.name] ? { mainEntity: { '@id': authorPeople[authorCopy.name]['@id'] } } : {}),
        ...(hubParts.length ? { hasPart: hubParts.map(post => ({ '@type': post.schema === 'BlogPosting' ? 'BlogPosting' : 'Article', '@id': `${canonical(post.slug)}#article`, headline: post.title, url: canonical(post.slug) })) } : {})
      },
      ...(metadata.slug !== '/' ? [breadcrumbList] : []),
      ...(metadata.schema === 'ProfilePage' && authorPeople[authorCopy?.name] ? [authorPeople[authorCopy.name]] : []),
      // Calculator pages describe the tool itself as a free, browser-based finance application.
      ...(/^```calculator\s*$/m.test(body) ? [{ '@type': 'WebApplication', '@id': `${url}#app`, name: metadata.title, description: metadata.description, url, applicationCategory: 'FinanceApplication', operatingSystem: 'Any (web browser)', browserRequirements: 'Requires JavaScript', isAccessibleForFree: true, offers: { '@type': 'Offer', price: '0', priceCurrency: 'USD' }, publisher: { '@id': `${siteUrl}/#organization` }, mainEntityOfPage: { '@id': `${url}#webpage` }, inLanguage: site.locale || 'en-US' }] : []),
      ...(metadata.template === 'faq' && faqCopies[metadata.faq] ? [{ '@type': 'FAQPage', '@id': `${url}#faq`, mainEntity: faqCopies[metadata.faq].topics.flatMap(topic => topic.questions).map(q => ({ '@type': 'Question', name: q.q, acceptedAnswer: { '@type': 'Answer', text: faqPlainAnswer(q) } })) }] : [])
    ]
  };
  // Designed pages render from approved copy files; everything else renders from Markdown.
  const designedCopy = { home: homeCopy, about: aboutCopy, contact: contactCopy, hub: hubCopy, partner: partnerCopy, author: authorCopy, tools: toolsCopy, faq: faqCopies[metadata.faq] }[metadata.template];
  if (metadata.template && !designedCopy) throw new Error(`${source}: template "${metadata.template}" needs its approved copy file in data/`);
  const designed = article ? null : { home: () => renderHome(homeCopy, publishedPosts, nav, pageCharts), about: () => renderAbout(aboutCopy),
    // Directory entries with a `published` date appear from that date in production, with their page.
    tools: () => renderTools({ ...toolsCopy, categories: toolsCopy.categories.map(c => ({ ...c, tools: c.tools.filter(tool => buildEnv !== 'production' || !tool.published || tool.published <= today) })) }),
    faq: () => renderFaq(faqCopies[metadata.faq]),
    author: () => renderAuthor(authorCopy, publishedPosts.filter(post => post.author === authorCopy.name && publicationState(post, today) === 'live'), nav),
    partner: () => renderPartner(partnerCopy, contactEmail(body, source)),
    contact: () => renderContact(contactCopy, contactEmail(body, source)),
    hub: () => {
      const hub = hubCopy.hubs[metadata.slug];
      if (!hub) throw new Error(`${source}: no approved hub copy for ${metadata.slug} in data/hub-pages.json`);
      return renderHub(hub, hubCopy.shared, publishedPosts.filter(post => post.slug.startsWith(metadata.slug)), nav, pageCharts);
    } }[metadata.template];
  resetCharts();
  let renderedBody = designed ? designed() : markdownToHtml(body, { chart: chartBlock, image: figure, calculator: id => calculatorBlock(id, calculatorVersions) });
  if (article) {
    // Posts open with a breadcrumb trail, then the H1, the byline, and the featured image.
    const trail = `<nav class="breadcrumb" aria-label="Breadcrumb"><ol>${crumbs.map((crumb, i) => i < crumbs.length - 1 ? `<li><a href="${escapeHtml(crumb.url.replace(siteUrl, '') || '/')}">${escapeHtml(crumb.name)}</a></li>` : `<li aria-current="page">${escapeHtml(crumb.name)}</li>`).join('')}</ol></nav>`;
    renderedBody = trail + renderedBody;
    // Byline under the H1: verified author linked to their bio page, plus the published and updated dates.
    const when = value => new Date(`${value}T00:00:00Z`).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric', timeZone: 'UTC' });
    const authorHref = authorUrls[metadata.author]?.replace(siteUrl, '');
    if (metadata.author && metadata.published) {
      const name = authorHref ? `<a href="${escapeHtml(authorHref)}" rel="author">${escapeHtml(metadata.author)}</a>` : escapeHtml(metadata.author);
      const avatar = authorHref && authorPhotos[metadata.author] ? `<img class="byline-photo" src="${escapeHtml(authorPhotos[metadata.author])}" width="40" height="40" alt="${escapeHtml(`Portrait of ${metadata.author}`)}" decoding="async">` : '';
      const updated = metadata.modified && metadata.modified !== metadata.published ? ` <span aria-hidden="true">·</span> Updated <time datetime="${escapeHtml(metadata.modified)}">${when(metadata.modified)}</time>` : '';
      renderedBody = renderedBody.replace(/(<\/h1>)/, `$1<p class="byline">${avatar}<span>By ${name} <span aria-hidden="true">·</span> <time datetime="${escapeHtml(metadata.published)}">${when(metadata.published)}</time>${updated}${reviewer ? ` <span aria-hidden="true">·</span> <a href="/editorial-policy/">Fact-checked</a>` : ''}</span></p>`);
    }
    // The featured image follows the byline, or the H1 when a post has no byline.
    if (featured) renderedBody = renderedBody.replace(renderedBody.includes('<p class="byline">') ? /<p class="byline">[\s\S]*?<\/span><\/p>/ : /<\/h1>/, match => `${match}${figure({ alt: metadata.image_alt || featured.alt, src: featured.path, caption: '' }, { eager: true, className: 'post-featured' })}`);
  }
  // Owner decision of 2026-12-21: post FAQs become accessible accordions in batches listed in data/faq-accordion.json.
  if (article && faqAccordionSlugs.has(metadata.slug)) renderedBody = faqAccordion(renderedBody);
  if (!designed && !article && metadata.slug === '/') renderedBody += contentCards(publishedPosts.slice(0, 12), 'Latest Research');
  else if (!designed && !article && metadata.schema === 'CollectionPage') renderedBody += contentCards(publishedPosts.filter(post => post.slug.startsWith(metadata.slug)), 'Published Coverage');
  // A link to an unpublished draft becomes plain text in production; it turns back into a link once that item publishes.
  if (excludedDraftRoutes.size) renderedBody = renderedBody.replace(/<a href="(\/[^"#?]*)(?:[#?][^"]*)?"[^>]*>([\s\S]*?)<\/a>/g, (link, href, text) => excludedDraftRoutes.has(href) ? `<span class="pending-link">${text}</span>` : link);
  const title = metadata.seo_title || metadata.title;
  // An approved SEO title that already names the brand is used as written, without a repeated suffix.
  // Add the brand suffix only when the full title still fits in 60 characters, so search
  // results do not truncate the descriptive part (Ubersuggest audit, 2026-12-28).
  const branded = `${title} | ${site.name}`;
  const fullTitle = title.includes(site.name) || branded.length > 60 ? title : branded;
  const html = replace(base, {
    LANG: site.locale || 'en-US', TITLE: escapeHtml(fullTitle), DESCRIPTION: escapeHtml(metadata.description), ROBOTS: metadata.noindex === true ? 'noindex,nofollow' : robots,
    CANONICAL: url, ICON_LINKS: iconLinks, STYLE_VERSION: styleVersion, SCRIPT_VERSION: scriptVersion, OG_TYPE: article ? 'article' : 'website', SCHEMA: JSON.stringify(schema).replaceAll('<', '\\u003c'), FONT_LINKS: fontLinks,
    ARTICLE_META: headMeta({ metadata, site, siteUrl, image: featured || defaultShareImage, article }),
    ANALYTICS: analyticsTag,
    HEADER: header, FOOTER: footer, CONTENT: designed ? `<div class="page" data-page-slug="${escapeHtml(metadata.slug)}">${renderedBody}</div>` : `<article class="shell prose" data-page-slug="${escapeHtml(metadata.slug)}">${renderedBody}</article>`
  });
  const target = metadata.slug === '/' ? path.join(dist, 'index.html') : path.join(dist, cleanSlug(metadata.slug), 'index.html');
  await mkdir(path.dirname(target), { recursive: true });
  await writeFile(target, html);
  // Agents that send Accept: text/markdown get this Markdown copy (see .htaccess). Only Markdown-authored
  // pages and posts have one; links to posts that are not live yet become plain text, as in the HTML.
  if (!designed && metadata.noindex !== true) {
    if (!/^```calculator\s*$/m.test(body) && metadata.slug !== '/404/') markdownPages.push({ ...metadata, body, url, article });
    const md = body.replace(/^```(?:calculator|chart)[\s\S]*?^```\s*$/gm, '').replace(/\[([^\]]+)\]\((\/[^)\s]*)\)/g, (m, text, href) => excludedDraftRoutes.has(href.split('#')[0]) ? text : `[${text}](${siteUrl}${href})`).replace(/\n{3,}/g, '\n\n').trim();
    const head = [/^# /m.test(md) ? '' : `# ${metadata.title}\n`, `Source: ${url}`, metadata.author ? `Author: ${metadata.author}` : '', metadata.published ? `Published: ${metadata.published}${metadata.modified && metadata.modified !== metadata.published ? ` (updated ${metadata.modified})` : ''}` : ''].filter(Boolean).join('\n');
    await writeFile(target.replace(/index\.html$/, 'index.md'), `${head}\n\n${md}\n\n---\n${footerCopy.disclaimer}\n`);
  }
  pages.push({ ...metadata, source, url, article });
}

const indexed = pages.filter(page => page.noindex !== true && page.draft !== true);
const sitemap = indexed.map(page => `  <url><loc>${page.url}</loc>${page.modified || page.published ? `<lastmod>${escapeHtml(page.modified || page.published)}</lastmod>` : ''}</url>`).join('\n');
await writeFile(path.join(dist, 'sitemap.xml'), `<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n${sitemap}\n</urlset>\n`);
const posts = indexed.filter(page => page.article).sort((a, b) => String(b.modified).localeCompare(String(a.modified)));
const updated = isoDate(posts[0]?.modified || posts[0]?.published) || site.source_modified || '2026-09-22T00:00:00Z';
await writeFile(path.join(dist, 'feed.xml'), `<?xml version="1.0" encoding="UTF-8"?>\n<feed xmlns="http://www.w3.org/2005/Atom"><title>${escapeHtml(site.name)}</title><id>${siteUrl}/</id><link href="${siteUrl}/feed.xml" rel="self"/><updated>${updated}</updated>${posts.slice(0, 20).map(page => `<entry><title>${escapeHtml(page.title)}</title><id>${page.url}</id><link href="${page.url}"/><updated>${isoDate(page.modified || page.published)}</updated></entry>`).join('')}</feed>\n`);
// llms.txt (SOP step 6): every live post grouped by silo, from the same set as the sitemap.
const livePosts = posts.filter(page => publicationState(page, today) === 'live');
const llms = [`# ${site.name}`, '', `> ${site.description || site.tagline || ''}`.trimEnd(), ''];
for (const item of nav.primary.filter(entry => entry.url !== '/' && livePosts.some(page => page.slug.startsWith(entry.url)))) {
  llms.push(`## ${item.label}`, '', `- [${item.label}](${canonical(item.url)})`);
  for (const page of livePosts.filter(entry => entry.slug.startsWith(item.url)).sort((a, b) => a.title.localeCompare(b.title))) llms.push(`- [${page.title}](${page.url}): ${page.description}`);
  llms.push('');
}
await writeFile(path.join(dist, 'llms.txt'), llms.join('\n'));
// The homepage is a designed page, so its Markdown copy is the llms.txt site map.
await writeFile(path.join(dist, 'index.md'), llms.join('\n'));
// MCP server (read-only): the shared PHP kit in mcp/, this site's search data, and its Server Card.
const mcpConfig = await readOptionalJson('data/mcp.json');
if (mcpConfig) {
  const sectionOf = slug => nav.primary.find(item => item.url !== '/' && slug.startsWith(item.url))?.label || 'General';
  const articles = markdownPages.filter(page => !page.article || publicationState(page, today) === 'live').map(page => ({
    title: page.title, url: page.url, path: page.slug, section: sectionOf(page.slug), type: page.article ? 'article' : 'page',
    ...(page.author ? { author: page.author } : {}), ...(page.published ? { published: page.published } : {}), ...(page.modified ? { modified: page.modified } : {}),
    description: page.description, keywords: [page.primary_keyword, page.secondary_keywords].filter(Boolean).join('; '),
    // Every distinct word of the body, so search finds topics a post covers beyond its title and summary.
    terms: [...new Set(String(page.body || '').toLowerCase().replace(/\]\([^)]*\)/g, ' ').split(/[^a-z0-9]+/).filter(w => w.length > 2))].join(' ')
  }));
  // A tool's id is the calculator engine its page embeds, which is also its key in calculators.php.
  const engineBySlug = new Map(parsed.map(page => [page.slug, (String(page.body).match(/^```calculator\s*\n\s*([a-z0-9-]+)/m) || [])[1]]).filter(([, id]) => id));
  const calculators = toolsCopy.categories.flatMap(c => c.tools.filter(t => buildEnv !== 'production' || !t.published || t.published <= today).map(t => ({ id: engineBySlug.get(t.url) || t.url.split('/').filter(Boolean).pop().replace(/-calculator$/, ''), name: t.title, url: canonical(t.url), category: c.name, description: t.text })));
  const mcpDir = path.join(dist, 'mcp');
  await mkdir(mcpDir, { recursive: true });
  await cp('src/mcp/server.php', path.join(mcpDir, 'index.php'));
  await cp('src/mcp/calculators.php', path.join(mcpDir, 'calculators.php'));
  await writeFile(path.join(mcpDir, 'data.json'), JSON.stringify({ site: { name: site.name, url: siteUrl, disclaimer: footerCopy.disclaimer }, server: mcpConfig, articles, calculators }) + '\n');
  const card = { $schema: 'https://static.modelcontextprotocol.io/schemas/v1/server-card.schema.json', name: mcpConfig.name, title: mcpConfig.title, version: mcpConfig.version, description: mcpConfig.description, websiteUrl: `${siteUrl}/`,
    ...(logoImage ? { icons: [{ src: `${siteUrl}${logoImage.path}`, mimeType: 'image/png' }] } : {}),
    remotes: [{ type: 'streamable-http', url: `${siteUrl}/mcp/`, supportedProtocolVersions: ['2025-11-25', '2025-06-18', '2025-03-26'] }] };
  const cardJson = JSON.stringify(card, null, 2) + '\n';
  await mkdir(path.join(dist, '.well-known', 'mcp'), { recursive: true });
  await writeFile(path.join(mcpDir, 'server-card.json'), cardJson);
  await writeFile(path.join(dist, '.well-known', 'mcp', 'server-card.json'), cardJson);
  await writeFile(path.join(dist, '.well-known', 'ai-catalog.json'), JSON.stringify({ entries: [{ type: 'application/mcp-server-card+json', url: `${siteUrl}/mcp/server-card` }] }, null, 2) + '\n');
}
const robotsText = await readFile(indexable ? 'src/static/robots-production.txt' : 'src/static/robots-staging.txt', 'utf8');
await writeFile(path.join(dist, 'robots.txt'), robotsText.replaceAll('{{SITE_URL}}', siteUrl));
const htaccess = await readFile('src/static/.htaccess', 'utf8');
// Anything that is not an approved production launch also sends a noindex header, which covers XML, images, and other non-HTML files.
const robotsHeader = indexable ? '' : '<IfModule mod_headers.c>\n  Header always set X-Robots-Tag "noindex, nofollow, noarchive"\n</IfModule>\n';
await writeFile(path.join(dist, '.htaccess'), htaccess.replace('{{REDIRECTS}}', validateRedirects(redirects, pages.map(page => page.slug))) + robotsHeader);
await writeFile(path.join(dist, 'build-manifest.json'), JSON.stringify({ brand: site.name, environment: buildEnv, indexable, siteUrl, trackerSha256: site.tracker_sha256, pages: pages.map(page => ({ slug: page.slug, source: page.source, modified: page.modified || null })) }, null, 2) + '\n');
console.log(`Built ${pages.length} pages for ${site.name} (${buildEnv}; indexable=${indexable})`);
