import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { tools, engine } from '../scripts/lib/calculators.mjs';

// Runs PHP code with the given JSON on stdin and returns its JSON output.
const php = (code, input) => JSON.parse(execFileSync('php', ['-r', code], { input: JSON.stringify(input), encoding: 'utf8' }));
const runPhp = (id, inputs) => php(`$c = require 'src/mcp/calculators.php'; $in = json_decode(stream_get_contents(STDIN), true); echo json_encode(($c[$in['id']]['run'])($in['o']));`, { id, o: inputs });
const near = (a, b, label) => assert.ok(a === b || Math.abs(a - b) <= 1e-9 * Math.max(1, Math.abs(b)), `${label}: PHP ${a} != JS ${b}`);

const cases = {
  mortgage: [e => e.calc, [{ price: 400000, down: 10, rate: 6.5, years: 30, tax: 1.1, insurance: 1800, hoa: 0, pmi: 0.5 }, { price: 250000, down: 25, rate: 0, years: 15, tax: 0, insurance: 0, hoa: 120, pmi: 1 }, { price: 100000, down: 100, rate: 7, years: 30, tax: 1, insurance: 900, hoa: 0, pmi: 0.5 }]],
  'loan-payment': [e => e.schedule, [{ amount: 25000, rate: 8.9, years: 5 }, { amount: 1000, rate: 0, years: 0.5 }, { amount: 300000, rate: 39.9, years: 40 }]],
  cagr: [e => e.cagr, [{ begin: 1000, end: 2500, years: 7 }, { begin: 5000, end: 3000, years: 2.5 }, { begin: 10, end: 10, years: 1 }]],
  'rule-of-72': [e => e.rule, [{ rate: 6, years: 10 }, { rate: 0.1, years: 100 }, { rate: 100, years: 0.5 }]],
  roi: [e => e.calc, [{ cost: 1000, extra: 50, final: 1600, years: 3 }, { cost: 2000, extra: 0, final: 0, years: 1 }, { cost: 500, extra: 25, final: 400, years: 0.5 }]],
  'investment-growth': [e => o => e.growth(o), [{ start: 10000, monthly: 500, rate: 7, years: 30, increase: 2, inflation: 2.5, timing: 'end' }, { start: 0, monthly: 100, rate: -10, years: 5, increase: 0, inflation: 0, timing: 'start' }, { start: 1000, monthly: 0, rate: 0, years: 1, increase: 0, inflation: 0, timing: 'end' }]],
  'sba-loan': [e => e.calc, [{ amount: 500000, rate: 10.5, years: 10, fee: 3.5, other: 2500 }, { amount: 1000, rate: 0, years: 1, fee: 0, other: 0 }]],
  'car-refinance': [e => e.calc, [{ balance: 22000, rate: 9.5, months: 48, newRate: 6.2, newMonths: 60, fees: 300 }, { balance: 500, rate: 0, months: 1, newRate: 0, newMonths: 6, fees: 0 }]],
  'commercial-mortgage': [e => e.calc, [{ value: 2000000, ltv: 70, rate: 7.25, amort: 25, term: 10, noi: 180000 }, { value: 10000, ltv: 10, rate: 0, amort: 5, term: 40, noi: 0 }]],
  'home-equity-loan': [e => e.calc, [{ value: 450000, mortgage: 250000, cltv: 85, amount: 60000, rate: 8.5, years: 15 }, { value: 10000, mortgage: 20000, cltv: 10, amount: 100, rate: 0, years: 1 }]],
  'commercial-loan': [e => e.calc, [{ amount: 750000, rate: 8, amort: 20, term: 5 }, { amount: 1000, rate: 0, amort: 1, term: 40 }]],
  'interest-only-loan': [e => e.calc, [{ amount: 400000, rate: 6.75, ioYears: 10, years: 30 }, { amount: 1000, rate: 0, ioYears: 1, years: 2 }]],
  'fha-loan': [e => e.calc, [{ price: 350000, down: 3.5, rate: 6.25, years: 30, tax: 1.2, insurance: 1500 }, { price: 900000, down: 8, rate: 0, years: 16, tax: 0, insurance: 0 }, { price: 800000, down: 5, rate: 7, years: 30, tax: 1, insurance: 2000 }]],
  'home-affordability': [e => e.calc, [{ income: 120000, debts: 600, down: 60000, rate: 6.5, years: 30, tax: 1.1, insurance: 1800, front: 28, back: 36 }, { income: 1000, debts: 1000000, down: 0, rate: 0, years: 5, tax: 0, insurance: 0, front: 10, back: 10 }]],
  'business-valuation': [e => e.calc, [{ earnings: 500000, multiple: 4.5, ret: 20, growth: 3, cash: 100000, debt: 250000 }, { earnings: 1, multiple: 0.5, ret: 5, growth: 10, cash: 0, debt: 0 }]],
  'reverse-mortgage': [e => e.calc, [{ value: 500000, limit: 1209750, plf: 45, mip: 2, costs: 6000, mortgage: 50000 }, { value: 2000000, limit: 10000, plf: 10, mip: 0, costs: 0, mortgage: 0 }]],
  'sales-tax': [e => e.tax, [{ amount: 100, rate: 8.25, mode: 'add' }, { amount: 108.25, rate: 8.25, mode: 'remove' }, { amount: 0, rate: 0, mode: 'remove' }]],
  'mortgage-recast': [e => e.recast, [{ balance: 300000, rate: 6.5, remaining: 25, lump: 50000, fee: 250 }, { balance: 1000, rate: 0, remaining: 1, lump: 0, fee: 0 }, { balance: 200000, rate: 4, remaining: 12.5, lump: 199999, fee: 500 }]],
  'profit-margin': [e => e.margin, [{ cost: 40, price: 65, units: 1000, target: 45 }, { cost: 0, price: 0.01, units: 1, target: 0 }, { cost: 90, price: 60, units: 10, target: 99 }]],
  'position-size': [e => e.size, [{ account: 50000, risk: 1, entry: 50, stop: 47.5, target: 57.5 }, { account: 10000, risk: 2, entry: 20, stop: 22, target: 0 }, { account: 1, risk: 0.01, entry: 1000000, stop: 0.0001, target: 0 }]],
  refinance: [e => e.refi, [{ balance: 300000, rate: 7.5, remaining: 27, newRate: 6.25, term: 30, costs: 6000, roll: false }, { balance: 300000, rate: 7.5, remaining: 27, newRate: 6.25, term: 30, costs: 6000, roll: true }, { balance: 1000, rate: 0, remaining: 1, newRate: 0, term: 1, costs: 0, roll: false }, { balance: 200000, rate: 5, remaining: 20, newRate: 6, term: 30, costs: 0, roll: false }]],
  'crypto-profit': [e => e.profit, [{ invest: 1000, buy: 30000, sell: 45000, buyFee: 0.5, sellFee: 0.5 }, { invest: 0.01, buy: 0.00000001, sell: 0, buyFee: 10, sellFee: 10 }]],
  'personal-loan': [e => e.loan, [{ amount: 15000, rate: 11.9, years: 3, fee: 5 }, { amount: 100, rate: 0, years: 0.5, fee: 0 }, { amount: 50000, rate: 35.99, years: 10, fee: 15 }]],
  'auto-loan': [e => e.loan, [{ price: 35000, down: 5000, trade: 8000, tax: 7, fees: 800, rate: 7.5, years: 6 }, { price: 100, down: 100, trade: 0, tax: 0, fees: 0, rate: 0, years: 0.5 }]],
  'boat-loan': [e => e.loan, [{ price: 60000, down: 12000, trade: 5000, tax: 6, fees: 1200, rate: 8.75, years: 15 }]],
  'land-loan': [e => e.loan, [{ price: 120000, down: 30000, trade: 0, tax: 0, fees: 2500, rate: 9, years: 20 }, { price: 50000, down: 0, trade: 10000, tax: 5, fees: 0, rate: 0, years: 30 }]],
  'mobile-home-loan': [e => e.loan, [{ price: 90000, down: 9000, trade: 2000, tax: 4, fees: 1500, rate: 8.5, years: 20 }]],
  'motorcycle-loan': [e => e.loan, [{ price: 18000, down: 2000, trade: 3000, tax: 6.5, fees: 400, rate: 9.9, years: 4.5 }]],
  'dividend-yield': [e => e.yieldCalc, [{ price: 52.3, dividend: 0.48, frequency: 4, invest: 10000 }, { price: 0.01, dividend: 0, frequency: 1, invest: 0 }]],
  'salary-hourly': [e => e.convert, [{ salary: 75000, hours: 40, days: 5, weeks: 52, pto: 15 }, { salary: 1, hours: 1, days: 7, weeks: 1, pto: 7 }]],
  'rental-property': [e => e.rental, [{ price: 300000, down: 25, rate: 7, term: 30, closing: 9000, rent: 2400, vacancy: 5, taxes: 3600, insurance: 1400, hoa: 0, maintenance: 8, management: 10 }, { price: 1000, down: 100, rate: 0, term: 1, closing: 0, rent: 0, vacancy: 0, taxes: 0, insurance: 0, hoa: 0, maintenance: 0, management: 0 }, { price: 200000, down: 0, rate: 0, term: 15, closing: 0, rent: 1500, vacancy: 100, taxes: 2000, insurance: 800, hoa: 50, maintenance: 5, management: 8 }]],
  'options-profit': [e => e.calc, [{ kind: 'call', strike: 100, premium: 3.5, contracts: 2, price: 110, fees: 2.6 }, { kind: 'put', strike: 100, premium: 3.5, contracts: 2, price: 90, fees: 2.6 }, { kind: 'put', strike: 50, premium: 0, contracts: 1, price: 60, fees: 0 }]],
  '401k': [e => e.calc, [{ age: 30, retire: 65, salary: 70000, balance: 25000, contrib: 8, match: 50, matchLimit: 6, raise: 3, ret: 7 }, { age: 16, retire: 30, salary: 1000, balance: 0, contrib: 0, match: 0, matchLimit: 0, raise: 0, ret: 0 }]],
  '401k-loan': [e => e.loan, [{ vested: 80000, amount: 20000, rate: 8.5, years: 5, market: 7, freq: 26, home: false }, { vested: 15000, amount: 10000, rate: 0, years: 15, market: -5, freq: 12, home: true }, { vested: 200000, amount: 50000, rate: 9, years: 3, market: 0, freq: 52, home: false }]],
  'debt-consolidation': [e => e.calc, [{ b1: 8000, r1: 24.99, p1: 250, b2: 4000, r2: 19.9, p2: 150, b3: 0, r3: 0, p3: 0, rate: 11, years: 4, fee: 5 }, { b1: 5000, r1: 30, p1: 100, b2: 0, r2: 0, p2: 0, b3: 0, r3: 0, p3: 0, rate: 12, years: 3, fee: 0 }, { b1: 1000, r1: 0, p1: 100, b2: 2000, r2: 10, p2: 300, b3: 500, r3: 5, p3: 50, rate: 0, years: 1, fee: 15 }]],
  pension: [e => e.calc, [{ monthly: 2000, lump: 350000, years: 25, ret: 5, cola: 2 }, { monthly: 1, lump: 1, years: 1, ret: 0, cola: 0 }, { monthly: 500, lump: 1000000, years: 10, ret: 6, cola: 0 }]],
  'rent-vs-buy': [e => e.calc, [{ rent: 2200, rentGrowth: 3, price: 450000, down: 20, rate: 6.5, years: 7, tax: 1.1, upkeep: 1, growth: 3, invest: 6, sell: 6 }, { rent: 0, rentGrowth: 0, price: 10000, down: 100, rate: 0, years: 30, tax: 0, upkeep: 0, growth: -10, invest: 0, sell: 15 }]],
  'fers-retirement': [e => e.calc, [{ high3: 95000, years: 30, age: 62 }, { high3: 60000, years: 19.5, age: 65 }, { high3: 1000, years: 1, age: 50 }]],
  'military-retirement': [e => e.calc, [{ high36: 7500, years: 20, plan: 'high3' }, { high36: 9000, years: 26, plan: 'brs' }]],
  'coast-fire': [e => e.coast, [{ age: 30, retire: 65, spending: 60000, withdraw: 4, ret: 7, inflation: 3, invested: 150000 }, { age: 16, retire: 85, spending: 1000, withdraw: 10, ret: -5, inflation: 10, invested: 0 }]],
  'ss-breakeven': [e => e.breakeven, [{ early: 62, late: 70, earlyBenefit: 1800, lateBenefit: 3200, cola: 2.5, horizon: 95 }, { early: 62, late: 63, earlyBenefit: 2000, lateBenefit: 2001, cola: 0, horizon: 70 }]],
  'cd-interest': [e => e.cd, [{ deposit: 10000, apy: 4.5, term: 18, penalty: 6, early: 9 }, { deposit: 1, apy: 0, term: 1, penalty: 0, early: 0 }, { deposit: 5000, apy: 1, term: 60, penalty: 12, early: 3 }]],
  'expense-ratio': [e => o => { const r = e.compare(o); return { aBalance: r.a.balance, aFees: r.a.fees, bBalance: r.b.balance, bFees: r.b.fees, contributions: r.contributions, gap: r.gap, feeGap: r.feeGap }; }, [{ start: 10000, monthly: 500, years: 30, rate: 7, feeA: 0.03, feeB: 0.75, platA: 0, platB: 0, advA: 0, advB: 0 }, { start: 0, monthly: 0, years: 1, rate: -20, feeA: 0, feeB: 5, platA: 0, platB: 0, advA: 0, advB: 0 }, { start: 50000, monthly: 1000, years: 25, rate: 6, feeA: 0.05, feeB: 0.03, platA: 0.25, platB: 0, advA: 0, advB: 1, }]],
  dca: [e => e.dca, [{ amount: 500, periods: 12, start: 100, dip: 30, end: 110 }, { amount: 1, periods: 2, start: 0.01, dip: 0, end: 1000000 }, { amount: 250, periods: 7, start: 50, dip: 95, end: 20 }]],
  'treasury-bill': [e => e.bill, [{ face: 10000, mode: 'rate', rate: 4.2, price: 100, days: 182, year: 365 }, { face: 1000, mode: 'price', rate: 0, price: 98.75, days: 364, year: 366 }, { face: 100, mode: 'rate', rate: 0, price: 100, days: 1, year: 365 }]],
  'balance-transfer': [e => o => { const r = e.compare(o); return { stayMonths: r.stay.months, stayInterest: r.stay.interest, stayDone: r.stay.done, stayNever: r.stay.never, moveMonths: r.move.months, moveInterest: r.move.interest, moveDone: r.move.done, moveNever: r.move.never, moveAtPromoEnd: r.move.atPromoEnd, fee: r.fee, stayCost: r.stayCost, moveCost: r.moveCost, savings: r.savings, clearInPromo: r.clearInPromo }; }, [{ balance: 6000, apr: 24.99, payment: 300, fee: 3, promo: 0, months: 18, goto: 22 }, { balance: 10000, apr: 29, payment: 200, fee: 5, promo: 3.99, months: 12, goto: 30 }, { balance: 1000, apr: 0, payment: 1000, fee: 0, promo: 0, months: 0, goto: 0 }]],
  'student-loan': [e => o => { const r = e.plan(o); return { payment: r.payment, baseMonths: r.base.months, baseInterest: r.base.interest, fastMonths: r.fast.months, fastInterest: r.fast.interest, saved: r.saved, sooner: r.sooner }; }, [{ balance: 35000, rate: 6.53, term: 10, extra: 150 }, { balance: 1, rate: 0, term: 1, extra: 0 }]],
  'emergency-fund': [e => e.plan, [{ expenses: 3500, months: 6, saved: 4000, deposit: 400, apy: 4 }, { expenses: 1000, months: 3, saved: 5000, deposit: 0, apy: 0 }, { expenses: 2000, months: 12, saved: 0, deposit: 0, apy: 5 }, { expenses: 500, months: 24, saved: 100, deposit: 0, apy: 3 }]],
  dti: [e => o => { const r = e.dti(o); return { total: r.total, ratio: r.ratio, housing: r.housing, leftover: r.leftover }; }, [{ income: 7000, housing: 1900, auto: 450, student: 300, cards: 120, other: 0 }, { income: 1, housing: 0, auto: 0, student: 0, cards: 0, other: 0 }]],
  'credit-utilization': [e => o => { const cards = [1, 2, 3, 4, 5].map(n => ({ limit: o[`limit${n}`], balance: o[`balance${n}`] })); const r = e.utilization({ cards, target: o.target }); return { totalLimit: r.totalLimit, totalBalance: r.totalBalance, overall: r.overall, payDown: r.payDown, available: r.available, over: r.over, highestCard: r.highest ? r.highest.n : null, highestRatio: r.highest ? r.highest.ratio : null }; },
    [{ limit1: 5000, balance1: 2400, limit2: 12000, balance2: 900, limit3: 0, balance3: 300, limit4: 3000, balance4: 2900, limit5: 0, balance5: 0, target: 30 }, { limit1: 0, balance1: 0, limit2: 0, balance2: 0, limit3: 0, balance3: 0, limit4: 0, balance4: 0, limit5: 0, balance5: 0, target: 10 }]],
  'net-worth': [e => o => { const r = e.worth(o); return { totalAssets: r.totalAssets, totalDebts: r.totalDebts, net: r.net, homeEquity: r.homeEquity, liquid: r.liquid, debtRatio: r.debtRatio, groupLabel: r.group.label, groupMedian: r.group.median, groupMean: r.group.mean }; },
    [{ cash: 15000, investments: 40000, retirement: 120000, home: 400000, vehicles: 20000, other: 0, mortgage: 280000, auto: 12000, student: 18000, cards: 3000, loans: 0, age: 'a35' }, { cash: 0, investments: 0, retirement: 0, home: 0, vehicles: 0, other: 0, mortgage: 0, auto: 0, student: 5000, cards: 0, loans: 0, age: 'all' }]],
  'budget-planner': [e => o => { const cats = ['housing', 'utilities', 'food', 'transport', 'insurance', 'debt', 'saving', 'fun', 'misc']; const r = e.budget({ income: o.income, budget: Object.fromEntries(cats.map(k => [k, o[`b${k}`]])), actual: Object.fromEntries(cats.map(k => [k, o[`a${k}`]])) }); return { totalBudget: r.totalBudget, totalActual: r.totalActual, unbudgeted: r.unbudgeted, left: r.left, savingsRate: r.savingsRate, over: r.over }; },
    [{ income: 5200, bhousing: 1600, ahousing: 1600, butilities: 250, autilities: 290, bfood: 700, afood: 820, btransport: 400, atransport: 350, binsurance: 300, ainsurance: 300, bdebt: 400, adebt: 400, bsaving: 800, asaving: 600, bfun: 400, afun: 520, bmisc: 200, amisc: 90 }, { income: 0, bhousing: 0, ahousing: 0, butilities: 0, autilities: 0, bfood: 0, afood: 0, btransport: 0, atransport: 0, binsurance: 0, ainsurance: 0, bdebt: 0, adebt: 0, bsaving: 0, asaving: 0, bfun: 0, afun: 0, bmisc: 0, amisc: 0 }]],
  'goal-planner': [e => o => { const goals = [1, 2, 3, 4].map(n => ({ target: o[`target${n}`], months: o[`months${n}`], saved: o[`saved${n}`], monthly: o[`monthly${n}`] })); const r = e.plan({ goals, apy: o.apy }); return { goals: r.goals.length, required: r.required, planned: r.planned, onTrack: r.onTrack }; },
    [{ target1: 20000, months1: 36, saved1: 3000, monthly1: 400, target2: 8000, months2: 0, saved2: 2000, monthly2: 0, target3: 0, months3: 0, saved3: 0, monthly3: 0, target4: 50000, months4: 120, saved4: 10000, monthly4: 250, apy: 4 }, { target1: 1000, months1: 12, saved1: 0, monthly1: 100, target2: 0, months2: 0, saved2: 0, monthly2: 0, target3: 0, months3: 0, saved3: 0, monthly3: 0, target4: 0, months4: 0, saved4: 0, monthly4: 0, apy: 0 }]],
  'crypto-allocation': [e => e.allocate, [{ other: 90000, crypto: 15000, target: 5, drop: 60 }, { other: 0, crypto: 0, target: 0, drop: 0 }]],
  'portfolio-rebalance': [e => o => { const holdings = [1, 2, 3, 4, 5, 6].map(n => ({ value: o[`value${n}`], target: o[`target${n}`] })); const r = e.analyze({ holdings, cash: o.cash, band: o.band }); return { total: r.total, after: r.after, targetSum: r.targetSum, buys: r.buys, sells: r.sells, outside: r.outside, largestHolding: r.largest ? r.largest.n : null }; },
    [{ value1: 60000, target1: 50, value2: 25000, target2: 30, value3: 15000, target3: 20, value4: 0, target4: 0, value5: 0, target5: 0, value6: 0, target6: 0, cash: 5000, band: 5 }, { value1: 0, target1: 100, value2: 0, target2: 0, value3: 0, target3: 0, value4: 0, target4: 0, value5: 0, target5: 0, value6: 0, target6: 0, cash: 1000, band: 0 }]],
  'dividend-income': [e => e.plan, [{ portfolio: 250000, yield: 3.5, growth: 5, contribution: 6000, years: 20, target: 20000, reinvest: true }, { portfolio: 0, yield: 0.01, growth: -20, contribution: 0, years: 1, target: 0, reinvest: false }, { portfolio: 100000, yield: 4, growth: 0, contribution: 0, years: 5, target: 1000000, reinvest: false }]],
  'college-529': [e => e.compare, [{ start: 5000, monthly: 200, years: 18, ret: 6, gainsRate: 15, incomeRate: 22 }, { start: 1000, monthly: 0, years: 3, ret: -10, gainsRate: 0, incomeRate: 0 }]],
  'processor-compare': [e => o => { const r = e.compare(o); const t = k => r.list.find(x => x.key === k).total; return { stripe: t('stripe'), squareFree: t('square-free'), squarePlus: t('square-plus'), squarePremium: t('square-premium'), best: r.best.key, worst: r.worst.key, sales: r.sales }; },
    [{ inCount: 1000, inAvg: 25, onCount: 200, onAvg: 60, api: false }, { inCount: 0, inAvg: 0, onCount: 500, onAvg: 40, api: true }, { inCount: 20000, inAvg: 80, onCount: 0, onAvg: 0, api: false }]],
  'usdt-redemption': [e => e.redeem, [{ amount: 250000, spread: 0.1, withdraw: 25, firstTime: true }, { amount: 50000, spread: 0, withdraw: 0, firstTime: false }]],
  'fednow-fees': [e => e.fees, [{ credit: 5000, ret: 20, rfp: 100, lmt: 4, rtns: 1, discount: true }, { credit: 0, ret: 0, rfp: 0, lmt: 0, rtns: 3, discount: false }]],
  'payment-fees': [e => e.fees, [{ amount: 100, provider: 'stripe-online', pct: 0, fixed: 0, count: 300 }, { amount: 49.99, provider: 'venmo-personal', pct: 0, fixed: 0, count: 1 }, { amount: 20, provider: 'custom', pct: 3.5, fixed: 0.25, count: 10 }]],
  'stock-profit': [e => e.profit, [{ buy: 42.5, sell: 51.2, shares: 120, buyFees: 4.95, sellFees: 4.95 }, { buy: 100, sell: 0, shares: 0.0001, buyFees: 0, sellFees: 0 }]],
  'dividend-return': [e => o => { const r = e.totalReturn(o); delete r.years; delete r.reinvest; return r; }, [{ buy: 50, current: 62, shares: 100, years: 3, dividend: 4.8, fees: 10, reinvest: true }, { buy: 20, current: 0, shares: 10, years: 0.5, dividend: 0, fees: 0, reinvest: false }]],
  'debt-snowball': [e => o => { const debts = [1, 2, 3, 4, 5].map(n => ({ balance: o[`balance${n}`], apr: o[`apr${n}`], minimum: o[`minimum${n}`] })); const r = e.plan({ debts, budget: o.budget, strategy: o.strategy }); return { snowballMonths: r.snowball.months, snowballInterest: r.snowball.interest, snowballDone: r.snowball.done, snowballStuck: r.snowball.stuck, avalancheMonths: r.avalanche.months, avalancheInterest: r.avalanche.interest, avalancheDone: r.avalanche.done, avalancheStuck: r.avalanche.stuck, chosenMonths: r.chosen.months, chosenInterest: r.chosen.interest, minimums: r.minimums, extra: r.extra, total: r.total }; },
    [{ balance1: 3200, apr1: 22.9, minimum1: 90, balance2: 8500, apr2: 6.5, minimum2: 180, balance3: 1200, apr3: 29.9, minimum3: 35, balance4: 15000, apr4: 4.2, minimum4: 210, balance5: 0, apr5: 0, minimum5: 0, budget: 800, strategy: 'avalanche' },
     { balance1: 5000, apr1: 30, minimum1: 50, balance2: 0, apr2: 0, minimum2: 0, balance3: 0, apr3: 0, minimum3: 0, balance4: 0, apr4: 0, minimum4: 0, balance5: 0, apr5: 0, minimum5: 0, budget: 100, strategy: 'snowball' },
     { balance1: 1000, apr1: 10, minimum1: 50, balance2: 1000, apr2: 10, minimum2: 50, balance3: 0, apr3: 0, minimum3: 0, balance4: 0, apr4: 0, minimum4: 0, balance5: 0, apr5: 0, minimum5: 0, budget: 300, strategy: 'snowball' }]],
  'credit-card-payoff': [e => o => { const b = e.payoff(o, 0); const r = e.payoff(o, o.extra); return { months: r.months, interest: r.interest, paid: r.paid, never: r.never, capped: r.capped, done: r.done, baseMonths: b.months, baseInterest: b.interest, baseDone: b.done, saved: b.done && r.done ? b.interest - r.interest : null }; },
    [{ balance: 5000, apr: 24, rule: 'fixed', minimum: 150, percent: 1, floor: 25, extra: 100 }, { balance: 8000, apr: 19.99, rule: 'percent', minimum: 25, percent: 1, floor: 35, extra: 0 }, { balance: 10000, apr: 30, rule: 'fixed', minimum: 100, percent: 1, floor: 25, extra: 0 }, { balance: 1, apr: 0, rule: 'fixed', minimum: 0.01, percent: 1, floor: 25, extra: 0 }]],
  'mortgage-payoff': [e => o => { const r = e.payoff(o, { year: 2026, month: 12 }); return { ok: r.ok, baseMonths: r.base.months ?? null, baseInterest: r.base.interest ?? null, fastMonths: r.fast.months ?? null, fastInterest: r.fast.interest ?? null, scheduled: r.scheduled, termMonths: r.termMonths, saved: r.saved, interestSaved: r.interestSaved }; },
    [{ balance: 280000, apr: 6.5, termYears: 27, termMonths: 4, payment: 1896.2, extra: 200, lump: 10000, lumpMonth: 12 }, { balance: 50000, apr: 0, termYears: 5, termMonths: 0, payment: 833.34, extra: 0, lump: 0, lumpMonth: 1 }, { balance: 120000, apr: 4, termYears: 15, termMonths: 0, payment: 887.63, extra: 0, lump: 50000, lumpMonth: 1 }]],
  apy: [e => o => { const r = e.apyGrowth(o.rate, o.periods, o.balance, o.years); return { apy: r.apy, interest: r.interest, end: r.end }; }, [{ rate: 4, periods: 12, balance: 10000, years: 1 }, { rate: 5.25, periods: 365, balance: 25000, years: 10 }, { rate: 0, periods: 1, balance: 0, years: 100 }]],
  savings: [e => o => { const r = e.savingsGrowth(o.balance, o.apy, o.monthly, o.years, o.timing); return { end: r.end, contributions: r.contributions, interest: r.interest, interestShare: r.interestShare }; }, [{ balance: 5000, apy: 4.3, monthly: 200, years: 10, timing: 'end' }, { balance: 0, apy: 0, monthly: 0, years: 1, timing: 'start' }, { balance: 1000, apy: 12, monthly: 50, years: 3, timing: 'start' }]],
  drip: [e => o => { const r = e.dripGrowth(o); const c = e.dripGrowth({ ...o, reinvest: false }); delete r.rows; return { ...r, endWithoutReinvesting: c.end }; }, [{ shares: 100, price: 50, dividend: 0.5, frequency: 4, dividendGrowth: 3, priceGrowth: 4, years: 20, monthly: 0, timing: 'end', reinvest: true }, { shares: 0, price: 10, dividend: 0.1, frequency: 12, dividendGrowth: -100, priceGrowth: -100, years: 2, monthly: 100, timing: 'start', reinvest: true }, { shares: 10, price: 200, dividend: 1, frequency: 1, dividendGrowth: 0, priceGrowth: 0, years: 1, monthly: 0, timing: 'end', reinvest: false }]],
  'daily-compound': [e => o => { const r = e.compound(o); const cmp = e.compare(o); return { end: r.end, contributions: r.contributions, interest: r.interest, effectiveYield: r.effectiveYield, dailyStart: r.dailyStart, dailyEnd: r.dailyEnd, tooLarge: r.tooLarge, endIfDaily: cmp[0].result.end, endIfMonthly: cmp[1].result.end, endIfAnnual: cmp[2].result.end }; },
    [{ balance: 10000, rate: 5, days: 365, periods: 365, contribution: 0, contributionFrequency: 'none' }, { balance: 500, rate: 8, days: 1000, periods: 12, contribution: 25, contributionFrequency: 'weekly' }, { balance: 0, rate: 3, days: 730, periods: 4, contribution: 100, contributionFrequency: 'monthly' }, { balance: 100, rate: 0, days: 1, periods: 1, contribution: 5, contributionFrequency: 'daily' }]],
  withdrawal: [e => o => { const r = e.run(o); delete r.rows; delete r.mode; delete r.years; if (!('payment' in r)) r.payment = null; return r; },
    [{ mode: 'a', balance: 500000, ret: 5, withdrawal: 2500, inflation: 3, growth: 3, years: 30, timing: 'start' }, { mode: 'a', balance: 100000, ret: 0, withdrawal: 1000, inflation: 0, growth: 0, years: 30, timing: 'end' }, { mode: 'b', balance: 750000, ret: 6, withdrawal: 0, inflation: 0, growth: 0, years: 25, timing: 'start' }, { mode: 'b', balance: 120000, ret: 0, withdrawal: 0, inflation: 0, growth: 0, years: 10, timing: 'end' }, { mode: 'a', balance: 1000000, ret: 8, withdrawal: 1000, inflation: 2, growth: 0, years: 30, timing: 'end' }]],
  'card-compare': [e => o => { const cards = [1, 2, 3].map(n => ({ fee: o[`fee${n}`], apr: o[`apr${n}`], rewards: o[`rewards${n}`], bonus: o[`bonus${n}`] })); const r = e.compare({ cards, spend: o.spend, carry: o.carry }); const out = {}; for (const n of [1, 2, 3]) { const c = r.cards.find(x => x.n === n); out[`card${n}FirstYear`] = c ? c.year1 : null; out[`card${n}Ongoing`] = c ? c.ongoing : null; } out.bestFirstYear = r.best1 ? r.best1.n : null; out.bestOngoing = r.best2 ? r.best2.n : null; return out; },
    [{ fee1: 95, apr1: 24.99, rewards1: 2, bonus1: 200, fee2: 0, apr2: 21.99, rewards2: 1.5, bonus2: 200, fee3: 0, apr3: 0, rewards3: 0, bonus3: 0, spend: 2000, carry: 0 }, { fee1: 0, apr1: 0, rewards1: 0, bonus1: 0, fee2: 0, apr2: 0, rewards2: 0, bonus2: 0, fee3: 0, apr3: 0, rewards3: 0, bonus3: 0, spend: 0, carry: 0 }, { fee1: 550, apr1: 29, rewards1: 3, bonus1: 750, fee2: 0, apr2: 18, rewards2: 1, bonus2: 0, fee3: 95, apr3: 22, rewards3: 2, bonus3: 0, spend: 3000, carry: 1500 }]],
  'bank-fees': [e => o => { const acct = s => ({ monthly: o[`${s}monthly`], atm: o[`${s}atm`], overdraft: o[`${s}overdraft`], wire: o[`${s}wire`], other: o[`${s}other`], apy: o[`${s}apy`], waived: o[`${s}waived`] }); const r = e.compare({ a: acct('a'), b: acct('b'), atmUses: o.atmUses, overdrafts: o.overdrafts, wires: o.wires, balance: o.balance }); return { aFees: r.a.fees, aInterest: r.a.interest, aNet: r.a.net, bFees: r.b.fees, bInterest: r.b.interest, bNet: r.b.net, diff: r.diff }; },
    [{ amonthly: 12, aatm: 3, aoverdraft: 35, awire: 25, aother: 0, aapy: 0.01, awaived: false, bmonthly: 0, batm: 0, boverdraft: 0, bwire: 15, bother: 0, bapy: 4, bwaived: false, atmUses: 2, overdrafts: 1, wires: 2, balance: 5000 }, { amonthly: 15, aatm: 0, aoverdraft: 0, awire: 0, aother: 50, aapy: 0, awaived: true, bmonthly: 5, batm: 2.5, boverdraft: 34, bwire: 30, bother: 0, bapy: 0.5, bwaived: false, atmUses: 0, overdrafts: 0, wires: 0, balance: 0 }]],
  'stock-average': [e => o => { const purchases = Array.from({ length: 10 }, (_, i) => ({ shares: o[`shares${i + 1}`], price: o[`price${i + 1}`], fees: o[`fees${i + 1}`] })); const r = e.average(purchases, o.current > 0 ? o.current : null); delete r.rows; return r; },
    [Object.assign({ current: 45 }, ...Array.from({ length: 10 }, (_, i) => ({ [`shares${i + 1}`]: i < 2 ? [100, 50][i] : 0, [`price${i + 1}`]: i < 2 ? [50, 40][i] : 0, [`fees${i + 1}`]: i === 0 ? 4.95 : 0 }))), Object.assign({ current: 0 }, ...Array.from({ length: 10 }, (_, i) => ({ [`shares${i + 1}`]: 3 + i, [`price${i + 1}`]: 10 * (i + 1), [`fees${i + 1}`]: 1 })))]],
  'financial-ratios': [e => o => Object.fromEntries(e.ratios(o).map((r, k) => [['currentRatio', 'quickRatio', 'cashRatio', 'debtToEquity', 'liabilitiesToAssets', 'interestCoverage', 'operatingMargin', 'netMargin', 'returnOnEquity', 'returnOnAssets', 'assetTurnover'][k], r.value])),
    [{ currentAssets: 500000, cash: 120000, inventory: 150000, currentLiabilities: 300000, totalAssets: 2000000, totalLiabilities: 1200000, equity: 800000, revenue: 3000000, operatingIncome: 400000, netIncome: 250000, interest: 50000 }, { currentAssets: 0, cash: 0, inventory: 0, currentLiabilities: 0, totalAssets: 0, totalLiabilities: 0, equity: -100000, revenue: 0, operatingIncome: -20000, netIncome: -30000, interest: 0 }]],
  'iban-checker': [e => o => { const r = e.check(o.iban); delete r.steps; return r; }, [{ iban: 'GB82 WEST 1234 5698 7654 32' }, { iban: 'GB83WEST12345698765432' }, { iban: 'de89-3704-0044-0532-0130-00' }, { iban: 'hello' }]]
};

