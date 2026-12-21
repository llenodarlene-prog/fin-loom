import test from 'node:test';
import assert from 'node:assert/strict';
import { faqAccordion } from '../scripts/lib/faq-accordion.mjs';

const page = '<h1>T</h1><p>Intro</p><h2>Frequently Asked Questions</h2>\n<h3>Is It Free?</h3>\n<p>Yes, with <a href="https://x.example/">limits</a>.</p>\n<h3>Is It Free?</h3>\n<p>Second.</p>\n<h2>Resources</h2><ul><li>R</li></ul>';

test('FAQ accordion keeps every answer in the HTML, with headings and unique deep-link ids', () => {
  const out = faqAccordion(page);
  assert.equal((out.match(/<details class="faq-item"/g) || []).length, 2);
  assert.match(out, /<summary><h3>Is It Free\?<\/h3><span class="faq-chevron" aria-hidden="true"><svg[\s\S]*?<\/svg><\/span><\/summary><div class="faq-answer"><p>Yes, with <a href="https:\/\/x.example\/">limits<\/a>.<\/p><\/div>/);
  assert.match(out, /id="faq-is-it-free"/);
  assert.match(out, /id="faq-is-it-free-2"/);
  assert.match(out, /<h2>Resources<\/h2><ul><li>R<\/li><\/ul>$/);
  assert.ok(out.indexOf('<h2>Resources</h2>') > out.lastIndexOf('</details>'));
});

test('pages without a FAQ section are unchanged', () => {
  const html = '<h1>T</h1><h2>Other</h2><h3>Q?</h3><p>A</p>';
  assert.equal(faqAccordion(html), html);
});
