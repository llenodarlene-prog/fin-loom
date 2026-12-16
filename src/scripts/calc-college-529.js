// Fin Loom 529 vs custodial account calculator. Grows a starting balance plus monthly contributions at
// a user-entered annual return (monthly compounding, end-of-month contributions). Then compares three
// exits: a qualified 529 withdrawal (earnings federally tax-free), a nonqualified 529 withdrawal
// (earnings taxed at the user's income tax rate plus the 10% additional federal tax), and a custodial
// (UGMA/UTMA) account whose gain is taxed at the user-entered capital gains rate when sold. Ongoing
// taxes on custodial dividends, state taxes and fees are not modeled.
(function (root) {
  'use strict';

  const kit = root.FinLoomCalc;
  const LIMITS = { start: [0, 10000000], monthly: [0, 100000], years: [1, 40], ret: [-10, 20], gainsRate: [0, 50], incomeRate: [0, 60] };

  function grow(o) {
    const i = o.ret / 100 / 12; let bal = o.start; const rows = [];
    for (let y = 1; y <= o.years; y++) {
      for (let m = 0; m < 12; m++) bal = bal * (1 + i) + o.monthly;
      const contrib = o.start + o.monthly * 12 * y; rows.push({ year: y, contrib, balance: bal, growth: bal - contrib });
    }
    return rows;
  }

  function compare(o) {
    const rows = grow(o); const last = rows[rows.length - 1];
    const gain = Math.max(0, last.growth);
    const qualified = last.balance;
    const nonqualified = last.balance - gain * (o.incomeRate / 100 + 0.10);
    const custodial = last.balance - gain * (o.gainsRate / 100);
    return { rows, balance: last.balance, contrib: last.contrib, growth: last.growth, qualified, nonqualified, custodial, edge: qualified - custodial };
  }

  function summary(o, r) {
    return `${kit.money(o.start)} plus ${kit.money(o.monthly)} a month at ${kit.number(o.ret, 2)}% for ${o.years} years grows to ${kit.money(r.balance)}, including ${kit.money(r.growth)} of growth. Used for qualified education costs, a 529 keeps all of it from federal tax. In a custodial account taxed at ${kit.number(o.gainsRate, 1)}% on the gain, ${kit.money(r.custodial)} would be left after selling, ${kit.money(r.edge)} less.`;
  }

  function outputs(o, r) { return { big: kit.money(r.qualified), contrib: kit.money(r.contrib), growth: kit.money(r.growth), custodial: kit.money(r.custodial), nonqualified: kit.money(r.nonqualified), edge: kit.money(r.edge) }; }

  function tableRows(o) {
    return compare(o).rows.map(x => { const g = Math.max(0, x.growth); return `<tr><th scope="row">${x.year}</th><td class="num">${kit.money(x.contrib)}</td><td class="num">${kit.money(x.balance)}</td><td class="num">${kit.money(x.balance - g * o.gainsRate / 100)}</td></tr>`; }).join('');
  }

  function check(o) { return Object.fromEntries(Object.keys(LIMITS).map(k => [k, kit.range(o[k], ...LIMITS[k], k === 'years' ? { integer: true } : {})])); }

  const engine = { LIMITS, grow, compare, summary, outputs, tableRows, check };
  if (typeof module === 'object' && module.exports) module.exports = engine;
  if (typeof document === 'undefined') return;

  kit.register('college-529', box => {
    const form = box.querySelector('form'); const f = n => form.elements[n];
    const run = () => {
      const o = Object.fromEntries(Object.keys(LIMITS).map(k => [k, kit.num(f(k))]));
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
