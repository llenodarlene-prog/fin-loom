// FHA Loan Calculator markup.
export default function render(e, ui) {
  const o = {"price": 350000, "down": 3.5, "rate": 6.5, "years": 30, "tax": 1.1, "insurance": 1800};
  const r = e.calc(o); const v = e.outputs(o, r);
  const form = `${ui.field('fhx-price', 'Home price ($)', 'min="10000" max="100000000" step="0.01" value="350000" required')}
${ui.field('fhx-down', 'Down payment (%)', 'min="3.5" max="100" step="0.1" value="3.5" required', "Enter your planned down payment. FHA minimums depend on credit.")}
${ui.field('fhx-rate', 'Interest rate (%)', 'min="0" max="20" step="0.001" value="6.5" required')}
${ui.field('fhx-years', 'Loan term (years)', 'min="16" max="30" step="1" value="30" required', "This calculator covers terms longer than 15 years.")}
${ui.field('fhx-tax', 'Property tax (% of price per year)', 'min="0" max="10" step="0.01" value="1.1"')}
${ui.field('fhx-insurance', 'Homeowners insurance ($ per year)', 'min="0" max="100000" step="0.01" value="1800"')}`;
  const results = `${ui.row('Principal and interest', 'pi', v.pi)}${ui.row('Monthly mortgage insurance (MIP)', 'mip', v.mip)}${ui.row('Upfront MIP added to loan', 'ufmip', v.ufmip)}${ui.row('Total loan with upfront MIP', 'loan', v.loan)}${ui.row('Annual MIP rate', 'bps', v.bps)}${ui.row('How long annual MIP lasts', 'duration', v.duration)}${ui.row('Property tax and insurance', 'taxIns', v.taxIns)}`;
  const wide = `${ui.assumptions(["Upfront MIP is 1.75% of the base loan amount, financed into the loan, per HUD Mortgagee Letter 2023-05.", "Annual MIP for terms over 15 years: base loans up to $726,200 pay 50 bps at 95% LTV or less and 55 bps above 95%; larger loans pay 70 bps or 75 bps. At 90% LTV or less, annual MIP lasts 11 years; otherwise it lasts the mortgage term.", "Annual MIP is shown for the first year using the base loan amount.", "FHA loan limits by county, credit requirements and closing costs are not modeled."])}
${ui.disclaimer()}`;
  return ui.layout({ type: 'fha-loan', title: 'FHA Loan Calculator', legend: 'Your Home and Loan', form, label: 'Estimated total monthly payment', big: v.big, results, summary: e.summary(o, r), wide });
}
