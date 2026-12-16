// Fin Loom Stripe vs Square monthly fee comparison. Applies each provider's published U.S. base rates
// (captured December 9, 2026 from stripe.com/pricing and Square's fee pages) to a month of in-person
// and online card sales, adds any monthly plan fee and ranks the options. Hardware, international,
// manual-entry, dispute and negotiated pricing are not included.
(function (root) {
  'use strict';

  const kit = root.FinLoomCalc;
  // [label, in-person %, in-person fixed, online %, online fixed, monthly plan fee]
  const PLANS = {
    stripe: ['Stripe (standard pricing)', 2.7, 0.05, 2.9, 0.30, 0],
    'square-free': ['Square Free', 2.6, 0.15, 3.3, 0.30, 0],
    'square-plus': ['Square Plus', 2.5, 0.15, 2.9, 0.30, 49],
    'square-premium': ['Square Premium', 2.4, 0.15, 2.9, 0.30, 149]
  };
  const LIMITS = { inCount: [0, 1000000], inAvg: [0, 1000000], onCount: [0, 1000000], onAvg: [0, 1000000] };

  function cost(o, key) {
    const [label, ip, ifx, op, ofx, plan] = PLANS[key];
    let opct = op; let ofix = ofx;
    if (key === 'square-free' && o.api) { opct = 2.9; ofix = 0.30; }
    const inFees = o.inCount * (o.inAvg * ip / 100 + ifx);
    const onFees = o.onCount * (o.onAvg * opct / 100 + ofix);
    const sales = o.inCount * o.inAvg + o.onCount * o.onAvg;
    const total = inFees + onFees + plan;
    return { key, label, inFees, onFees, plan, total, sales, effective: sales > 0 ? total / sales : 0 };
  }

  function compare(o) {
    const list = Object.keys(PLANS).map(k => cost(o, k)).sort((a, b) => a.total - b.total);
    return { list, best: list[0], worst: list[list.length - 1], sales: list[0].sales };
  }

  function summary(o, r) {
    if (r.sales <= 0) return 'Enter at least one sale to compare fees.';
    return `On ${kit.money(r.sales)} of monthly card sales, ${r.best.label} costs the least at ${kit.money(r.best.total)} a month, an effective rate of ${kit.percent(r.best.effective, 2)}. ${r.worst.label} costs the most at ${kit.money(r.worst.total)}, ${kit.money(r.worst.total - r.best.total)} more.`;
  }

  function outputs(o, r) {
    const by = Object.fromEntries(r.list.map(x => [x.key, kit.money(x.total)]));
    return { big: r.best.label, sales: kit.money(r.sales), stripe: by.stripe, squareFree: by['square-free'], squarePlus: by['square-plus'], squarePremium: by['square-premium'] };
  }

  function tableRows(o) {
    return compare(o).list.map(x => `<tr><th scope="row">${x.label}</th><td class="num">${kit.money(x.inFees)}</td><td class="num">${kit.money(x.onFees)}</td><td class="num">${kit.money(x.plan)}</td><td class="num">${kit.money(x.total)}</td><td class="num">${kit.percent(x.effective, 2)}</td></tr>`).join('');
  }

  function check(o) { return Object.fromEntries(Object.keys(LIMITS).map(k => [k, kit.range(o[k], ...LIMITS[k], k.endsWith('Count') ? { integer: true } : {})])); }

  const engine = { PLANS, LIMITS, cost, compare, summary, outputs, tableRows, check };
  if (typeof module === 'object' && module.exports) module.exports = engine;
  if (typeof document === 'undefined') return;

  kit.register('processor-compare', box => {
    const form = box.querySelector('form'); const f = n => form.elements[n];
    const run = () => {
      const o = Object.fromEntries(Object.keys(LIMITS).map(k => [k, kit.num(f(k))])); o.api = f('online').value === 'api';
      const msg = check(o);
      if (!kit.errors(form, Object.keys(LIMITS).map(k => [f(k), msg[k]]))) return;
      const r = compare(o); const values = outputs(o, r);
      box.querySelectorAll('[data-out]').forEach(el => { el.textContent = values[el.dataset.out]; });
      box.querySelector('[data-summary]').textContent = summary(o, r);
      box.querySelector('tbody').innerHTML = tableRows(o);
    };
    kit.live(form, run);
  });
})(typeof window === 'undefined' ? globalThis : window);
