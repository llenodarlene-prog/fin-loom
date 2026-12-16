// Fin Loom USDT redemption fee calculator. Tether's published direct-redemption terms (tether.to/en/fees,
// checked December 15, 2026): $100,000 minimum, fee = the greater of $1,000 or 0.1%, and a one-time
// 150 USDT verification fee for new accounts. The exchange route uses the spread and withdrawal fee the
// user enters, since exchange pricing varies by venue and moment.
(function (root) {
  'use strict';

  const kit = root.FinLoomCalc;
  const MIN = 100000; const FLOOR = 1000; const PCT = 0.001; const VERIFY = 150;
  const LIMITS = { amount: [1, 10000000000], spread: [0, 10], withdraw: [0, 10000] };

  function redeem(o) {
    const eligible = o.amount >= MIN;
    const fee = Math.max(FLOOR, o.amount * PCT) + (o.firstTime ? VERIFY : 0);
    const direct = eligible ? o.amount - fee : null;
    const exFee = o.amount * o.spread / 100 + o.withdraw;
    const exchange = o.amount - exFee;
    return { eligible, fee, direct, directRate: eligible ? fee / o.amount : null, exFee, exchange, exRate: exFee / o.amount };
  }

  function summary(o, r) {
    const ex = `Selling on an exchange at a ${kit.number(o.spread, 2)}% spread plus a ${kit.money(o.withdraw)} withdrawal fee leaves ${kit.money(r.exchange)}.`;
    if (!r.eligible) return `Tether's direct redemption needs at least ${kit.money(MIN)}, so ${kit.money(o.amount)} would go through an exchange or app. ${ex}`;
    return `Redeeming ${kit.money(o.amount)} of USDT directly with Tether costs ${kit.money(r.fee)} (${kit.percent(r.directRate, 3)}), leaving ${kit.money(r.direct)} before bank charges. ${ex}`;
  }

  function outputs(o, r) {
    return { big: r.eligible ? kit.money(r.direct) : 'Below $100,000 minimum', fee: r.eligible ? kit.money(r.fee) : 'Not eligible', directRate: r.eligible ? kit.percent(r.directRate, 3) : 'Not eligible', exchange: kit.money(r.exchange), exFee: kit.money(r.exFee) };
  }

  function tableRows(o) {
    return [100000, 250000, 500000, 1000000, 5000000, 20000000].map(a => { const r = redeem({ ...o, amount: a, firstTime: false }); return `<tr><th scope="row">${kit.money0(a)}</th><td class="num">${kit.money(r.fee)}</td><td class="num">${kit.percent(r.directRate, 3)}</td><td class="num">${kit.money(r.direct)}</td></tr>`; }).join('');
  }

  function check(o) { return Object.fromEntries(Object.keys(LIMITS).map(k => [k, kit.range(o[k], ...LIMITS[k])])); }

  const engine = { MIN, FLOOR, PCT, VERIFY, LIMITS, redeem, summary, outputs, tableRows, check };
  if (typeof module === 'object' && module.exports) module.exports = engine;
  if (typeof document === 'undefined') return;

  kit.register('usdt-redemption', box => {
    const form = box.querySelector('form'); const f = n => form.elements[n];
    const run = () => {
      const o = Object.fromEntries(Object.keys(LIMITS).map(k => [k, kit.num(f(k))])); o.firstTime = f('first').value === 'yes';
      const msg = check(o);
      if (!kit.errors(form, Object.keys(LIMITS).map(k => [f(k), msg[k]]))) return;
      const r = redeem(o); const values = outputs(o, r);
      box.querySelectorAll('[data-out]').forEach(el => { el.textContent = values[el.dataset.out]; });
      box.querySelector('[data-summary]').textContent = summary(o, r);
      box.querySelector('tbody').innerHTML = tableRows(o);
    };
    kit.live(form, run);
  });
})(typeof window === 'undefined' ? globalThis : window);
