// Turns a rendered post FAQ (an h2 "Frequently Asked Questions" followed by h3 questions and their answers)
// into native <details>/<summary> items. Every answer stays in the HTML, so it reads without JavaScript,
// each question keeps its heading level, and each item gets a stable id for deep links.
const slugify = text => text.replace(/<[^>]+>/g, '').replace(/&[a-z#0-9]+;/gi, ' ').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 80);

export function faqAccordion(html) {
  const start = html.search(/<h2[^>]*>Frequently Asked Questions<\/h2>/);
  if (start < 0) return html;
  const headingEnd = html.indexOf('</h2>', start) + 5;
  const next = html.slice(headingEnd).search(/<h2[\s>]/);
  const end = next < 0 ? html.length : headingEnd + next;
  const section = html.slice(headingEnd, end);
  const parts = section.split(/(?=<h3[\s>])/);
  const lead = parts[0].startsWith('<h3') ? '' : parts.shift();
  const used = new Set();
  const items = parts.map(part => {
    const match = part.match(/^<h3[^>]*>([\s\S]*?)<\/h3>([\s\S]*)$/);
    if (!match) return part;
    let id = `faq-${slugify(match[1]) || 'question'}`;
    while (used.has(id)) id += '-2';
    used.add(id);
    return `<details class="faq-item" id="${id}"><summary><h3 class="faq-question">${match[1]}</h3></summary><div class="faq-answer">${match[2].trim()}</div></details>\n`;
  });
  const script = '<script>(function(){function o(){var h=decodeURIComponent(location.hash.slice(1));if(!h)return;var e=document.getElementById(h);if(e&&e.tagName==="DETAILS")e.open=true;}o();addEventListener("hashchange",o);})();</script>';
  return `${html.slice(0, headingEnd)}${lead}<div class="faq-accordion">${items.join('')}</div>${script}${html.slice(end)}`;
}
