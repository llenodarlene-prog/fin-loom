---
title: "Stablecoin Payments in 2027: What Merchants Pay, What Customers Get and How to Measure Real Use"
seo_title: "Stablecoin Payments in 2027: Fees, Refunds and Real Use"
description: "Stablecoin payments in 2027: Stripe charges 1.5% versus 2.9% plus 30 cents for cards, settles in dollars and offers no disputes. See fees, refunds and how to measure real use."
slug: /crypto/stablecoin-payments/
type: blog
schema: BlogPosting
draft: false
tracker_id: Blog:S134
primary_keyword: stablecoin payments
secondary_keywords: accept stablecoin payments; stripe stablecoin payments; usdc payments; stablecoin checkout
cluster: Crypto
approved_internal_links: /crypto/crypto-custody/; /crypto/stablecoin-statistics/; /crypto/usdc-vs-usdt/
research_record: content/research/blog-s134.json
image: /assets/images/posts/stablecoin-payments/shop-counter-card-payment-1600.jpg
image_alt: A shop assistant at a counter taking a payment from a customer holding a card near a payment terminal
link_placement_site: 
charts_pending: 0
ai_exceptions: 
ai_exception_reason: 
author: Darlene Aberin
published: 2027-01-10
modified: 2027-01-10
---

# Stablecoin Payments in 2027: What Merchants Pay, What Customers Get and How to Measure Real Use

Stablecoin payments let a customer pay with a dollar-backed token such as USDC while the merchant receives ordinary dollars. Stripe, one of the largest payment processors, now lists stablecoin payments at **1.5% of the transaction amount**, against **2.9% plus 30 cents** for a standard domestic card payment. Its documentation says completed payments **settle in the merchant's Stripe balance in local currency**, refunds go back **as stablecoins to the customer's original wallet**, and there is **no dispute support**.

That last point is the trade-off at the center of stablecoin payments: lower fees for the merchant, fewer protections for the customer. This guide explains how checkout works, what the fees look like, why blockchain transfer data says little about shopping, and how to judge real merchant use. It is information, not a recommendation to use or hold any stablecoin.

## Key Takeaways

- Stripe prices stablecoin payments at 1.5% of the transaction amount; its standard domestic card rate is 2.9% plus $0.30.
- Stripe accepts USDC on the Tempo, Ethereum, Solana, Polygon and Base networks, plus USDP and USDG on some networks for U.S. customers only.
- Payments settle to the merchant in local currency, with USD presentment and other currencies in private preview.
- Refunds are paid back in stablecoins to the customer's original wallet, and Stripe lists no dispute support for the method.
- Stripe sets a customer limit of $10,000 per transaction and excludes sanctioned countries.
- Most stablecoin transfer volume on blockchains is not shopping, so it overstates payment use.

## How a Stablecoin Checkout Works

