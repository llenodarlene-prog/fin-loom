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
  'investment-growth': [e => o => e.growth(o), [{ start: 10000, monthly: 500, rate: 7, years: 30, increase: 2, inflation: 2.5, timing: 'end' }, { start: 0, monthly: 100, rate: -10, years: 5, increase: 0, inflation: 0, timing: 'start' }, { start: 1000, monthly: 0, rate: 0, years: 1, increase: 0, inflation: 0, timing: 'end' }]],
  'sba-loan': [e => e.calc, [{ amount: 500000, rate: 10.5, years: 10, fee: 3.5, other: 2500 }, { amount: 1000, rate: 0, years: 1, fee: 0, other: 0 }]],
  'car-refinance': [e => e.calc, [{ balance: 22000, rate: 9.5, months: 48, newRate: 6.2, newMonths: 60, fees: 300 }, { balance: 500, rate: 0, months: 1, newRate: 0, newMonths: 6, fees: 0 }]],
  'commercial-mortgage': [e => e.calc, [{ value: 2000000, ltv: 70, rate: 7.25, amort: 25, term: 10, noi: 180000 }, { value: 10000, ltv: 10, rate: 0, amort: 5, term: 40, noi: 0 }]],
  'home-equity-loan': [e => e.calc, [{ value: 450000, mortgage: 250000, cltv: 85, amount: 60000, rate: 8.5, years: 15 }, { value: 10000, mortgage: 20000, cltv: 10, amount: 100, rate: 0, years: 1 }]],
  'commercial-loan': [e => e.calc, [{ amount: 750000, rate: 8, amort: 20, term: 5 }, { amount: 1000, rate: 0, amort: 1, term: 40 }]],
  'interest-only-loan': [e => e.calc, [{ amount: 400000, rate: 6.75, ioYears: 10, years: 30 }, { amount: 1000, rate: 0, ioYears: 1, years: 2 }]],
  'fha-loan': [e => e.calc, [{ price: 350000, down: 3.5, rate: 6.25, years: 30, tax: 1.2, insurance: 1500 }, { price: 900000, down: 8, rate: 0, years: 16, tax: 0, insurance: 0 }, { price: 800000, down: 5, rate: 7, years: 30, tax: 1, insurance: 2000 }]],
  'home-affordability': [e => e.calc, [{ income: 120000, debts: 600, down: 60000, rate: 6.5, years: 30, tax: 1.1, insurance: 1800, front: 28, back: 36 }, { income: 1000, debts: 1000000, down: 0, rate: 0, years: 5, tax: 0, insurance: 0, front: 10, back: 10 }]],
  'business-valuation': [e => e.calc, [{ earnings: 500000, multiple: 4.5, ret: 20, growth: 3, cash: 100000, debt: 250000 }, { earnings: 1, multiple: 0.5, ret: 5, growth: 10, cash: 0, debt: 0 }]],
  'reverse-mortgage': [e => e.calc, [{ value: 500000, limit: 1209750, plf: 45, mip: 2, costs: 6000, mortgage: 50000 }, { value: 2000000, limit: 10000, plf: 10, mip: 0, costs: 0, mortgage: 0 }]],
  'sales-tax': [e => e.tax, [{ amount: 100, rate: 8.25, mode: 'add' }, { amount: 108.25, rate: 8.25, mode: 'remove' }, { amount: 0, rate: 0, mode: 'remove' }]],
  'mortgage-recast': [e => e.recast, [{ balance: 300000, rate: 6.5, remaining: 25, lump: 50000, fee: 250 }, { balance: 1000, rate: 0, remaining: 1, lump: 0, fee: 0 }, { balance: 200000, rate: 4, remaining: 12.5, lump: 199999, fee: 500 }]],
  'profit-margin': [e => e.margin, [{ cost: 40, price: 65, units: 1000, target: 45 }, { cost: 0, price: 0.01, units: 1, target: 0 }, { cost: 90, price: 60, units: 10, target: 99 }]],
  'position-size': [e => e.size, [{ account: 50000, risk: 1, entry: 50, stop: 47.5, target: 57.5 }, { account: 10000, risk: 2, entry: 20, stop: 22, target: 0 }, { account: 1, risk: 0.01, entry: 1000000, stop: 0.0001, target: 0 }]],
  refinance: [e => e.refi, [{ balance: 300000, rate: 7.5, remaining: 27, newRate: 6.25, term: 30, costs: 6000, roll: false }, { balance: 300000, rate: 7.5, remaining: 27, newRate: 6.25, term: 30, costs: 6000, roll: true }, { balance: 1000, rate: 0, remaining: 1, newRate: 0, term: 1, costs: 0, roll: false }, { balance: 200000, rate: 5, remaining: 20, newRate: 6, term: 30, costs: 0, roll: false }]],
  'crypto-profit': [e => e.profit, [{ invest: 1000, buy: 30000, sell: 45000, buyFee: 0.5, sellFee: 0.5 }, { invest: 0.01, buy: 0.00000001, sell: 0, buyFee: 10, sellFee: 10 }]],
  'personal-loan': [e => e.loan, [{ amount: 15000, rate: 11.9, years: 3, fee: 5 }, { amount: 100, rate: 0, years: 0.5, fee: 0 }, { amount: 50000, rate: 35.99, years: 10, fee: 15 }]],
  'auto-loan': [e => e.loan, [{ price: 35000, down: 5000, trade: 8000, tax: 7, fees: 800, rate: 7.5, years: 6 }, { price: 100, down: 100, trade: 0, tax: 0, fees: 0, rate: 0, years: 0.5 }]],
  'boat-loan': [e => e.loan, [{ price: 60000, down: 12000, trade: 5000, tax: 6, fees: 1200, rate: 8.75, years: 15 }]],
  'land-loan': [e => e.loan, [{ price: 120000, down: 30000, trade: 0, tax: 0, fees: 2500, rate: 9, years: 20 }, { price: 50000, down: 0, trade: 10000, tax: 5, fees: 0, rate: 0, years: 30 }]],
  'mobile-home-loan': [e => e.loan, [{ price: 90000, down: 9000, trade: 2000, tax: 4, fees: 1500, rate: 8.5, years: 20 }]],
  'motorcycle-loan': [e => e.loan, [{ price: 18000, down: 2000, trade: 3000, tax: 6.5, fees: 400, rate: 9.9, years: 4.5 }]],
  'dividend-yield': [e => e.yieldCalc, [{ price: 52.3, dividend: 0.48, frequency: 4, invest: 10000 }, { price: 0.01, dividend: 0, frequency: 1, invest: 0 }]],
  'salary-hourly': [e => e.convert, [{ salary: 75000, hours: 40, days: 5, weeks: 52, pto: 15 }, { salary: 1, hours: 1, days: 7, weeks: 1, pto: 7 }]],
  'rental-property': [e => e.rental, [{ price: 300000, down: 25, rate: 7, term: 30, closing: 9000, rent: 2400, vacancy: 5, taxes: 3600, insurance: 1400, hoa: 0, maintenance: 8, management: 10 }, { price: 1000, down: 100, rate: 0, term: 1, closing: 0, rent: 0, vacancy: 0, taxes: 0, insurance: 0, hoa: 0, maintenance: 0, management: 0 }, { price: 200000, down: 0, rate: 0, term: 15, closing: 0, rent: 1500, vacancy: 100, taxes: 2000, insurance: 800, hoa: 50, maintenance: 5, management: 8 }]],
  'options-profit': [e => e.calc, [{ kind: 'call', strike: 100, premium: 3.5, contracts: 2, price: 110, fees: 2.6 }, { kind: 'put', strike: 100, premium: 3.5, contracts: 2, price: 90, fees: 2.6 }, { kind: 'put', strike: 50, premium: 0, contracts: 1, price: 60, fees: 0 }]]
};

