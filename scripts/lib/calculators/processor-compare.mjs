// Stripe vs Square fee comparison markup.
export default function render(e, ui) {
  const o = { inCount: 1000, inAvg: 25, onCount: 200, onAvg: 60, api: false };
  const r = e.compare(o); const v = e.outputs(o, r);
  const form = `${ui.field('pc-inCount', 'In-person card sales per month', 'min="0" max="1000000" step="1" value="1000" required')}
${ui.field('pc-inAvg', 'Average in-person sale ($)', 'min="0" max="1000000" step="0.01" value="25" required')}
${ui.field('pc-onCount', 'Online card sales per month', 'min="0" max="1000000" step="1" value="200" required')}
${ui.field('pc-onAvg', 'Average online sale ($)', 'min="0" max="1000000" step="0.01" value="60" required')}
${ui.select('pc-online', 'How you take Square online payments', [['checkout', 'Square online store or invoices'], ['api', 'Square developer API']], 'checkout', 'On Square Free, online store and invoice payments are 3.3% + 30¢; the developer API rate is 2.9% + 30¢.')}`;
  const results = `${ui.row('Monthly card sales', 'sales', v.sales)}${ui.row('Stripe monthly cost', 'stripe', v.stripe)}${ui.row('Square Free monthly cost', 'squareFree', v.squareFree)}${ui.row('Square Plus monthly cost', 'squarePlus', v.squarePlus)}${ui.row('Square Premium monthly cost', 'squarePremium', v.squarePremium)}`;
  const wide = `${ui.table('Monthly Cost by Provider and Plan', ['Provider and Plan', 'In-Person Fees', 'Online Fees', 'Plan Fee', 'Total', 'Effective Rate'], e.tableRows(o))}
${ui.assumptions(['Stripe: 2.7% + 5¢ in person (Stripe Terminal) and 2.9% + 30¢ online for U.S. domestic cards, from stripe.com/pricing, captured December 9, 2026.', 'Square Free: 2.6% + 15¢ in person and 3.3% + 30¢ online or invoices ($0 a month). Square Plus: 2.5% + 15¢ and 2.9% + 30¢ ($49 a month per location). Square Premium: 2.4% + 15¢ and 2.9% + 30¢ ($149 a month per location). From Square\'s U.S. pricing pages, captured December 9, 2026.', 'One location. Hardware, international and manually entered cards, refunds, disputes and negotiated pricing are not included.', 'Paid Square plans include software features that are not valued here.'])}
${ui.disclaimer()}`;
  return ui.layout({ type: 'processor-compare', title: 'Stripe vs Square Fee Calculator', legend: 'Your Monthly Sales', form, label: 'Lowest monthly cost', big: v.big, results, summary: e.summary(o, r), wide });
}
