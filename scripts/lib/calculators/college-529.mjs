// 529 vs custodial account calculator markup.
export default function render(e, ui) {
  const o = { start: 5000, monthly: 200, years: 18, ret: 6, gainsRate: 15, incomeRate: 22 };
  const r = e.compare(o); const v = e.outputs(o, r);
  const form = `${ui.field('c529-start', 'Starting balance ($)', 'min="0" max="10000000" step="1" value="5000" required')}
${ui.field('c529-monthly', 'Monthly contribution ($)', 'min="0" max="100000" step="1" value="200" required')}
${ui.field('c529-years', 'Years until the money is used', 'min="1" max="40" step="1" value="18" required')}
${ui.field('c529-ret', 'Assumed annual return (%)', 'min="-10" max="20" step="0.1" value="6" required', 'An assumption, not a forecast. Returns vary and can be negative.')}
${ui.advanced(`${ui.field('c529-gainsRate', 'Tax rate on the custodial account gain (%)', 'min="0" max="50" step="0.1" value="15"', 'The rate the gain would be taxed at when sold. Rules for children\'s investment income can change this.')}
${ui.field('c529-incomeRate', 'Income tax rate for a nonqualified 529 withdrawal (%)', 'min="0" max="60" step="0.1" value="22"', 'Earnings in a nonqualified withdrawal are taxed as income plus a 10% additional federal tax.')}`)}`;
  const results = `${ui.row('Total contributions', 'contrib', v.contrib)}${ui.row('Investment growth', 'growth', v.growth)}${ui.row('Custodial account after tax on gain', 'custodial', v.custodial)}${ui.row('529 used for other purposes', 'nonqualified', v.nonqualified)}${ui.row('529 tax saving vs custodial', 'edge', v.edge)}`;
  const wide = `${ui.table('Balance by Year', ['Year', 'Contributions', '529 Balance', 'Custodial After Tax on Gain'], e.tableRows(o))}
${ui.assumptions(['Monthly compounding at the return you enter, with contributions at the end of each month.', 'Qualified 529 withdrawal: earnings are free of federal income tax when used for qualified education expenses (IRS Publication 970).', 'Nonqualified 529 withdrawal: the earnings portion is taxed at the income rate you enter plus a 10% additional federal tax (SEC investor bulletin on 529 plans). Exceptions exist.', 'Custodial account: the gain is taxed once, at sale, at the rate you enter. Yearly taxes on dividends, state taxes, plan fees and financial aid effects are not included.'])}
${ui.disclaimer(true)}`;
  return ui.layout({ type: 'college-529', title: '529 vs Custodial Account Calculator', legend: 'Your Savings Plan', form, label: '529 balance used for qualified education', big: v.big, results, summary: e.summary(o, r), wide });
}
