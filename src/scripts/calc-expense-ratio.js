// Fin Loom expense ratio calculator: how two fee structures (fund expense ratio, platform fee and
// advisory fee) change an ending balance over time.
(function (root) {
  'use strict';

  const kit = root.FinLoomCalc;
  const LIMITS = { start: [0, 1000000000], monthly: [0, 10000000], years: [1, 60], rate: [-20, 30], fee: [0, 5], plat: [0, 3], adv: [0, 3] };

  // Monthly engine: growth at the equivalent monthly rate, then the combined fee (expense ratio plus
  // platform and advisory fees, each an annual % of the balance, divided by 12) is taken from the
  // balance, then the contribution is added at month end. Fees are split by type in proportion.
  function grow(o, feePct, platPct = 0, advPct = 0) {
    const g = Math.pow(1 + o.rate / 100, 1 / 12) - 1;
    const total = feePct + platPct + advPct;
    const f = total / 100 / 12;
    let balance = o.start;
    let fees = 0;
    const rows = [];
    for (let year = 1; year <= o.years; year += 1) {
      for (let m = 0; m < 12; m += 1) {
        balance *= 1 + g;
        const fee = balance * f;
        balance -= fee;
        fees += fee;
        balance += o.monthly;
      }
      rows.push({ year, balance, fees });
    }
    const share = x => (total > 0 ? fees * x / total : 0);
    return { balance, fees, fundFees: share(feePct), platformFees: share(platPct), advisoryFees: share(advPct), totalPct: total, rows };
  }

  function compare(o) {
    const a = grow(o, o.feeA, o.platA || 0, o.advA || 0);
    const b = grow(o, o.feeB, o.platB || 0, o.advB || 0);
    const contributions = o.start + o.monthly * 12 * o.years;
    return { a, b, contributions, gap: a.balance - b.balance, feeGap: b.fees - a.fees };
  }

  const pct = v => `${kit.number(v, 2)}%`;

  function summary(o, r) {
    const lower = r.gap >= 0 ? 'A' : 'B';
    return `With the same ${pct(o.rate)} assumed return before fees, Option ${lower} could end about ${kit.money(Math.abs(r.gap))} higher after ${o.years} years. Option A's total yearly cost of ${pct(r.a.totalPct)} comes to an estimated ${kit.money(r.a.fees)} in fees, against ${kit.money(r.b.fees)} for Option B at ${pct(r.b.totalPct)}. These are illustrations, not forecasts.`;
  }

  function outputs(r) {
    return {
      big: kit.money(Math.abs(r.gap)), balanceA: kit.money(r.a.balance), balanceB: kit.money(r.b.balance),
      feesA: kit.money(r.a.fees), feesB: kit.money(r.b.fees), contributions: kit.money(r.contributions),
      splitA: `${kit.money(r.a.fundFees)} / ${kit.money(r.a.platformFees)} / ${kit.money(r.a.advisoryFees)}`,
      splitB: `${kit.money(r.b.fundFees)} / ${kit.money(r.b.platformFees)} / ${kit.money(r.b.advisoryFees)}`
    };
  }

  function tableRows(r) {
    return r.a.rows.map((row, i) => `<tr><th scope="row">${row.year}</th><td class="num">${kit.money(row.balance)}</td><td class="num">${kit.money(row.fees)}</td><td class="num">${kit.money(r.b.rows[i].balance)}</td><td class="num">${kit.money(r.b.rows[i].fees)}</td><td class="num">${kit.money(row.balance - r.b.rows[i].balance)}</td></tr>`).join('');
  }

  function check(o) {
    return {
      start: kit.range(o.start, ...LIMITS.start), monthly: kit.range(o.monthly, ...LIMITS.monthly),
      years: kit.range(o.years, ...LIMITS.years, { integer: true }), rate: kit.range(o.rate, ...LIMITS.rate),
      feeA: kit.range(o.feeA, ...LIMITS.fee), feeB: kit.range(o.feeB, ...LIMITS.fee),
      platA: kit.range(o.platA, ...LIMITS.plat), platB: kit.range(o.platB, ...LIMITS.plat),
      advA: kit.range(o.advA, ...LIMITS.adv), advB: kit.range(o.advB, ...LIMITS.adv)
    };
  }

  const engine = { LIMITS, grow, compare, summary, outputs, tableRows, check };
  if (typeof module === 'object' && module.exports) module.exports = engine;
  if (typeof document === 'undefined') return;

  kit.register('expense-ratio', box => {
    const form = box.querySelector('form');
    const f = name => form.elements[name];
    const run = () => {
      const o = { start: kit.num(f('start')), monthly: kit.num(f('monthly')), years: kit.num(f('years')), rate: kit.num(f('rate')), feeA: kit.num(f('a')), feeB: kit.num(f('b')), platA: kit.num(f('pa')), platB: kit.num(f('pb')), advA: kit.num(f('va')), advB: kit.num(f('vb')) };
      const msg = check(o);
      if (!kit.errors(form, [[f('start'), msg.start], [f('monthly'), msg.monthly], [f('years'), msg.years], [f('rate'), msg.rate], [f('a'), msg.feeA], [f('b'), msg.feeB], [f('pa'), msg.platA], [f('pb'), msg.platB], [f('va'), msg.advA], [f('vb'), msg.advB]])) return;
      const r = compare(o);
      const values = outputs(r);
      box.querySelectorAll('[data-out]').forEach(el => { el.textContent = values[el.dataset.out]; });
      box.querySelector('[data-summary]').textContent = summary(o, r);
      box.querySelector('tbody').innerHTML = tableRows(r);
    };
    kit.live(form, run);
  });
})(typeof window === 'undefined' ? globalThis : window);
