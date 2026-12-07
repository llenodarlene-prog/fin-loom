// Reverse Mortgage Calculator markup.
export default function render(e, ui) {
  const o = {"value": 500000, "limit": 1000000, "plf": 45, "mip": 2, "costs": 6000, "mortgage": 50000};
  const r = e.calc(o); const v = e.outputs(o, r);
  const form = `${ui.field('rex-value', 'Home value ($)', 'min="10000" max="100000000" step="0.01" value="500000" required')}
${ui.field('rex-limit', 'HECM lending limit ($)', 'min="10000" max="100000000" step="0.01" value="1000000" required', "HUD sets this each year. Enter the current figure from HUD or your lender.")}
${ui.field('rex-plf', 'Principal limit factor (%)', 'min="10" max="80" step="0.1" value="45" required', "From your lender. It depends on age and the expected interest rate. The default is an example only.")}
${ui.field('rex-mip', 'Upfront mortgage insurance (% of home value used)', 'min="0" max="3" step="0.01" value="2"', "Enter the rate from your loan estimate. HUD rules cap it at 3%. The default is an example only.")}
${ui.field('rex-costs', 'Other closing costs ($)', 'min="0" max="1000000" step="0.01" value="6000"')}
${ui.field('rex-mortgage', 'Existing mortgage to pay off ($)', 'min="0" max="100000000" step="0.01" value="50000"')}`;
  const results = `${ui.row('Home value used (lesser of value and limit)', 'mca', v.mca)}${ui.row('Principal limit', 'principal', v.principal)}${ui.row('Upfront mortgage insurance', 'upfront', v.upfront)}${ui.row('Existing mortgage paid off', 'payoff', v.payoff)}`;
  const wide = `${ui.assumptions(["Principal limit = the lesser of home value and the HECM lending limit \u00d7 the principal limit factor from your lender.", "Net funds = principal limit \u2212 upfront mortgage insurance \u2212 closing costs \u2212 existing mortgage payoff.", "First-year disbursement limits, ongoing mortgage insurance, interest accrual and payout options are not modeled.", "Counseling and ongoing borrower obligations apply. Get a full estimate from a HUD-approved lender."])}
${ui.disclaimer()}`;
  return ui.layout({ type: 'reverse-mortgage', title: 'Reverse Mortgage Calculator', legend: 'Your Home and Loan Estimate', form, label: 'Estimated net funds available', big: v.big, results, summary: e.summary(o, r), wide });
}
