// Fin Loom FERS basic annuity calculator. OPM formula: 1% of high-3 average salary per year of service, or 1.1% if retiring at 62 or older with 20 or more years.
(function (root) {
  'use strict';

  const kit = root.FinLoomCalc;
  const LIMITS = { high3: [1000, 10000000], years: [1, 50], age: [50, 80] };
  const pmt = (b, rate, n) => { const i = rate / 1200; return b <= 0 ? 0 : i === 0 ? b / n : b * i / (1 - Math.pow(1 + i, -n)); };
  const bal = (b, rate, n, k) => { const i = rate / 1200; const p = pmt(b, rate, n); return i === 0 ? b - p * k : b * Math.pow(1 + i, k) - p * (Math.pow(1 + i, k) - 1) / i; };
  const signed = v => `${v < 0 ? '−' : ''}${kit.money(Math.abs(v))}`;
  function calc(o) {
    const rate = o.age >= 62 && o.years >= 20 ? 0.011 : 0.01;
    const annual = o.high3 * rate * o.years;
    return { rate, annual, monthly: annual / 12, pct: rate * o.years };
  }
  function summary(o, r) {
    return `With a high-3 average salary of ${kit.money(o.high3)} and ${kit.number(o.years, 1)} years of service, retiring at ${o.age} uses the ${kit.number(r.rate * 100, 1)}% multiplier. The estimated FERS basic annuity is ${kit.money(r.annual)} a year, about ${kit.money(r.monthly)} a month, before any reductions or survivor benefit elections.`;
  }
  function outputs(o, r) {
    return { big: kit.money(r.monthly), annual: kit.money(r.annual), rate: `${kit.number(r.rate * 100, 1)}%`, pct: `${kit.number(r.pct * 100, 1)}%` };
  }

  function check(o) {
    const m = {}; for (const k of Object.keys(LIMITS)) m[k] = kit.range(o[k], ...LIMITS[k], { integer: ["age"].includes(k) });
    return m;
  }

  const engine = { LIMITS, pmt, bal, calc, summary, outputs, check };
  if (typeof module === 'object' && module.exports) module.exports = engine;
  if (typeof document === 'undefined') return;

  kit.register('fers-retirement', box => {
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
