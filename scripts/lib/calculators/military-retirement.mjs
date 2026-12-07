// Military Retirement Calculator markup.
export default function render(e, ui) {
  const o = {"high36": 7500, "years": 20, "plan": "high3"};
  const r = e.calc(o); const v = e.outputs(o, r);
  const form = `${ui.select('mix-plan', 'Retirement plan', [["high3", "High-3 (2.5% per year)"], ["brs", "Blended Retirement System (2% per year)"]], 'high3')}
${ui.field('mix-high36', 'High-36 average monthly basic pay ($)', 'min="100" max="100000" step="0.01" value="7500" required', "The average of your highest 36 months of basic pay.")}
${ui.field('mix-years', 'Years of creditable service', 'min="20" max="40" step="0.5" value="20" required', "Regular retirement generally requires at least 20 years.")}`;
  const results = `${ui.row('Estimated annual retired pay', 'annual', v.annual)}${ui.row('Retired pay multiplier', 'mult', v.mult)}${ui.row('Multiplier per year of service', 'per', v.per)}`;
  const wide = `${ui.assumptions(["Under 10 U.S.C. 1409, the multiplier is 2.5% per year of creditable service for High-3, or 2% for members covered by the Blended Retirement System.", "Retired pay = multiplier \u00d7 high-36 average monthly basic pay.", "The REDUX (Career Status Bonus) reduction, special rules above 30 years, reserve retirement points, disability retirement and cost-of-living adjustments are not modeled.", "Check your official estimate with your service branch or DFAS."])}
${ui.disclaimer()}`;
  return ui.layout({ type: 'military-retirement', title: 'Military Retirement Calculator', legend: 'Your Service', form, label: 'Estimated monthly retired pay', big: v.big, results, summary: e.summary(o, r), wide });
}
