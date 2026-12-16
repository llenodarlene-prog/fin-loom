// Inline Tabler icons (MIT, https://github.com/tabler/tabler-icons; licence in src/icons/tabler/LICENSE).
// Only the icons the site uses are vendored. Icons render inline, so pages make no extra requests.
import { readFileSync, readdirSync } from 'node:fs';

const dir = new URL('../../src/icons/tabler/', import.meta.url);
const shapes = Object.fromEntries(readdirSync(dir).filter(name => name.endsWith('.svg')).map(name => {
  const body = readFileSync(new URL(name, dir), 'utf8').replace(/^[\s\S]*?<svg[^>]*>/, '').replace(/<\/svg>\s*$/, '').replace(/<path stroke="none" d="M0 0h24v24H0z" fill="none" \/>/, '').replace(/\s*\n\s*/g, '');
  return [name.slice(0, -4), body];
}));

export function icon(name, className = '') {
  if (!shapes[name]) throw new Error(`icon "${name}" is not vendored in src/icons/tabler/`);
  return `<svg class="ti${className ? ` ${className}` : ''}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">${shapes[name]}</svg>`;
}

// One icon per calculator and per hub category.
export const toolIcons = {
  apy: 'percentage', savings: 'pig-money', drip: 'repeat', inflation: 'receipt-2', 'daily-compound': 'calendar-stats',
  'investment-growth': 'chart-line', 'dividend-return': 'coins', withdrawal: 'wallet', 'capital-gains': 'receipt-tax',
  'stock-average': 'chart-candle', 'stock-profit': 'report-money', 'credit-card-payoff': 'credit-card',
  'mortgage-payoff': 'home-dollar', 'withdrawal-tax': 'building-bank', 'self-employment-tax': 'briefcase', 'tax-1099': 'file-invoice',
  dca: 'calendar-dollar', 'expense-ratio': 'receipt', '401k-match': 'users', 'roth-traditional': 'scale', 'cd-interest': 'hourglass', 'emergency-fund': 'pig-money', 'credit-utilization': 'chart-donut-3', 'net-worth': 'scale', 'debt-snowball': 'trending-down', 'treasury-bill': 'building-bank', 'coast-fire': 'flame', cagr: 'chart-line', 'rule-of-72': 'clock-hour-4', 'dividend-yield': 'coins', rmd: 'calendar-stats', '401k-loan': 'wallet', 'student-loan': 'book', 'goal-planner': 'target-arrow', 'ss-breakeven': 'user-check', dti: 'scale', 'balance-transfer': 'repeat', refinance: 'home-dollar', 'position-size': 'adjustments-horizontal', 'sales-tax': 'receipt-tax', 'payment-fees': 'cash', 'budget-planner': 'report-money', 'portfolio-rebalance': 'chart-pie', 'financial-ratios': 'chart-bar', 'card-compare': 'credit-card', 'iban-checker': 'circle-check', 'bank-fees': 'building-bank', 'rental-property': 'home-dollar', 'crypto-profit': 'trending-up', 'dividend-income': 'calendar-dollar', 'crypto-allocation': 'chart-donut-3', 'salary-hourly': 'clock-hour-4', 'profit-margin': 'chart-bar', 'mortgage-recast': 'home-dollar', 'loan-payment': 'receipt', 'personal-loan': 'cash', 'auto-loan': 'wallet', 'boat-loan': 'repeat', 'motorcycle-loan': 'trending-up', 'mobile-home-loan': 'home-dollar', 'land-loan': 'target-arrow', 'car-refinance': 'repeat', 'home-equity-loan': 'home-dollar', 'interest-only-loan': 'percentage', 'roi': 'trending-up', 'commercial-loan': 'building-bank', mortgage: 'home-dollar', 'home-affordability': 'scale', 'rent-vs-buy': 'scale', 'debt-consolidation': 'trending-down', '401k': 'pig-money', pension: 'calendar-dollar', 'sba-loan': 'building-bank', 'commercial-mortgage': 'building-bank', 'business-valuation': 'scale', 'options-profit': 'chart-line', 'take-home-pay': 'wallet', 'ss-benefits-tax': 'receipt-tax', 'fers-retirement': 'building-bank', 'military-retirement': 'user-check', 'fha-loan': 'home-dollar', 'reverse-mortgage': 'home-dollar', 'eth-gas-fee': 'coins', 'currency-converter': 'repeat', 'college-529': 'pig-money', 'processor-compare': 'credit-card', 'usdt-redemption': 'coins', 'fednow-fees': 'building-bank'
};

// Result tiles pick an icon from their label.
const metricRules = [
  [/tax|withh|penalt/i, 'receipt-tax'], [/date|month|year|sooner|time|last/i, 'calendar'], [/rate|yield|%|percent|return|apy|inflation|share of/i, 'percentage'],
  [/interest/i, 'trending-up'], [/saved|saving|gain|growth/i, 'circle-check'], [/loss|cut|change/i, 'trending-down'],
  [/share|stock|price/i, 'chart-candle'], [/dividend/i, 'coins'], [/contribut|deposit|payment|paid|withdraw/i, 'cash'],
  [/cpi|index/i, 'chart-bar'], [/fee/i, 'receipt']
];
export const metricIcon = label => (metricRules.find(([re]) => re.test(label)) || [null, 'coin'])[1];
