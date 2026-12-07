// Fin Loom take-home pay calculator for 2026. Federal income tax uses the 2026 brackets and standard deduction the IRS published for single and married filing jointly. Social Security is 6.2% up to the $184,500 wage base and Medicare 1.45%, plus 0.9% withheld on wages over $200,000. State tax is a flat rate you enter.
(function (root) {
  'use strict';

  const kit = root.FinLoomCalc;
  const LIMITS = { salary: [1000, 100000000], pretax: [0, 1000000], state: [0, 15], periods: [1, 52] };
  const pmt = (b, rate, n) => { const i = rate / 1200; return b <= 0 ? 0 : i === 0 ? b / n : b * i / (1 - Math.pow(1 + i, -n)); };
  const bal = (b, rate, n, k) => { const i = rate / 1200; const p = pmt(b, rate, n); return i === 0 ? b - p * k : b * Math.pow(1 + i, k) - p * (Math.pow(1 + i, k) - 1) / i; };
  const signed = v => `${v < 0 ? '−' : ''}${kit.money(Math.abs(v))}`;
  const BR = { single: { std: 16100, cuts: [12400, 50400, 105700, 201775, 256225, 640600] }, joint: { std: 32200, cuts: [24800, 100800, 211400, 403550, 512450, 768700] } };
  const RATES = [0.10, 0.12, 0.22, 0.24, 0.32, 0.35, 0.37];
  function fedTax(taxable, st) {
    const c = BR[st].cuts; let tax = 0; let prev = 0;
    for (let i = 0; i < RATES.length; i++) { const top = i < c.length ? c[i] : Infinity; if (taxable > prev) tax += (Math.min(taxable, top) - prev) * RATES[i]; prev = top; }
    return tax;
  }
  function calc(o) {
    const st = o.status === 'joint' ? 'joint' : 'single';
    const taxable = Math.max(o.salary - o.pretax - BR[st].std, 0);
    const fed = fedTax(taxable, st); const ss = Math.min(o.salary, 184500) * 0.062;
    const med = o.salary * 0.0145 + Math.max(o.salary - 200000, 0) * 0.009;
    const stateTax = Math.max(o.salary - o.pretax, 0) * o.state / 100;
    const net = o.salary - o.pretax - fed - ss - med - stateTax;
    return { taxable, fed, ss, med, stateTax, net, per: net / o.periods, eff: o.salary > 0 ? (fed + ss + med + stateTax) / o.salary : 0 };
  }
  function summary(o, r) {
    return `On a ${kit.money(o.salary)} salary with ${kit.money(o.pretax)} of pre-tax deductions, estimated 2026 federal income tax is ${kit.money(r.fed)}, Social Security ${kit.money(r.ss)}, Medicare ${kit.money(r.med)} and state tax ${kit.money(r.stateTax)}. Take-home pay is about ${kit.money(r.net)} a year, or ${kit.money(r.per)} per paycheck over ${o.periods} pay periods.`;
  }
  function outputs(o, r) {
    return { big: kit.money(r.per), net: kit.money(r.net), fed: kit.money(r.fed), ss: kit.money(r.ss), med: kit.money(r.med), stateTax: kit.money(r.stateTax), eff: `${kit.number(r.eff * 100, 1)}%` };
  }

  function check(o) {
    const m = {}; for (const k of Object.keys(LIMITS)) m[k] = kit.range(o[k], ...LIMITS[k], { integer: ["periods"].includes(k) });
    return m;
  }

  const engine = { LIMITS, pmt, bal, calc, summary, outputs, check };
  if (typeof module === 'object' && module.exports) module.exports = engine;
  if (typeof document === 'undefined') return;

  kit.register('take-home-pay', box => {
    const form = box.querySelector('form'); const f = n => form.elements[n];
    const run = () => {
      const o = {}; Object.keys(LIMITS).forEach(k => { o[k] = kit.num(f(k)); }); o.status = f('status').value;
      const msg = check(o);
      if (!kit.errors(form, Object.keys(LIMITS).map(k => [f(k), msg[k]]))) return;
      const r = calc(o); const values = outputs(o, r);
      box.querySelectorAll('[data-out]').forEach(el => { el.textContent = values[el.dataset.out]; });
      box.querySelector('[data-summary]').textContent = summary(o, r);
    };
    kit.live(form, run);
  });
})(typeof window === 'undefined' ? globalThis : window);
