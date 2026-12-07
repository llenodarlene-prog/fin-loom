// Social Security Benefits Tax Calculator markup.
export default function render(e, ui) {
  const o = {"benefits": 24000, "other": 30000, "exempt": 0, "status": "single"};
  const r = e.calc(o); const v = e.outputs(o, r);
  const form = `${ui.select('ssx-status', 'Filing status', [["single", "Single, head of household or qualifying surviving spouse"], ["joint", "Married filing jointly"], ["separate", "Married filing separately, lived with spouse"]], 'single')}
${ui.field('ssx-benefits', 'Social Security benefits for the year ($)', 'min="0" max="1000000" step="0.01" value="24000" required', "Box 5 of Form SSA-1099.")}
${ui.field('ssx-other', 'Other income ($)', 'min="0" max="100000000" step="0.01" value="30000"', "Wages, pensions, IRA withdrawals, interest and other taxable income.")}
${ui.field('ssx-exempt', 'Tax-exempt interest ($)', 'min="0" max="100000000" step="0.01" value="0"')}`;
  const results = `${ui.row('Combined income for the test', 'prov', v.prov)}${ui.row('Share of benefits taxable', 'share', v.share)}${ui.row('Base amount for your status', 'base', v.base)}${ui.row('Second threshold', 'second', v.second)}`;
  const wide = `${ui.assumptions(["Combined income = other income + tax-exempt interest + half of benefits, a simplified version of the IRS Publication 915 worksheet.", "Base amounts: $25,000 single, head of household or qualifying surviving spouse; $32,000 married filing jointly; $0 married filing separately and living with your spouse.", "Up to 50% of benefits can be taxable above the base amount, and up to 85% above $34,000 ($44,000 joint). The calculator shows the taxable amount, not the tax owed.", "Some adjustments in the full worksheet are not included. Check Publication 915 for your return."])}
${ui.disclaimer()}`;
  return ui.layout({ type: 'ss-benefits-tax', title: 'Social Security Benefits Tax Calculator', legend: 'Your Income', form, label: 'Taxable Social Security benefits', big: v.big, results, summary: e.summary(o, r), wide });
}
