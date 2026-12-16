// FedNow fee estimator markup.
export default function render(e, ui) {
  const o = { credit: 5000, ret: 20, rfp: 100, lmt: 4, rtns: 1, discount: true };
  const r = e.fees(o); const v = e.outputs(o, r);
  const form = `${ui.field('fn-credit', 'Credit transfers sent per month', 'min="0" max="100000000" step="1" value="5000" required')}
${ui.select('fn-year', 'Fee schedule', [['2026', '2026, with discounts'], ['full', 'Without the 2026 discounts']], '2026', 'In 2026 the first 2,500 credit transfers a month and the participation fee are discounted to $0.')}
${ui.advanced(`${ui.field('fn-ret', 'Returns sent per month', 'min="0" max="10000000" step="1" value="20"')}
${ui.field('fn-rfp', 'Requests for payment sent per month', 'min="0" max="10000000" step="1" value="100"')}
${ui.field('fn-lmt', 'Liquidity management transfers per month', 'min="0" max="100000" step="1" value="4"')}
${ui.field('fn-rtns', 'Routing numbers enrolled', 'min="1" max="100" step="1" value="1"')}`)}`;
  const results = `${ui.row('Credit transfer fees', 'credit', v.credit)}${ui.row('Returns, requests and liquidity transfers', 'other', v.other)}${ui.row('Participation fee', 'participation', v.participation)}${ui.row('Fee per credit transfer sent', 'perPayment', v.perPayment)}${ui.row('Estimated yearly fees', 'annual', v.annual)}`;
  const wide = `${ui.table('Monthly Fees by Credit Transfer Volume', ['Credit Transfers per Month', 'Credit Transfer Fees', 'Total Monthly Fees', 'Fee per Transfer'], e.tableRows(o))}
${ui.assumptions(['Rates from the Federal Reserve\'s FedNow Service 2026 Fee Schedule (effective January 1, 2026): $0.045 per credit transfer and per return, $0.01 per request for payment, $1.00 per liquidity management transfer, and a $25 monthly participation fee per routing number, discounted to $0 in 2026.', 'The 2026 discount waives $0.045 on up to 2,500 credit transfers a month. On-us transfers between accounts at the same institution are free and are not modeled.', 'These are fees the Federal Reserve charges participating banks. What a bank charges its own customers for instant payments is set by the bank.'])}
${ui.disclaimer()}`;
  return ui.layout({ type: 'fednow-fees', title: 'FedNow Fee Calculator', legend: 'Your Monthly FedNow Activity', form, label: 'Monthly Fed fees', big: v.big, results, summary: e.summary(o, r), wide });
}
