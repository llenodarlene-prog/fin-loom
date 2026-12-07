// Fin Loom military retirement calculator. Under 10 U.S.C. 1409, the retired pay multiplier is 2.5% per year of creditable service for High-3, or 2% for members in the Blended Retirement System. Retired pay = multiplier × high-36 average monthly basic pay.
(function (root) {
  'use strict';

  const kit = root.FinLoomCalc;
  const LIMITS = { high36: [100, 100000], years: [20, 40] };
  const pmt = (b, rate, n) => { const i = rate / 1200; return b <= 0 ? 0 : i === 0 ? b / n : b * i / (1 - Math.pow(1 + i, -n)); };
  const bal = (b, rate, n, k) => { const i = rate / 1200; const p = pmt(b, rate, n); return i === 0 ? b - p * k : b * Math.pow(1 + i, k) - p * (Math.pow(1 + i, k) - 1) / i; };
  const signed = v => `${v < 0 ? '−' : ''}${kit.money(Math.abs(v))}`;
  function calc(o) {
    const per = o.plan === 'brs' ? 0.02 : 0.025; const mult = per * o.years;
    const monthly = o.high36 * mult;
    return { per, mult, monthly, annual: monthly * 12 };
  }
  function summary(o, r) {
    return `With ${kit.number(o.years, 1)} years of service and a high-36 average monthly basic pay of ${kit.money(o.high36)}, the ${o.plan === 'brs' ? 'Blended Retirement System' : 'High-3'} multiplier is ${kit.number(r.mult * 100, 1)}%. Estimated retired pay is ${kit.money(r.monthly)} a month, or ${kit.money(r.annual)} a year, before taxes and any elections.`;
  }
  function outputs(o, r) {
    return { big: kit.money(r.monthly), annual: kit.money(r.annual), mult: `${kit.number(r.mult * 100, 1)}%`, per: `${kit.number(r.per * 100, 1)}%` };
  }

  function check(o) {
    const m = {}; for (const k of Object.keys(LIMITS)) m[k] = kit.range(o[k], ...LIMITS[k], { integer: [].includes(k) });
    return m;
  }

  const engine = { LIMITS, pmt, bal, calc, summary, outputs, check };
  if (typeof module === 'object' && module.exports) module.exports = engine;
  if (typeof document === 'undefined') return;

  kit.register('military-retirement', box => {
    const form = box.querySelector('form'); const f = n => form.elements[n];
    const run = () => {
      const o = {}; Object.keys(LIMITS).forEach(k => { o[k] = kit.num(f(k)); }); o.plan = f('plan').value;
      const msg = check(o);
      if (!kit.errors(form, Object.keys(LIMITS).map(k => [f(k), msg[k]]))) return;
      const r = calc(o); const values = outputs(o, r);
      box.querySelectorAll('[data-out]').forEach(el => { el.textContent = values[el.dataset.out]; });
      box.querySelector('[data-summary]').textContent = summary(o, r);
    };
    kit.live(form, run);
  });
})(typeof window === 'undefined' ? globalThis : window);
