import test from 'node:test';
import assert from 'node:assert/strict';
import { tools } from '../scripts/lib/calculators.mjs';

const near = (a, b, tol = 1e-6) => assert.ok(Math.abs(a - b) < tol, `${a} != ${b}`);

test('take-home pay: 2027 federal brackets and payroll taxes', () => {
  const e = tools['take-home-pay'];
  const r = e.calc({ salary: 75000, pretax: 5000, state: 4, periods: 26, status: 'single' });
  near(r.taxable, 53400); near(r.fed, 1280 + 4707 + 302.5); near(r.ss, 4650); near(r.med, 1087.5);
  near(e.calc({ salary: 300000, pretax: 0, state: 0, periods: 12, status: 'joint' }).ss, 192300 * 0.062);
  near(e.calc({ salary: 300000, pretax: 0, state: 0, periods: 12, status: 'joint' }).med, 300000 * 0.0145 + 100000 * 0.009);
});

test('social security benefits tax: IRS tiers', () => {
  const e = tools['ss-benefits-tax'];
  near(e.calc({ benefits: 24000, other: 30000, exempt: 0, status: 'single' }).taxable, 11300);
  near(e.calc({ benefits: 20000, other: 10000, exempt: 0, status: 'single' }).taxable, 0);
  near(e.calc({ benefits: 20000, other: 200000, exempt: 0, status: 'joint' }).taxable, 17000);
});

test('FERS and military multipliers', () => {
  near(tools['fers-retirement'].calc({ high3: 95000, years: 25, age: 62 }).annual, 26125);
  near(tools['fers-retirement'].calc({ high3: 95000, years: 25, age: 60 }).annual, 23750);
  near(tools['military-retirement'].calc({ high36: 7500, years: 20, plan: 'high3' }).monthly, 3750);
  near(tools['military-retirement'].calc({ high36: 7500, years: 20, plan: 'brs' }).monthly, 3000);
});

test('FHA MIP tiers', () => {
  const e = tools['fha-loan'];
  const r = e.calc({ price: 350000, down: 3.5, rate: 6.5, years: 30, tax: 0, insurance: 0 });
  assert.equal(r.bps, 55); near(r.ufmip, 337750 * 0.0175); assert.equal(r.duration, 'Mortgage term');
  const s = e.calc({ price: 350000, down: 10, rate: 6.5, years: 30, tax: 0, insurance: 0 });
  assert.equal(s.bps, 50); assert.equal(s.duration, '11 years');
  assert.equal(e.calc({ price: 1000000, down: 10, rate: 6, years: 30, tax: 0, insurance: 0 }).bps, 70);
});

test('reverse mortgage, gas fee and currency converter', () => {
  near(tools['reverse-mortgage'].calc({ value: 500000, limit: 1000000, plf: 45, mip: 2, costs: 6000, mortgage: 50000 }).net, 159000);
  near(tools['reverse-mortgage'].calc({ value: 2000000, limit: 1000000, plf: 50, mip: 0, costs: 0, mortgage: 0 }).principal, 500000);
  near(tools['eth-gas-fee'].calc({ gas: 21000, basefee: 10, tip: 1, price: 3000 }).eth, 0.000231);
  near(tools['currency-converter'].calc({ amount: 1000, rate: 0.92, fee: 1, flat: 0 }).net, 910.8);
});
