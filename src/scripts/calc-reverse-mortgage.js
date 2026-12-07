// Fin Loom reverse mortgage (HECM) estimator. Principal limit = the lesser of home value and the HECM lending limit, times the principal limit factor from your lender. Net available = principal limit minus upfront mortgage insurance, closing costs and any existing mortgage payoff.
(function (root) {
  'use strict';

  const kit = root.FinLoomCalc;
  const LIMITS = { value: [10000, 100000000], limit: [10000, 100000000], plf: [10, 80], mip: [0, 3], costs: [0, 1000000], mortgage: [0, 100000000] };
  const pmt = (b, rate, n) => { const i = rate / 1200; return b <= 0 ? 0 : i === 0 ? b / n : b * i / (1 - Math.pow(1 + i, -n)); };
  const bal = (b, rate, n, k) => { const i = rate / 1200; const p = pmt(b, rate, n); return i === 0 ? b - p * k : b * Math.pow(1 + i, k) - p * (Math.pow(1 + i, k) - 1) / i; };
  const signed = v => `${v < 0 ? '−' : ''}${kit.money(Math.abs(v))}`;
  function calc(o) {
    const mca = Math.min(o.value, o.limit); const principal = mca * o.plf / 100; const upfront = mca * o.mip / 100;
    const net = principal - upfront - o.costs - o.mortgage;
    return { mca, principal, upfront, net };
  }
  function summary(o, r) {
    return `With a home value of ${kit.money(o.value)} and a lending limit of ${kit.money(o.limit)}, the amount used is ${kit.money(r.mca)}. A ${kit.number(o.plf, 1)}% principal limit factor gives a principal limit of ${kit.money(r.principal)}. After upfront mortgage insurance, closing costs and paying off ${kit.money(o.mortgage)}, about ${signed(r.net)} could be available.`;
  }
  function outputs(o, r) {
    return { big: signed(r.net), mca: kit.money(r.mca), principal: kit.money(r.principal), upfront: kit.money(r.upfront), payoff: kit.money(o.mortgage) };
  }

  function check(o) {
    const m = {}; for (const k of Object.keys(LIMITS)) m[k] = kit.range(o[k], ...LIMITS[k], { integer: [].includes(k) });
    return m;
  }

  const engine = { LIMITS, pmt, bal, calc, summary, outputs, check };
  if (typeof module === 'object' && module.exports) module.exports = engine;
  if (typeof document === 'undefined') return;

  kit.register('reverse-mortgage', box => {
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
