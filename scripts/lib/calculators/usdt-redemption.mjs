// USDT redemption fee calculator markup.
export default function render(e, ui) {
  const o = { amount: 250000, spread: 0.1, withdraw: 25, firstTime: false };
  const r = e.redeem(o); const v = e.outputs(o, r);
  const form = `${ui.field('ur-amount', 'Amount of USDT to convert ($)', 'min="1" max="10000000000" step="1" value="250000" required')}
${ui.select('ur-first', 'First direct redemption with Tether?', [['no', 'No, account already verified'], ['yes', 'Yes, include the 150 USDT verification fee']], 'no')}
${ui.advanced(`${ui.field('ur-spread', 'Exchange spread and trading fee (%)', 'min="0" max="10" step="0.01" value="0.1"', 'Use the total cost your exchange quotes to sell USDT for dollars. It varies by venue and market conditions.')}
${ui.field('ur-withdraw', 'Exchange withdrawal fee ($)', 'min="0" max="10000" step="0.01" value="25"')}`)}`;
  const results = `${ui.row('Tether redemption fee', 'fee', v.fee)}${ui.row('Fee as a share of the amount', 'directRate', v.directRate)}${ui.row('Exchange route, dollars received', 'exchange', v.exchange)}${ui.row('Exchange route, total cost', 'exFee', v.exFee)}`;
  const wide = `${ui.table('Tether Direct Redemption Fee by Amount', ['Amount Redeemed', 'Fee', 'Fee Rate', 'Dollars Received'], e.tableRows(o))}
${ui.assumptions(['Tether direct redemption: $100,000 minimum, fee of the greater of $1,000 or 0.1%, and a one-time 150 USDT verification fee, from tether.to/en/fees, checked December 15, 2026.', 'Direct redemption is only for customers Tether verifies and approves. Most small holders sell on an exchange instead.', 'The exchange route uses the spread and withdrawal fee you enter. Bank wire charges and blockchain network fees are not included in either route.'])}
${ui.disclaimer()}`;
  return ui.layout({ type: 'usdt-redemption', title: 'USDT Redemption Fee Calculator', legend: 'Your Redemption', form, label: 'Dollars received from Tether', big: v.big, results, summary: e.summary(o, r), wide });
}
