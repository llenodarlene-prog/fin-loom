// Fin Loom FHA loan calculator for mortgages longer than 15 years. Upfront MIP is 1.75% of the base loan amount. Annual MIP follows HUD Mortgagee Letter 2023-05: 50, 55, 70 or 75 basis points depending on loan size and loan-to-value, paid for 11 years or the mortgage term.
(function (root) {
  'use strict';

  const kit = root.FinLoomCalc;
  const LIMITS = { price: [10000, 100000000], down: [3.5, 100], rate: [0, 20], years: [16, 30], tax: [0, 10], insurance: [0, 100000] };
  const pmt = (b, rate, n) => { const i = rate / 1200; return b <= 0 ? 0 : i === 0 ? b / n : b * i / (1 - Math.pow(1 + i, -n)); };
  const bal = (b, rate, n, k) => { const i = rate / 1200; const p = pmt(b, rate, n); return i === 0 ? b - p * k : b * Math.pow(1 + i, k) - p * (Math.pow(1 + i, k) - 1) / i; };
  const signed = v => `${v < 0 ? '−' : ''}${kit.money(Math.abs(v))}`;
  function calc(o) {
    const base = o.price * (1 - o.down / 100); const ltv = base / o.price; const big = base > 726200;
    const bps = ltv <= 0.90 ? (big ? 70 : 50) : ltv <= 0.95 ? (big ? 70 : 50) : (big ? 75 : 55);
    const duration = ltv <= 0.90 ? '11 years' : 'Mortgage term';
    const ufmip = base * 0.0175; const loan = base + ufmip; const n = o.years * 12;
    const pi = pmt(loan, o.rate, n); const mip = base * bps / 10000 / 12;
    const taxM = o.price * o.tax / 1200; const insM = o.insurance / 12;
    return { base, ltv, bps, duration, ufmip, loan, pi, mip, taxM, insM, total: pi + mip + taxM + insM };
  }
  function summary(o, r) {
    return `With ${kit.number(o.down, 1)}% down on ${kit.money(o.price)}, the base loan is ${kit.money(r.base)}. Adding the 1.75% upfront MIP of ${kit.money(r.ufmip)} makes the loan ${kit.money(r.loan)}. Annual MIP is ${r.bps} basis points (${kit.money(r.mip)} a month), and the estimated total monthly payment is ${kit.money(r.total)}.`;
  }
  function outputs(o, r) {
    return { big: kit.money(r.total), pi: kit.money(r.pi), mip: kit.money(r.mip), ufmip: kit.money(r.ufmip), loan: kit.money(r.loan), bps: `${r.bps} bps (${kit.number(r.bps / 100, 2)}%)`, duration: r.duration, taxIns: kit.money(r.taxM + r.insM) };
  }

  function check(o) {
    const m = {}; for (const k of Object.keys(LIMITS)) m[k] = kit.range(o[k], ...LIMITS[k], { integer: ["years"].includes(k) });
    return m;
  }

  const engine = { LIMITS, pmt, bal, calc, summary, outputs, check };
  if (typeof module === 'object' && module.exports) module.exports = engine;
  if (typeof document === 'undefined') return;

  kit.register('fha-loan', box => {
    const form = box.querySelector('form'); const f = n => form.elements[n];
    const run = () => {
      const o = {}; Object.keys(LIMITS).forEach(k => { o[k] = kit.num(f(k)); }); 
      const msg = check(o);
      if (!kit.errors(form, Object.keys(LIMITS).map(k => [f(k), msg[k]]))) return;
      const r = calc(o); const values = outputs(o, r);
      box.querySelectorAll('[data-out]').forEach(el => { el.textContent = values[el.dataset.out]; });
      box.querySelector('[data-summary]').textContent = summary(o, r);
    };
    kit.live(form, run);
  });
})(typeof window === 'undefined' ? globalThis : window);
