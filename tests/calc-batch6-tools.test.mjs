import test from 'node:test';
import assert from 'node:assert/strict';
import { tools } from '../scripts/lib/calculators.mjs';

const near = (a, b, tol = 1e-6) => assert.ok(Math.abs(a - b) < tol, `${a} != ${b}`);

test('529 calculator: growth, qualified, nonqualified and custodial outcomes', () => {
  const e = tools['college-529'];
  const flat = e.compare({ start: 1000, monthly: 100, years: 2, ret: 0, gainsRate: 15, incomeRate: 22 });
  near(flat.balance, 3400); near(flat.growth, 0); near(flat.custodial, 3400); near(flat.nonqualified, 3400);
  const r = e.compare({ start: 5000, monthly: 200, years: 18, ret: 6, gainsRate: 15, incomeRate: 22 });
  near(r.contrib, 5000 + 200 * 216);
  near(r.custodial, r.balance - r.growth * 0.15); near(r.nonqualified, r.balance - r.growth * 0.32);
  assert.ok(r.edge > 0);
});

test('Stripe vs Square: published rates and plan fees', () => {
  const e = tools['processor-compare'];
  const o = { inCount: 1000, inAvg: 25, onCount: 200, onAvg: 60, api: false };
  near(e.cost(o, 'stripe').total, 1000 * (0.675 + 0.05) + 200 * (1.74 + 0.30));
  near(e.cost(o, 'square-free').total, 1000 * (0.65 + 0.15) + 200 * (1.98 + 0.30));
  near(e.cost(o, 'square-plus').total, 1000 * (0.625 + 0.15) + 200 * (1.74 + 0.30) + 49);
  near(e.cost({ ...o, api: true }, 'square-free').onFees, 200 * (1.74 + 0.30));
  assert.equal(e.compare(o).best.key, 'stripe');
});

test('USDT redemption: minimum, fee floor and percentage', () => {
  const e = tools['usdt-redemption'];
  assert.equal(e.redeem({ amount: 50000, spread: 0.1, withdraw: 0, firstTime: false }).eligible, false);
  near(e.redeem({ amount: 100000, spread: 0, withdraw: 0, firstTime: false }).fee, 1000);
  near(e.redeem({ amount: 5000000, spread: 0, withdraw: 0, firstTime: false }).fee, 5000);
  near(e.redeem({ amount: 100000, spread: 0, withdraw: 0, firstTime: true }).fee, 1150);
  near(e.redeem({ amount: 200000, spread: 0.5, withdraw: 20, firstTime: false }).exFee, 1020);
});

test('FedNow fees: 2026 schedule with and without discounts', () => {
  const e = tools['fednow-fees'];
  const o = { credit: 5000, ret: 20, rfp: 100, lmt: 4, rtns: 1, discount: true };
  near(e.fees(o).credit, 2500 * 0.045); near(e.fees(o).total, 112.5 + 0.9 + 1 + 4);
  near(e.fees({ ...o, credit: 2000 }).credit, 0);
  const full = e.fees({ ...o, discount: false }); near(full.credit, 225); near(full.participation, 25);
});
