// Currency Converter markup.
export default function render(e, ui) {
  const o = {"amount": 1000, "rate": 0.92, "fee": 1, "flat": 0};
  const r = e.calc(o); const v = e.outputs(o, r);
  const form = `${ui.field('cux-amount', 'Amount to convert', 'min="0.01" max="1000000000" step="0.01" value="1000" required', "In the currency you are converting from.")}
${ui.field('cux-rate', 'Exchange rate (target per 1 unit)', 'min="1e-06" max="1000000" step="1e-06" value="0.92" required', "Enter the current rate from your bank or a reference source. The default is an example, not a quote.")}
${ui.field('cux-fee', 'Markup or percentage fee (%)', 'min="0" max="20" step="0.01" value="1"', "Some providers add a margin to the rate. Enter it here to compare.")}
${ui.field('cux-flat', 'Flat fee (in source currency)', 'min="0" max="100000" step="0.01" value="0"')}`;
  const results = `${ui.row('Before percentage fee', 'gross', v.gross)}${ui.row('Percentage fee', 'feeAmt', v.feeAmt)}${ui.row('Effective exchange rate', 'effective', v.effective)}`;
  const wide = `${ui.assumptions(["Converted amount = (amount \u2212 flat fee) \u00d7 exchange rate, minus any percentage fee or markup.", "The exchange rate is a number you enter, not live data. Rates change constantly.", "Compare the effective rate across providers to see the real cost of a conversion."])}
${ui.disclaimer()}`;
  return ui.layout({ type: 'currency-converter', title: 'Currency Converter', legend: 'Your Conversion', form, label: 'Amount received (target currency)', big: v.big, results, summary: e.summary(o, r), wide });
}
