// Fin Loom FedNow fee estimator. Uses the Federal Reserve's FedNow Service 2026 fee schedule
// (frbservices.org, effective January 1, 2026): $0.045 per credit transfer and per return sent,
// $0.01 per request for payment, $1.00 per liquidity management transfer, a $25 monthly participation
// fee per routing number discounted to $0 in 2026, and a 2026 discount of $0.045 on up to 2,500
// credit transfers a month. On-us items are free and are not modeled separately. These are fees the
// Fed charges banks; what a bank charges its customers is set by the bank.
(function (root) {
  'use strict';

  const kit = root.FinLoomCalc;
  const FEES = { credit: 0.045, ret: 0.045, rfp: 0.01, lmt: 1, participation: 25, discountCap: 2500 };
  const LIMITS = { credit: [0, 100000000], ret: [0, 10000000], rfp: [0, 10000000], lmt: [0, 100000], rtns: [1, 100] };

  function fees(o) {
    const discounted = o.discount ? Math.min(o.credit, FEES.discountCap) : 0;
    const credit = (o.credit - discounted) * FEES.credit;
    const ret = o.ret * FEES.ret; const rfp = o.rfp * FEES.rfp; const lmt = o.lmt * FEES.lmt;
    const participation = o.discount ? 0 : FEES.participation * o.rtns;
    const total = credit + ret + rfp + lmt + participation;
    return { discounted, credit, ret, rfp, lmt, participation, total, perPayment: o.credit > 0 ? total / o.credit : 0, annual: total * 12 };
  }

  function summary(o, r) {
    return `${kit.number(o.credit)} FedNow credit transfers a month${o.discount ? `, with ${kit.number(r.discounted)} covered by the 2026 discount,` : ''} plus the other items entered come to ${kit.money(r.total)} a month in Fed fees, about ${kit.money(r.annual)} a year. That is ${kit.money(r.perPayment)} per credit transfer sent.`;
  }

  function outputs(o, r) { return { big: kit.money(r.total), credit: kit.money(r.credit), other: kit.money(r.ret + r.rfp + r.lmt), participation: kit.money(r.participation), perPayment: kit.money(r.perPayment), annual: kit.money(r.annual) }; }

  function tableRows(o) {
    return [1000, 2500, 5000, 10000, 50000, 100000].map(n => { const r = fees({ ...o, credit: n }); return `<tr><th scope="row">${kit.number(n)}</th><td class="num">${kit.money(r.credit)}</td><td class="num">${kit.money(r.total)}</td><td class="num">${kit.money(r.perPayment)}</td></tr>`; }).join('');
  }

  function check(o) { return Object.fromEntries(Object.keys(LIMITS).map(k => [k, kit.range(o[k], ...LIMITS[k], { integer: true })])); }

  const engine = { FEES, LIMITS, fees, summary, outputs, tableRows, check };
  if (typeof module === 'object' && module.exports) module.exports = engine;
  if (typeof document === 'undefined') return;

  kit.register('fednow-fees', box => {
    const form = box.querySelector('form'); const f = n => form.elements[n];
    const run = () => {
      const o = Object.fromEntries(Object.keys(LIMITS).map(k => [k, kit.num(f(k))])); o.discount = f('year').value === '2026';
      const msg = check(o);
      if (!kit.errors(form, Object.keys(LIMITS).map(k => [f(k), msg[k]]))) return;
      const r = fees(o); const values = outputs(o, r);
      box.querySelectorAll('[data-out]').forEach(el => { el.textContent = values[el.dataset.out]; });
      box.querySelector('[data-summary]').textContent = summary(o, r);
      box.querySelector('tbody').innerHTML = tableRows(o);
    };
    kit.live(form, run);
  });
})(typeof window === 'undefined' ? globalThis : window);
