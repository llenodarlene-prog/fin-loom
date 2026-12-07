// Fin Loom Social Security benefits tax calculator. Uses the IRS Publication 915 base amounts ($25,000 single, $32,000 joint, $0 married filing separately living together) and the $34,000 / $44,000 thresholds, with up to 50% or 85% of benefits taxable.
(function (root) {
  'use strict';

  const kit = root.FinLoomCalc;
  const LIMITS = { benefits: [0, 1000000], other: [0, 100000000], exempt: [0, 100000000] };
  const pmt = (b, rate, n) => { const i = rate / 1200; return b <= 0 ? 0 : i === 0 ? b / n : b * i / (1 - Math.pow(1 + i, -n)); };
  const bal = (b, rate, n, k) => { const i = rate / 1200; const p = pmt(b, rate, n); return i === 0 ? b - p * k : b * Math.pow(1 + i, k) - p * (Math.pow(1 + i, k) - 1) / i; };
  const signed = v => `${v < 0 ? '−' : ''}${kit.money(Math.abs(v))}`;
  const T = { single: [25000, 34000], joint: [32000, 44000], separate: [0, 0] };
  function calc(o) {
    const [base, second] = T[o.status] || T.single;
    const prov = o.other + o.exempt + 0.5 * o.benefits;
    let taxable = 0;
    if (prov > base) {
      if (prov <= second) taxable = Math.min(0.5 * (prov - base), 0.5 * o.benefits);
      else taxable = Math.min(0.85 * o.benefits, 0.85 * (prov - second) + Math.min(0.5 * o.benefits, 0.5 * (second - base)));
    }
    return { prov, base, second, taxable, share: o.benefits > 0 ? taxable / o.benefits : 0 };
  }
  function summary(o, r) {
    return `With ${kit.money(o.benefits)} of Social Security benefits and ${kit.money(o.other + o.exempt)} of other income, your combined income for this test is ${kit.money(r.prov)}. About ${kit.money(r.taxable)} of benefits, or ${kit.number(r.share * 100, 1)}%, would be taxable income under the IRS formula.`;
  }
  function outputs(o, r) {
    return { big: kit.money(r.taxable), prov: kit.money(r.prov), share: `${kit.number(r.share * 100, 1)}%`, base: kit.money(r.base), second: kit.money(r.second) };
  }

  function check(o) {
    const m = {}; for (const k of Object.keys(LIMITS)) m[k] = kit.range(o[k], ...LIMITS[k], { integer: [].includes(k) });
    return m;
  }

  const engine = { LIMITS, pmt, bal, calc, summary, outputs, check };
  if (typeof module === 'object' && module.exports) module.exports = engine;
  if (typeof document === 'undefined') return;

  kit.register('ss-benefits-tax', box => {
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
