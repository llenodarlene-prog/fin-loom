// Ethereum Gas Fee Calculator markup.
export default function render(e, ui) {
  const o = {"gas": 21000, "basefee": 10, "tip": 1, "price": 3000};
  const r = e.calc(o); const v = e.outputs(o, r);
  const form = `${ui.field('etx-gas', 'Gas used (units)', 'min="21000" max="30000000" step="1" value="21000" required', "A simple ETH transfer uses 21,000 gas. Token swaps and contract calls use more.")}
${ui.field('etx-basefee', 'Base fee (gwei)', 'min="0" max="10000" step="0.01" value="10" required', "Copy the current base fee from a block explorer or your wallet. The default is an example.")}
${ui.field('etx-tip', 'Priority fee (gwei)', 'min="0" max="10000" step="0.01" value="1"', "The tip paid to validators.")}
${ui.field('etx-price', 'ETH price ($)', 'min="0" max="1000000" step="0.01" value="3000" required', "Enter the current price. The default is an example, not a quote.")}`;
  const results = `${ui.row('Fee in ETH', 'eth', v.eth)}${ui.row('Fee in gwei', 'gwei', v.gwei)}`;
  const wide = `${ui.assumptions(["Fee in ETH = gas used \u00d7 (base fee + priority fee) \u00f7 1,000,000,000.", "Fees change block by block. The inputs are values you enter, not live data.", "Layer 2 networks and other blockchains price fees differently."])}
${ui.disclaimer()}`;
  return ui.layout({ type: 'eth-gas-fee', title: 'Ethereum Gas Fee Calculator', legend: 'Your Transaction', form, label: 'Estimated fee in dollars', big: v.big, results, summary: e.summary(o, r), wide });
}
