// Expense ratio calculator markup: two funds with the same return before fees, compared year by year.
export default function render(e, ui) {
  const o = { start: 10000, monthly: 300, years: 30, rate: 7, feeA: 0.03, feeB: 0.75, platA: 0, platB: 0, advA: 0, advB: 0 };
  const r = e.compare(o);
  const v = e.outputs(r);
  const form = `${ui.field('er-start', 'Starting investment ($)', 'min="0" max="1000000000" step="0.01" value="10000" required')}
${ui.field('er-monthly', 'Monthly contribution ($)', 'min="0" max="10000000" step="0.01" value="300"')}
${ui.field('er-years', 'Years', 'min="1" max="60" step="1" value="30" required')}
${ui.field('er-rate', 'Annual return before fees (%)', 'min="-20" max="30" step="0.1" value="7" required', 'An assumed average yearly return, not a forecast.')}
${ui.field('er-a', 'Option A fund expense ratio (%)', 'min="0" max="5" step="0.01" value="0.03" required')}
${ui.field('er-pa', 'Option A platform fee (% a year)', 'min="0" max="3" step="0.01" value="0"', 'Account or wrap fee charged on the balance. Leave 0 if none.')}
${ui.field('er-va', 'Option A advisory fee (% a year)', 'min="0" max="3" step="0.01" value="0"', 'Adviser or robo-adviser fee on assets. Leave 0 if none.')}
${ui.field('er-b', 'Option B fund expense ratio (%)', 'min="0" max="5" step="0.01" value="0.75" required')}
${ui.field('er-pb', 'Option B platform fee (% a year)', 'min="0" max="3" step="0.01" value="0"')}
${ui.field('er-vb', 'Option B advisory fee (% a year)', 'min="0" max="3" step="0.01" value="0"')}`;
  const results = `${ui.row('Option A ending balance', 'balanceA', v.balanceA)}${ui.row('Option B ending balance', 'balanceB', v.balanceB)}${ui.row('Option A total fees', 'feesA', v.feesA)}${ui.row('Option B total fees', 'feesB', v.feesB)}${ui.row('Option A fund / platform / advisory fees', 'splitA', v.splitA)}${ui.row('Option B fund / platform / advisory fees', 'splitB', v.splitB)}${ui.row('Total contributions', 'contributions', v.contributions)}`;
  const wide = `${ui.table('Year-by-Year Comparison', ['Year', 'Option A Balance', 'Option A Fees to Date', 'Option B Balance', 'Option B Fees to Date', 'Difference'], e.tableRows(r))}
${ui.assumptions(['Both options earn the same return before fees. The return is an assumption you choose, not a forecast, and converts to an equivalent monthly rate.', 'Each month, the combined fee (expense ratio plus platform and advisory fees, each ÷ 12) is taken from the balance after growth, and the contribution is added at month end.', 'All fees are modeled as a percentage of the balance. Flat account fees, trading costs, sales loads, tiered fee schedules and taxes are not included.', 'Real returns vary from year to year and can be negative. Results are illustrations only and do not predict what any fund or account will earn.', 'Fees taken out also lose the growth they would have earned, so the balance gap is larger than total fees paid.'])}
${ui.disclaimer()}`;
  return ui.layout({ type: 'expense-ratio', title: 'Expense Ratio Calculator', legend: 'Your Fee Structures', form, label: 'Difference in ending balance', big: v.big, results, summary: e.summary(o, r), wide });
}
