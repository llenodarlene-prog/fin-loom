// Fin Loom Ethereum gas fee calculator. Fee in ETH = gas used × (base fee + priority fee) in gwei ÷ 1,000,000,000. Fee in dollars = fee in ETH × ETH price. You enter current values from a block explorer or wallet.
(function (root) {
  'use strict';

  const kit = root.FinLoomCalc;
  const LIMITS = { gas: [21000, 30000000], basefee: [0, 10000], tip: [0, 10000], price: [0, 1000000] };
  const pmt = (b, rate, n) => { const i = rate / 1200; return b <= 0 ? 0 : i === 0 ? b / n : b * i / (1 - Math.pow(1 + i, -n)); };
  const bal = (b, rate, n, k) => { const i = rate / 1200; const p = pmt(b, rate, n); return i === 0 ? b - p * k : b * Math.pow(1 + i, k) - p * (Math.pow(1 + i, k) - 1) / i; };
  const signed = v => `${v < 0 ? '−' : ''}${kit.money(Math.abs(v))}`;
  function calc(o) {
    const gwei = o.gas * (o.basefee + o.tip); const eth = gwei / 1e9;
    return { gwei, eth, usd: eth * o.price };
  }
  function summary(o, r) {
    return `A transaction using ${kit.number(o.gas, 0)} gas at ${kit.number(o.basefee, 2)} gwei base fee plus ${kit.number(o.tip, 2)} gwei priority fee costs ${kit.number(r.eth, 6)} ETH, about ${kit.money(r.usd)} at an ETH price of ${kit.money(o.price)}.`;
  }
  function outputs(o, r) {
    return { big: kit.money(r.usd), eth: `${kit.number(r.eth, 6)} ETH`, gwei: `${kit.number(r.gwei, 0)} gwei` };
  }

  function check(o) {
    const m = {}; for (const k of Object.keys(LIMITS)) m[k] = kit.range(o[k], ...LIMITS[k], { integer: ["gas"].includes(k) });
    return m;
  }

  const engine = { LIMITS, pmt, bal, calc, summary, outputs, check };
  if (typeof module === 'object' && module.exports) module.exports = engine;
  if (typeof document === 'undefined') return;

  kit.register('eth-gas-fee', box => {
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
