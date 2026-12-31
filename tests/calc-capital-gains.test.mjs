import test from 'node:test';
import assert from 'node:assert/strict';
import { tools } from '../scripts/lib/calculators.mjs';

const e = tools['capital-gains'];
const sale = o => e.estimate({ status: 'single', income: 40000, basis: 0, proceeds: 20000, fees: 0, dividends: 0, holding: 'long', ...o });
const near = (a, b) => assert.ok(Math.abs(a - b) < 0.005, `${a} != ${b}`);

test('2027 thresholds match Rev. Proc. 2026-35', () => {
  const rules = e.TAX_RULES[2027];
  assert.equal(rules.single.capital.join(), '51050,563200');
  assert.equal(rules.marriedJoint.capital.join(), '102100,633600');
  assert.equal(rules.marriedSeparate.capital.join(), '51050,316800');
  assert.equal(rules.headOfHousehold.capital.join(), '68350,598400');
  // Table amounts at each bracket edge (Tables 1-4).
  near(e.totalTax(52025, 0, rules.single), 5987);
  near(e.totalTax(661375, 0, rules.single), 199237.75);
  near(e.totalTax(104050, 0, rules.marriedJoint), 11974);
  near(e.totalTax(793650, 0, rules.marriedJoint), 213290.5);
  near(e.totalTax(396825, 0, rules.marriedSeparate), 106645.25);
  near(e.totalTax(69650, 0, rules.headOfHousehold), 7993);
  near(e.totalTax(661350, 0, rules.headOfHousehold), 197360);
});

test('long-term gains stack on ordinary income in the 0/15/20 bands', () => {
  const r = sale({});
  near(r.tax, 1342.5);
  assert.equal(r.breakdown.map(b => `${b.rate}:${b.amount}`).join(), '0:11050,0.15:8950');
  near(sale({ income: 0, proceeds: 51050 }).tax, 0);
  near(sale({ income: 600000, proceeds: 10000 }).tax, 2000);
  // Qualified dividends are stacked first: with $11,050 of them, the whole $20,000 gain is taxed at 15%.
  near(sale({ dividends: 11050 }).tax, 3000);
});

test('short-term gains are taxed at ordinary rates', () => {
  near(sale({ holding: 'short' }).tax, 12025 * 0.12 + 7975 * 0.22);
  near(e.estimate({ status: 'marriedJoint', income: 200000, basis: 5000, proceeds: 25000, fees: 0, dividends: 0, holding: 'short' }).tax, 18250 * 0.22 + 1750 * 0.24);
  // A short-term gain that raises ordinary income also pushes qualified dividends out of the 0% band.
  const r = sale({ holding: 'short', dividends: 5000, income: 45000, proceeds: 5000 });
  near(r.tax, 5000 * 0.12 + 3950 * 0.15);
});

test('losses, fees, and edge cases', () => {
  const loss = sale({ basis: 30000 });
  assert.equal(loss.tax, 0); assert.equal(loss.taxable, 0); assert.ok(loss.gain < 0);
  assert.match(e.summary({}, loss), /loss of \$10,000\.00/);
  assert.equal(sale({ fees: 500 }).taxable, 19500);
  near(sale({ fees: 500 }).afterTax, 20000 - 500 - sale({ fees: 500 }).tax);
  assert.ok(sale({ income: 300000 }).niitPossible);
  for (const status of Object.keys(e.STATUSES)) for (const holding of ['long', 'short']) {
    const r = e.estimate({ status, income: 123456, basis: 1000, proceeds: 99999, fees: 10, dividends: 2000, holding });
    assert.ok(Number.isFinite(r.tax) && r.tax > 0 && r.effective < 0.38);
  }
});
