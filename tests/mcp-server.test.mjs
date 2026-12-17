import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { tools } from '../scripts/lib/calculators.mjs';

// Runs PHP code with the given JSON on stdin and returns its JSON output.
const php = (code, input) => JSON.parse(execFileSync('php', ['-r', code], { input: JSON.stringify(input), encoding: 'utf8' }));
const runPhp = (id, inputs) => php(`$c = require 'src/mcp/calculators.php'; $in = json_decode(stream_get_contents(STDIN), true); echo json_encode(($c[$in['id']]['run'])($in['o']));`, { id, o: inputs });
const near = (a, b, label) => assert.ok(a === b || Math.abs(a - b) <= 1e-9 * Math.max(1, Math.abs(b)), `${label}: PHP ${a} != JS ${b}`);

const cases = {
  mortgage: [e => e.calc, [{ price: 400000, down: 10, rate: 6.5, years: 30, tax: 1.1, insurance: 1800, hoa: 0, pmi: 0.5 }, { price: 250000, down: 25, rate: 0, years: 15, tax: 0, insurance: 0, hoa: 120, pmi: 1 }, { price: 100000, down: 100, rate: 7, years: 30, tax: 1, insurance: 900, hoa: 0, pmi: 0.5 }]],
  'loan-payment': [e => e.schedule, [{ amount: 25000, rate: 8.9, years: 5 }, { amount: 1000, rate: 0, years: 0.5 }, { amount: 300000, rate: 39.9, years: 40 }]],
  cagr: [e => e.cagr, [{ begin: 1000, end: 2500, years: 7 }, { begin: 5000, end: 3000, years: 2.5 }, { begin: 10, end: 10, years: 1 }]],
  'rule-of-72': [e => e.rule, [{ rate: 6, years: 10 }, { rate: 0.1, years: 100 }, { rate: 100, years: 0.5 }]],
  roi: [e => e.calc, [{ cost: 1000, extra: 50, final: 1600, years: 3 }, { cost: 2000, extra: 0, final: 0, years: 1 }, { cost: 500, extra: 25, final: 400, years: 0.5 }]],
  'investment-growth': [e => o => e.growth(o), [{ start: 10000, monthly: 500, rate: 7, years: 30, increase: 2, inflation: 2.5, timing: 'end' }, { start: 0, monthly: 100, rate: -10, years: 5, increase: 0, inflation: 0, timing: 'start' }, { start: 1000, monthly: 0, rate: 0, years: 1, increase: 0, inflation: 0, timing: 'end' }]]
};

for (const [id, [pick, inputs]] of Object.entries(cases)) {
  test(`MCP ${id} calculator matches the website engine`, () => {
    const fn = pick(tools[id]);
    for (const o of inputs) {
      const js = fn(o); const out = runPhp(id, o);
      assert.ok(Object.keys(out).length > 0, `${id} returned nothing`);
      for (const [key, value] of Object.entries(out)) {
        if (value === null) assert.equal(js[key], null, `${id}.${key}`);
        else near(value, js[key], `${id}.${key} for ${JSON.stringify(o)}`);
      }
    }
  });
}

test('MCP calculator limits match the website engines', () => {
  const limits = php(`$c = require 'src/mcp/calculators.php'; echo json_encode(array_map(fn($x) => array_map(fn($f) => [$f[0], $f[1]], $x['inputs']), $c));`, {});
  for (const id of Object.keys(limits)) {
    if (!tools[id].LIMITS) continue;
    for (const [key, range] of Object.entries(tools[id].LIMITS)) assert.deepEqual(limits[id][key], [...range], `${id}.${key}`);
  }
});

test('MCP server answers initialize, lists tools and rejects unknown URLs', () => {
  const data = { site: { name: 'Test', url: 'https://example.org', disclaimer: 'Not advice.' }, server: { name: 'org.example/test', title: 'Test', version: '1.0.0', instructions: 'x' }, articles: [{ title: 'FedNow vs RTP', url: 'https://example.org/payments/fednow-vs-rtp/', path: '/payments/fednow-vs-rtp/', section: 'Payments', description: 'Instant payment rails', keywords: 'fednow; rtp' }, { title: 'Stripe vs Square', url: 'https://example.org/payments/stripe/', path: '/payments/stripe/', section: 'Payments', description: 'Fees', keywords: '' }], calculators: [{ id: 'roi', name: 'ROI', url: 'https://example.org/roi/' }] };
  const out = php(`require 'src/mcp/server.php'; $d = json_decode(stream_get_contents(STDIN), true); $c = require 'src/mcp/calculators.php';
    $names = array_column(mcp_tools($d, $c), 'name');
    $search = tool_search($d, ['query' => 'fednow']);
    try { tool_get_article($d, ['url' => '/../../etc/passwd']); $bad = 'served'; } catch (InvalidArgumentException $e) { $bad = 'rejected'; }
    try { tool_run_calculator($d, $c, ['calculator' => 'roi', 'inputs' => ['cost' => -5, 'extra' => 0, 'final' => 1, 'years' => 1]]); $range = 'accepted'; } catch (InvalidArgumentException $e) { $range = 'rejected'; }
    $roi = tool_run_calculator($d, $c, ['calculator' => 'roi', 'inputs' => ['cost' => 100, 'extra' => 0, 'final' => 150, 'years' => 1]]);
    echo json_encode(['names' => $names, 'first' => $search['results'][0]['title'], 'count' => $search['count'], 'bad' => $bad, 'range' => $range, 'roi' => $roi['results']['roi'], 'note' => $roi['note'], 'url' => $roi['url']]);`, data);
  assert.deepEqual(out.names, ['search_articles', 'get_article', 'list_calculators', 'run_calculator']);
  assert.equal(out.first, 'FedNow vs RTP'); assert.equal(out.count, 1);
  assert.equal(out.bad, 'rejected'); assert.equal(out.range, 'rejected');
  near(out.roi, 0.5, 'roi'); assert.match(out.note, /Not advice/); assert.equal(out.url, 'https://example.org/fintech/roi-calculator/');
});
