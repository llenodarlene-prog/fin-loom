// Fin Loom currency converter. Converted amount = amount × exchange rate you enter, with an optional percentage fee or markup applied by a bank or transfer service.
(function (root) {
  'use strict';

  const kit = root.FinLoomCalc;
  const LIMITS = { amount: [0.01, 1000000000], rate: [0.000001, 1000000], fee: [0, 20], flat: [0, 100000] };
  const pmt = (b, rate, n) => { const i = rate / 1200; return b <= 0 ? 0 : i === 0 ? b / n : b * i / (1 - Math.pow(1 + i, -n)); };
  const bal = (b, rate, n, k) => { const i = rate / 1200; const p = pmt(b, rate, n); return i === 0 ? b - p * k : b * Math.pow(1 + i, k) - p * (Math.pow(1 + i, k) - 1) / i; };
  const signed = v => `${v < 0 ? '−' : ''}${kit.money(Math.abs(v))}`;
  function calc(o) {
    const after = Math.max(o.amount - o.flat, 0); const gross = after * o.rate; const feeAmt = gross * o.fee / 100;
    return { gross, feeAmt, net: gross - feeAmt, effective: o.amount > 0 ? (gross - feeAmt) / o.amount : 0 };
  }
  function summary(o, r) {
    return `Converting ${kit.number(o.amount, 2)} at a rate of ${kit.number(o.rate, 6)}, after a flat fee of ${kit.number(o.flat, 2)} and a ${kit.number(o.fee, 2)}% markup, gives about ${kit.number(r.net, 2)} in the target currency. The effective rate is ${kit.number(r.effective, 6)}.`;
  }
  function outputs(o, r) {
    return { big: kit.number(r.net, 2), gross: kit.number(r.gross, 2), feeAmt: kit.number(r.feeAmt, 2), effective: kit.number(r.effective, 6) };
  }

  function check(o) {
    const m = {}; for (const k of Object.keys(LIMITS)) m[k] = kit.range(o[k], ...LIMITS[k], { integer: [].includes(k) });
    return m;
  }

  const engine = { LIMITS, pmt, bal, calc, summary, outputs, check };
  if (typeof module === 'object' && module.exports) module.exports = engine;
  if (typeof document === 'undefined') return;

  kit.register('currency-converter', box => {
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
