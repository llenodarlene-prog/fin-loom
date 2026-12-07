// Federal Employee Retirement Calculator (FERS) markup.
export default function render(e, ui) {
  const o = {"high3": 95000, "years": 25, "age": 62};
  const r = e.calc(o); const v = e.outputs(o, r);
  const form = `${ui.field('fex-high3', 'High-3 average salary ($)', 'min="1000" max="10000000" step="0.01" value="95000" required', "Your highest average basic pay over any three consecutive years.")}
${ui.field('fex-years', 'Years of creditable service', 'min="1" max="50" step="0.5" value="25" required')}
${ui.field('fex-age', 'Age at retirement', 'min="50" max="80" step="1" value="62" required')}`;
  const results = `${ui.row('Estimated annual annuity', 'annual', v.annual)}${ui.row('Multiplier per year of service', 'rate', v.rate)}${ui.row('Annuity as share of high-3', 'pct', v.pct)}`;
  const wide = `${ui.assumptions(["OPM formula: 1% of high-3 average salary for each year of service, or 1.1% if you retire at 62 or older with at least 20 years.", "The estimate is the basic annuity before reductions for retiring early under the MRA+10 rule, survivor benefit elections or deposits owed.", "Social Security, the FERS supplement, TSP savings and cost-of-living adjustments are not included.", "Check your official estimate through your agency or OPM."])}
${ui.disclaimer()}`;
  return ui.layout({ type: 'fers-retirement', title: 'Federal Employee Retirement Calculator (FERS)', legend: 'Your Service', form, label: 'Estimated monthly FERS annuity', big: v.big, results, summary: e.summary(o, r), wide });
}
