// Take-Home Pay Calculator markup.
export default function render(e, ui) {
  const o = {"salary": 75000, "pretax": 5000, "state": 4, "periods": 26, "status": "single"};
  const r = e.calc(o); const v = e.outputs(o, r);
  const form = `${ui.select('tax-status', 'Filing status', [["single", "Single"], ["joint", "Married filing jointly"]], 'single')}
${ui.field('tax-salary', 'Annual gross salary ($)', 'min="1000" max="100000000" step="0.01" value="75000" required')}
${ui.field('tax-pretax', 'Pre-tax deductions ($ per year)', 'min="0" max="1000000" step="0.01" value="5000"', "Traditional 401(k), HSA and similar deductions taken before income tax.")}
${ui.field('tax-state', 'State income tax rate (%)', 'min="0" max="15" step="0.01" value="4"', "Enter a flat estimate. Use 0 if your state has no income tax.")}
${ui.field('tax-periods', 'Pay periods per year', 'min="1" max="52" step="1" value="26" required', "26 for every two weeks, 24 for twice a month, 12 for monthly.")}`;
  const results = `${ui.row('Take-home pay per year', 'net', v.net)}${ui.row('Federal income tax', 'fed', v.fed)}${ui.row('Social Security tax', 'ss', v.ss)}${ui.row('Medicare tax', 'med', v.med)}${ui.row('State income tax', 'stateTax', v.stateTax)}${ui.row('Total tax as share of salary', 'eff', v.eff)}`;
  const wide = `${ui.assumptions(["Federal income tax uses the IRS 2026 brackets and standard deduction ($16,100 single, $32,200 married filing jointly). Credits, other deductions and other income are not included.", "Social Security is 6.2% of wages up to the 2026 wage base of $184,500. Medicare is 1.45%, plus 0.9% Additional Medicare Tax withheld on wages over $200,000.", "Pre-tax deductions reduce income tax here but not Social Security and Medicare, a simplification that fits traditional 401(k) deferrals.", "State tax is a flat rate on salary minus pre-tax deductions. Real state rules vary."])}
${ui.disclaimer()}`;
  return ui.layout({ type: 'take-home-pay', title: 'Take-Home Pay Calculator', legend: 'Your Pay', form, label: 'Take-home pay per paycheck', big: v.big, results, summary: e.summary(o, r), wide });
}