for (const [id, [pick, inputs]] of Object.entries(cases)) {
  test(`MCP ${id} calculator matches the website engine`, () => {
    const fn = pick(tools[id] || engine);
    for (const o of inputs) {
      const js = fn(o); const out = runPhp(id, o);
      assert.ok(Object.keys(out).length > 0, `${id} returned nothing`);
      for (const [key, value] of Object.entries(out)) {
        if (value === null && typeof js[key] === 'number' && !Number.isFinite(js[key])) continue; // PHP reports a never-ending case as null
        if (value === null || typeof value !== 'number') assert.equal(value, js[key], `${id}.${key} for ${JSON.stringify(o)}`);
        else near(value, js[key], `${id}.${key} for ${JSON.stringify(o)}`);
      }
    }
  });
}

test('every runnable calculator has a matching test and points at the page that embeds it', async () => {
  const { readdirSync, readFileSync } = await import('node:fs');
  const ids = php(`$c = require 'src/mcp/calculators.php'; echo json_encode(array_map(fn($x) => $x['url'], $c));`, {});
  const slugs = Object.fromEntries([...readdirSync('content/pages').map(f => `content/pages/${f}`), ...readdirSync('content/posts').map(f => `content/posts/${f}`)].map(f => readFileSync(f, 'utf8')).map(t => [(t.match(/^```calculator\s*\n\s*([a-z0-9-]+)/m) || [])[1], (t.match(/^slug: (.+)$/m) || [])[1]]).filter(([id]) => id));
  for (const [id, url] of Object.entries(ids)) {
    assert.ok(cases[id], `${id} has no matching test cases`);
    assert.equal(url, slugs[id], `${id} url`);
  }
});

test('MCP calculator limits match the website engines', () => {
  const limits = php(`$c = require 'src/mcp/calculators.php'; echo json_encode(array_map(fn($x) => array_map(fn($f) => [$f[0], $f[1]], $x['inputs']), $c));`, {});
  for (const id of Object.keys(limits)) {
    if (!tools[id]?.LIMITS || Array.isArray(tools[id].LIMITS)) continue;
    // Some engines share one LIMITS range across several inputs.
    const n = (p, c) => Array.from({ length: c }, (_, i) => `${p}${i + 1}`);
    const budgetKeys = ['housing', 'utilities', 'food', 'transport', 'insurance', 'debt', 'saving', 'fun', 'misc'].flatMap(k => [`b${k}`, `a${k}`]);
    const aliases = { 'expense-ratio': { fee: ['feeA', 'feeB'], plat: ['platA', 'platB'], adv: ['advA', 'advB'] }, dca: { price: ['start', 'end'] }, dti: { debt: ['housing', 'auto', 'student', 'cards', 'other'] }, 'credit-utilization': { limit: n('limit', 5), balance: n('balance', 5) }, 'budget-planner': { amount: budgetKeys }, 'goal-planner': { target: n('target', 4), months: n('months', 4), saved: n('saved', 4), monthly: n('monthly', 4) }, 'portfolio-rebalance': { value: n('value', 6), target: n('target', 6) }, 'stock-profit': { price: ['buy', 'sell'], fees: ['buyFees', 'sellFees'] }, 'debt-snowball': { balance: n('balance', 5), apr: n('apr', 5), minimum: n('minimum', 5) }, 'card-compare': { fee: n('fee', 3), apr: n('apr', 3), rewards: n('rewards', 3), bonus: n('bonus', 3) }, 'bank-fees': Object.fromEntries(['monthly', 'atm', 'overdraft', 'wire', 'other', 'apy'].map(k => [k, [`a${k}`, `b${k}`]])) };
    for (const [key, range] of Object.entries(tools[id].LIMITS)) for (const k of aliases[id]?.[key] || [key]) assert.deepEqual(limits[id][k], [...range], `${id}.${k}`);
  }
});

test('MCP server answers initialize, lists tools and rejects unknown URLs', () => {
  const data = { site: { name: 'Test', url: 'https://example.org', disclaimer: 'Not advice.' }, server: { name: 'org.example/test', title: 'Test', version: '1.0.0', instructions: 'x' }, articles: [{ title: 'FedNow vs RTP', url: 'https://example.org/payments/fednow-vs-rtp/', path: '/payments/fednow-vs-rtp/', section: 'Payments', description: 'Instant payment rails', keywords: 'fednow; rtp' }, { title: 'Stripe vs Square', url: 'https://example.org/payments/stripe/', path: '/payments/stripe/', section: 'Payments', description: 'Fees', keywords: '' }], calculators: [{ id: 'roi', name: 'ROI', url: 'https://example.org/roi/' }] };
  const out = php(`require 'src/mcp/server.php'; $d = json_decode(stream_get_contents(STDIN), true); $c = require 'src/mcp/calculators.php';
    $names = array_column(mcp_tools($d, $c), 'name');
    $search = tool_search($d, ['query' => 'fednow']);
    try { tool_get_article($d, ['url' => '/../../etc/passwd']); $bad = 'served'; } catch (InvalidArgumentException $e) { $bad = 'rejected'; }
    try { tool_run_calculator($d, $c, ['calculator' => 'roi', 'inputs' => ['cost' => -5, 'extra' => 0, 'final' => 1, 'years' => 1]]); $range = 'accepted'; } catch (InvalidArgumentException $e) { $range = 'rejected'; }
    $roi = tool_run_calculator($d, $c, ['calculator' => 'roi', 'inputs' => ['cost' => 100, 'extra' => 0, 'final' => 150, 'years' => 1]]);
    echo json_encode(['names' => $names, 'first' => $search['results'][0]['title'], 'count' => $search['count'], 'bad' => $bad, 'range' => $range, 'roi' => $roi['results']['roi'], 'note' => $roi['note'], 'url' => $roi['url']]);`, data);
  assert.deepEqual(out.names, ['search_articles', 'get_article', 'list_calculators', 'run_calculator']);
  assert.equal(out.first, 'FedNow vs RTP'); assert.equal(out.count, 1);
  assert.equal(out.bad, 'rejected'); assert.equal(out.range, 'rejected');
  near(out.roi, 0.5, 'roi'); assert.match(out.note, /Not advice/); assert.equal(out.url, 'https://example.org/fintech/roi-calculator/');
});

test('MCP calculators enforce the same cross-field rules as the website', () => {
  const out = php(`require 'src/mcp/server.php'; $c = require 'src/mcp/calculators.php'; $d = ['site' => ['url' => 'https://example.org', 'disclaimer' => '']];
    $try = function ($id, $in) use ($d, $c) { try { tool_run_calculator($d, $c, ['calculator' => $id, 'inputs' => $in]); return 'ok'; } catch (InvalidArgumentException $e) { return $e->getMessage(); } };
    echo json_encode([
      $try('auto-loan', ['price' => 1000, 'down' => 800, 'trade' => 300, 'tax' => 0, 'rate' => 5, 'years' => 3]),
      $try('interest-only-loan', ['amount' => 1000, 'rate' => 5, 'ioYears' => 10, 'years' => 10]),
      $try('position-size', ['account' => 1000, 'risk' => 1, 'entry' => 10, 'stop' => 10]),
      $try('sales-tax', ['amount' => 10, 'rate' => 5, 'mode' => 'double']),
      $try('refinance', ['balance' => 100000, 'rate' => 6, 'remaining' => 20, 'newRate' => 5, 'term' => 20, 'costs' => 1000, 'roll' => true]),
    ]);`, {});
  assert.match(out[0], /cannot be more than the price/);
  assert.match(out[1], /shorter than the loan term/);
  assert.match(out[2], /must differ/);
  assert.match(out[3], /must be one of/);
  assert.equal(out[4], 'ok');
});