for (const [id, [pick, inputs]] of Object.entries(cases)) {
  test(`MCP ${id} calculator matches the website engine`, () => {
    const fn = pick(tools[id]);
    for (const o of inputs) {
      const js = fn(o); const out = runPhp(id, o);
      assert.ok(Object.keys(out).length > 0, `${id} returned nothing`);
      for (const [key, value] of Object.entries(out)) {
        if (value === null || typeof value !== 'number') assert.equal(value, js[key], `${id}.${key} for ${JSON.stringify(o)}`);
        else near(value, js[key], `${id}.${key} for ${JSON.stringify(o)}`);
      }
    }
  });
}

test('every runnable calculator has a matching test and points at the page that embeds it', async () => {
  const { readdirSync, readFileSync } = await import('node:fs');
  const ids = php(`$c = require 'src/mcp/calculators.php'; echo json_encode(array_map(fn($x) => $x['url'], $c));`, {});
  const slugs = Object.fromEntries(readdirSync('content/pages').map(f => readFileSync(`content/pages/${f}`, 'utf8')).map(t => [(t.match(/^```calculator\s*\n\s*([a-z0-9-]+)/m) || [])[1], (t.match(/^slug: (.+)$/m) || [])[1]]).filter(([id]) => id));
  for (const [id, url] of Object.entries(ids)) {
    assert.ok(cases[id], `${id} has no matching test cases`);
    assert.equal(url, slugs[id], `${id} url`);
  }
});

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

test('MCP calculators enforce the same cross-field rules as the website', () => {
  const out = php(`require 'src/mcp/server.php'; $c = require 'src/mcp/calculators.php'; $d = ['site' => ['url' => 'https://example.org', 'disclaimer' => '']];
    $try = function ($id, $in) use ($d, $c) { try { tool_run_calculator($d, $c, ['calculator' => $id, 'inputs' => $in]); return 'ok'; } catch (InvalidArgumentException $e) { return $e->getMessage(); } };
    echo json_encode([
      $try('auto-loan', ['price' => 1000, 'down' => 800, 'trade' => 300, 'tax' => 0, 'rate' => 5, 'years' => 3]),
      $try('interest-only-loan', ['amount' => 1000, 'rate' => 5, 'ioYears' => 10, 'years' => 10]),
      $try('position-size', ['account' => 1000, 'risk' => 1, 'entry' => 10, 'stop' => 10]),
      $try('sales-tax', ['amount' => 10, 'rate' => 5, 'mode' => 'double']),
      $try('refinance', ['balance' => 100000, 'rate' => 6, 'remaining' => 20, 'newRate' => 5, 'term' => 20, 'costs' => 1000, 'roll' => true]),
    ]);`, {});
  assert.match(out[0], /cannot be more than the price/);
  assert.match(out[1], /shorter than the loan term/);
  assert.match(out[2], /must differ/);
  assert.match(out[3], /must be one of/);
  assert.equal(out[4], 'ok');
});