A stablecoin checkout looks a lot like paying with a digital wallet. According to [Stripe's stablecoin payments documentation](https://docs.stripe.com/payments/stablecoin-payments), the customer is redirected to a Stripe crypto checkout page, chooses a stablecoin and a payment network, and connects a crypto wallet to approve the payment. The merchant does not have to hold or manage crypto. The completed payment settles in the merchant's Stripe balance in local currency.

| Feature | What Stripe lists for stablecoin payments |
|---|---|
| Accepted tokens | USDC on Tempo, Ethereum, Solana, Polygon and Base; USDP on Ethereum and Solana (U.S. only); USDG on Ethereum (U.S. only) |
| Customer locations | Global, excluding sanctioned countries |
| Presentment currency | USD, with other currencies in private preview |
| Merchant settlement | Stripe balance in local currency |
| Recurring payments | Yes |
| Refunds | Yes, returned as stablecoins to the original wallet |
| Dispute support | No |
| Payout timing | Varies by network |
| Transaction limit | $10,000 per transaction |

For the merchant, the payment behaves like other balance-funded income once it settles. For the customer, it behaves like sending a token from a wallet, which is final once confirmed.

## What Merchants Pay: Stablecoins vs Cards

On [Stripe's pricing page](https://stripe.com/pricing), stablecoin payments cost 1.5% of the transaction amount, while standard domestic card payments cost 2.9% plus $0.30 per successful transaction. The gap is largest on small and mid-size payments because of the card fee's fixed 30 cents.

| Purchase | Stablecoin fee at 1.5% | Card fee at 2.9% + $0.30 | Difference |
|---:|---:|---:|---:|
| $25 | $0.38 | $1.03 | $0.65 |
| $100 | $1.50 | $3.20 | $1.70 |
| $500 | $7.50 | $14.80 | $7.30 |
| $1,000 | $15.00 | $29.30 | $14.30 |
| $5,000 | $75.00 | $145.30 | $70.30 |

These are Fin Loom calculations from Stripe's published list prices. Real costs can differ with negotiated pricing, international cards, currency conversion and other fees. Card processing fees also vary between providers, so the card column above is one example, not a market average.

A lower fee is only part of the picture. A merchant that adds stablecoin payments also has to consider how many customers will use them, how refunds will be handled, and what happens when a customer has a problem with an order and cannot file a dispute.

## What Customers Give Up

Card payments come with dispute rights. A cardholder who is charged for something that never arrived can usually ask the card issuer to investigate and reverse the charge. Stablecoin payments through Stripe list no dispute support, so the customer's recourse is the merchant's own refund policy.

Refunds also work differently. Stripe returns refunds as stablecoins to the customer's original wallet. If that wallet has been lost, closed or emptied, getting the money back can be harder than reversing a card payment. A mistaken payment to the wrong address on a blockchain is generally final.

There are possible benefits too. A customer abroad without a U.S. card, or who prefers not to share card details, may find a stablecoin checkout useful. Payments can move outside card network hours, and recurring payments are supported.

## Why Blockchain Traffic Overstates Stablecoin Payments

Headlines about stablecoins often quote huge transfer volumes measured on blockchains. Those numbers count every movement of tokens: trades on exchanges, transfers between a company's own wallets, automated trading programs and moves between platforms. Only a small and hard-to-measure share is someone paying a merchant for goods or services.

The guide to [stablecoin statistics](/crypto/stablecoin-statistics/) explains in detail why transfer volume overstates payments and why wallet address counts are not user counts. The short version is that a single dollar of stablecoin can be counted many times as it moves, while a purchase happens once.

| Measure | What it counts | Does it show shopping? |
|---|---|---|
| On-chain transfer volume | Every token movement | No; mostly trading and internal moves |
| Active addresses | Wallet addresses that transacted | No; one person can have many |
| Stablecoin supply | Tokens in circulation | No; shows size, not use |
| Processor checkout volume | Payments completed at merchants | Yes, for that processor |
| Merchant acceptance count | Businesses offering stablecoin checkout | Partly; offering is not the same as use |

## How to Measure Real Merchant Use

Real merchant use of stablecoin payments is best measured from the payment side, not the blockchain side. Four questions help.

**How many merchants offer it?** A processor adding stablecoin checkout makes it available to many businesses, but availability is not use.

**What share of checkouts use it?** The useful figure is stablecoin payments as a share of all payments at merchants that offer it. Few companies publish this.

**What is the average payment size?** Small, frequent purchases point to everyday shopping; large, rare ones point to business or cross-border payments.

**How many payments are refunded?** A high refund rate can signal confusion or friction at checkout.

Until processors or merchants publish figures like these, claims about how much shopping happens in stablecoins should be treated as estimates. The fee and feature details above are documented. The size of consumer use is not.

## Network Choice and Customer Costs

The network a customer chooses affects their own cost and the speed of the payment. Stripe supports several networks for USDC, and its documentation says payout timing varies by network. Customers may also pay a network fee, sometimes called a gas fee, to the blockchain on top of the purchase price. That fee goes to the network, not to Stripe or the merchant, and it can rise when a network is busy.

For a customer, picking a network with low fees and confirming that the wallet holds the right token on that network avoids failed or costly payments. For a merchant, explaining at checkout which networks are accepted cuts down on payments sent to the wrong place, which are generally hard or impossible to recover. A short note on the checkout page naming each supported network does most of this work.

## Reserves and the Stable Part of a Stablecoin

A stablecoin is only as stable as its backing. Circle, the issuer of USDC, publishes a [transparency page](https://www.circle.com/transparency) with the composition of the reserves held for USDC holders and states that USDC is redeemable one to one for U.S. dollars. A merchant using a processor like Stripe receives dollars at settlement, so it is not holding the token. A customer holding stablecoins in a wallet is relying on the issuer's reserves and redemption terms.

Differences between the major stablecoins, including how their reserves and disclosures compare, are covered in the guide to [USDC vs USDT](/crypto/usdc-vs-usdt/). How tokens are held and protected is the subject of the guide to [crypto custody](/crypto/crypto-custody/).

## A Worked Example: What a Merchant Saves

The fee gap looks large in percentage terms, but the dollar saving depends on how many customers choose stablecoins. Consider an online shop with $200,000 a year in sales from 4,000 orders averaging $50.

On cards alone, at Stripe's list price of 2.9% plus $0.30, each $50 order costs $1.75 in fees, or $7,000 a year. A stablecoin order of the same size costs $0.75 at 1.5%. The saving is $1.00 per order that switches.

| Share of orders paid in stablecoins | Orders switched | Annual fee saving |
|---:|---:|---:|
| 1% | 40 | $40 |
| 5% | 200 | $200 |
| 10% | 400 | $400 |
| 25% | 1,000 | $1,000 |

These are Fin Loom calculations on assumed figures. The point is that adoption, not the fee rate, drives the saving. Unless a meaningful share of customers already hold stablecoins and want to pay with them, the saving stays small, and the merchant still carries the work of handling a new refund process.

## When Stablecoin Checkout Makes More Sense

Some businesses are better placed than others to gain from stablecoin payments.

**Sellers with many international customers.** Customers without a U.S. card, or in places where card payments to U.S. merchants are hard, may find a stablecoin checkout easier.

**Digital goods and services.** Software, subscriptions and online services can be delivered instantly, which reduces the chance of disputes over undelivered items.

**Businesses with crypto-native customers.** A customer base that already holds stablecoins is more likely to use the option.

**Higher-value orders below the limit.** Because the card fee has a percentage part, the dollar saving grows with order size, up to Stripe's $10,000 per-transaction cap.

For a local shop selling physical goods to card-paying customers, the case is weaker, since few customers are likely to switch.

## Questions for a Merchant Considering Stablecoin Payments

1. **Who will use it?** Estimate how many customers already hold stablecoins and would pay this way.
2. **What does it cost in total?** Compare the 1.5% list fee with your actual card costs, including fixed fees.
3. **How will refunds work?** Plan for refunds paid to the customer's original wallet.
4. **How will customer problems be handled?** Without disputes, a clear refund policy carries more weight.
5. **Which tokens and networks?** Check which ones the processor supports for your customers' locations.
6. **What are the accounting and tax steps?** Settlement in local currency simplifies records, but check with an accountant.
7. **What about limits?** Note the $10,000 per-transaction cap for larger orders.

## Questions for a Customer Paying With a Stablecoin

1. **Is the merchant reputable?** With no dispute process, the merchant's refund policy is your main protection.
2. **Is the network right?** Sending on the wrong network or to the wrong address can mean losing the payment.
3. **Can you keep the wallet?** Refunds go back to the original wallet, so keep access to it.
4. **What are the network fees?** Your wallet may charge a network fee on top of the price.
5. **Would a card be safer for this purchase?** For expensive or uncertain purchases, card dispute rights may be worth more than any saving.

## Frequently Asked Questions

### What Are Stablecoin Payments?

Stablecoin payments let a customer pay with a token designed to hold a steady value, usually one U.S. dollar, such as USDC. Through processors like Stripe, the customer pays from a crypto wallet while the merchant receives ordinary currency in its balance. The merchant does not need to hold or manage the stablecoin itself.

### How Much Do Stablecoin Payments Cost Merchants?

Stripe lists stablecoin payments at 1.5% of the transaction amount. Its standard domestic card rate is 2.9% plus $0.30 per successful transaction. On a $100 purchase, that is about $1.50 for stablecoins versus $3.20 for a card, by Fin Loom's calculation from list prices. Negotiated rates and other fees can change the comparison.

### Which Stablecoins Does Stripe Accept?

Stripe's documentation lists USDC on the Tempo, Ethereum, Solana, Polygon and Base networks, USDP on Ethereum and Solana for U.S. customers, and USDG on Ethereum for U.S. customers. Customers can be located globally except in sanctioned countries. Supported tokens and networks can change, so checking the current documentation is wise.

### Do Merchants Receive Stablecoins or Dollars?

Through Stripe, completed stablecoin payments settle in the merchant's Stripe balance in local currency, so the merchant receives regular money rather than tokens. Presentment is in U.S. dollars, with other currencies in private preview. Payout timing varies by network, according to Stripe's documentation.

### Can I Dispute a Stablecoin Payment?

Stripe lists no dispute support for stablecoin payments. Unlike a card payment, there is no chargeback process through a card issuer. If something goes wrong, the customer has to rely on the merchant's refund policy. That makes the merchant's reputation and stated refund terms much more important.

### How Do Stablecoin Refunds Work?

Stripe returns refunds as stablecoins to the customer's original wallet. Partial refunds are supported. Because the money goes back to the same wallet, customers should keep access to it. If the wallet is lost or closed, recovering a refund can be difficult.

### Is There a Limit on Stablecoin Payments?

Stripe sets a customer transaction limit of $10,000 per transaction for stablecoin payments. Larger purchases would need another payment method or several separate payments, subject to the merchant's own rules. Limits can change, so the processor's documentation is the place to confirm the current figure.

### Why Do Blockchain Volumes Overstate Stablecoin Payments?

On-chain transfer volume counts every token movement, including exchange trading, transfers between a company's own wallets and automated trading. Only a small, hard-to-measure share is a purchase from a merchant. A single dollar of stablecoin can be counted many times as it moves, while a purchase happens once.

### Are Stablecoin Payments Safe?

They carry different risks from cards. Payments are final once confirmed, there is no dispute process through Stripe, and sending to the wrong address or network can mean losing the money. The token's value also depends on the issuer's reserves and redemption terms. Fin Loom does not recommend using or holding any stablecoin.

### Do Stablecoin Payments Support Subscriptions?

Stripe lists recurring payments as supported for stablecoin payments, so merchants can use them for off-session payments such as subscriptions. The customer still needs a funded wallet for each charge. Merchants should explain clearly how to cancel and how refunds work for recurring stablecoin charges.

### What Backs a Stablecoin Like USDC?

Circle, the issuer of USDC, publishes a transparency page showing the composition of the reserves held for USDC holders and states that USDC is redeemable one to one for U.S. dollars. A customer holding USDC relies on those reserves and Circle's redemption terms. A merchant paid through Stripe receives currency at settlement instead.

### How Can I Tell If Stablecoin Shopping Is Really Growing?

Look for payment-side figures rather than blockchain totals: how many merchants offer stablecoin checkout, what share of their payments use it, the average payment size and the refund rate. Few companies publish these yet. Until they do, claims about consumer stablecoin spending should be treated as estimates.

## Resources

- [Stripe: Stablecoin payments documentation](https://docs.stripe.com/payments/stablecoin-payments)
- [Stripe: Pricing](https://stripe.com/pricing)
- [Circle: USDC transparency](https://www.circle.com/transparency)
