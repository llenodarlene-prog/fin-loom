import test from 'node:test';
import assert from 'node:assert/strict';
import { tools } from '../scripts/lib/calculators.mjs';

const e = tools['withdrawal-tax'];
const base = { status: 'single', income: 50000, amount: 20000, age: 50, exception: false, stateRate: 0 };
const run = o => e.estimate({ ...base, ...o });
const near = (a, b) => assert.ok(Math.abs(a - b) < 0.005, `${a} != ${b}`);

test('401(k) withdrawal tax matches hand calculations from the 2027 brackets', () => {
  // Single, $50,000 taxable + $20,000: $2,025 at 12% and $17,975 at 22% = $4,197.50; 10% additional tax $2,000.
  let r = run({});
  near(r.federal, 4197.5); near(r.penalty, 2000); near(r.total, 6197.5); near(r.net, 13802.5); near(r.withholding, 4000);
  assert.equal(r.breakdown.length, 2); near(r.effective, 0.309875);
  // IRS table check: single tax at $52,025 is $5,987; at $109,125 it is $5,987 + 22% x $57,100 = $18,549.
  near(e.tax(52025, e.TAX_RULES[2027].single), 5987); near(e.tax(109125, e.TAX_RULES[2027].single), 18549);
  // Exception and age 59½ remove the 10% additional tax.
  near(run({ exception: true }).penalty, 0); near(run({ age: 59.5 }).penalty, 0); near(run({ age: 59 }).penalty, 2000);
  // Married filing jointly: $80,000 + $30,000 = $24,050 at 12% and $5,950 at 22%.
  r = run({ status: 'marriedJoint', income: 80000, amount: 30000, age: 65 });
  near(r.federal, 24050 * 0.12 + 5950 * 0.22); near(r.penalty, 0);
  // Head of household from zero income: $18,250 at 10% + $1,750 at 12%.
  near(run({ status: 'headOfHousehold', income: 0, amount: 20000, age: 62 }).federal, 1825 + 210);
  // State estimate is a flat share of the withdrawal.
  near(run({ stateRate: 5 }).state, 1000);
  // Very large withdrawals reach 37% and stay finite.
  r = run({ income: 1000000, amount: 1000000, age: 70 });
  near(r.federal, 370000); assert.ok(Number.isFinite(r.total));
});

test('validation and text', () => {
  assert.equal(e.check({ ...base, amount: 0 }).amount, 'Enter a value from 0.01 to 100,000,000.');
  assert.equal(e.check({ ...base, age: NaN }).age, 'Enter a number.');
  assert.equal(e.check({ ...base, stateRate: 25 }).state, 'Enter a value from 0 to 20.');
  assert.deepEqual(Object.values(e.check(base)).filter(Boolean), []);
  assert.match(e.summary(base, run({})), /^Under these assumptions, a \$20,000\.00 withdrawal in 2027 could carry federal income tax of about \$4,197\.50, a 10% additional tax of \$2,000\.00, about \$6,197\.50 in total \(31\.0%\), leaving roughly \$13,802\.50\.$/);
  assert.equal(e.TAX_RULES[2027].single.standard, 16600); assert.equal(e.TAX_RULES[2027].marriedJoint.standard, 33200); assert.equal(e.TAX_RULES[2027].headOfHousehold.standard, 24925);
});
