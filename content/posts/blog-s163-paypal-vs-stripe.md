---
title: "PayPal vs Stripe: Fees, Payouts and Which Fits Your Business"
seo_title: "PayPal vs Stripe: Fees, Payouts and Which Fits"
description: "PayPal vs Stripe compared on published U.S. fees: Stripe 2.9% + $0.30, PayPal 2.99% to 3.49% + $0.49, Braintree 2.89% + $0.29, plus ACH caps, payouts and disputes."
slug: /payments/paypal-vs-stripe/
type: blog
schema: BlogPosting
draft: false
tracker_id: Blog:S163
primary_keyword: paypal vs stripe
secondary_keywords: stripe vs paypal; paypal fees; stripe fees; braintree fees
cluster: Payments
approved_internal_links: /payments/paypal-statistics/; /payments/stripe-alternatives/; /payments/payment-processing-fee-calculator/
research_record: content/research/blog-s163.json
image: /assets/images/posts/stripe-alternatives/shopper-laptop-checkout-1600.jpg
image_alt: 
link_placement_site: 
charts_pending: 0
ai_exceptions: 
ai_exception_reason: 
author: Darlene Aberin
published: 2027-01-19
modified: 2027-01-19
---

# PayPal vs Stripe: Fees, Payouts and Which Fits Your Business

On published U.S. rates, **Stripe** charges **2.9% + $0.30** per successful domestic card transaction. **PayPal** charges **3.49% + $0.49** for PayPal Checkout and **2.99% + $0.49** for standard credit and debit card payments. PayPal's developer platform, **Braintree**, lists **2.89% + $0.29** for standard merchants. On a $100 card sale that works out to $3.20 at Stripe, $3.48 for a card paid through PayPal and $3.98 when the customer pays with a PayPal account.

The PayPal vs Stripe choice is rarely about the headline rate alone. It depends on how customers pay, whether you want a recognizable PayPal button at checkout, how much developer work you can do and which extra services you need. This guide compares the published fee schedules, payout timing and dispute costs using each company's own pages, captured January 1 and January 2, 2027. It is general information, not a recommendation of either service.

## Key Takeaways

- Stripe lists 2.9% + $0.30 per successful domestic card transaction, with no setup fees on standard pricing.
- PayPal lists 3.49% + a fixed fee for PayPal Checkout and 2.99% + a fixed fee for standard card payments; the fixed fee for U.S. dollars is $0.49.
- Braintree, owned by PayPal, lists 2.89% + $0.29 for cards and digital wallets, with an additional 1% for non-USD currency and for cards issued outside the United States.
- For bank payments, Stripe lists 0.8% for ACH Direct Debit with a $5.00 cap, and Braintree lists 0.75% with a $5.00 cap.
- Braintree lists a $15.00 chargeback fee; Stripe directs businesses to its pricing page or contract for dispute fees.
- Stripe says it typically schedules a first payout within 7 to 14 days of a business's first live payment.

## How We Compared PayPal and Stripe

We read Stripe's pricing page and payout documentation on January 1 and 2, 2027. PayPal's merchant and Braintree fee pages block automated reading, so PayPal figures come from screenshots of those public pages captured January 2, 2027. PayPal's merchant fee page shows a last update of November 4, 2026, and its Braintree fee page May 7, 2026. We used U.S. standard rates and left out custom pricing, which both companies offer to larger businesses.

## PayPal vs Stripe Fees Compared

The table lists the published U.S. standard rates for common payment types. PayPal's fixed fee depends on the currency received; for U.S. dollars it is $0.49.

| Payment type | Stripe | PayPal (merchant account) | Braintree (PayPal) |
|---|---|---|---|
| Domestic credit and debit cards | 2.9% + $0.30 | 2.99% + $0.49 | 2.89% + $0.29 |
| PayPal Checkout (customer pays with PayPal) | Not applicable | 3.49% + $0.49 | Subject to PayPal merchant fees |
| Venmo | Not listed | 3.49% + $0.49 (Pay with Venmo) | 3.49% + $0.49 |
| Buy now, pay later | 6% + $0.30 for Affirm | 4.99% + $0.49 for PayPal Pay Later | Not covered in capture |
| ACH bank debit | 0.8%, $5.00 cap | Not covered in capture | 0.75%, $5.00 cap |
| In-person cards | 2.7% + $0.05 (Terminal) | QR code transactions 2.29% + fixed fee | Not covered in capture |
| Non-USD or non-U.S. cards | Not covered on page read | See PayPal fee page | Additional 1% each |

Each provider's section below explains its pricing with a screenshot of its fee page.

### Stripe Pricing

[Stripe's pricing page](https://stripe.com/pricing) lists **2.9% + $0.30** "per successful transaction for domestic cards" and describes standard pricing with "no setup fees" and "no hidden fees." Other listed rates include 0.8% for ACH Direct Debit with a $5.00 cap, 6% + $0.30 for Affirm and 2.7% + $0.05 for in-person Terminal payments. Stripe also offers custom pricing, including IC+ pricing and volume discounts, for large businesses.

![Stripe pricing page showing standard and custom pricing and 2.9% plus $0.30 for domestic cards](/assets/images/screenshots/stripe-pricing-2027.jpg "Stripe pricing page, captured January 2, 2027.")

### PayPal Merchant Pricing

[PayPal's merchant fees page](https://www.paypal.com/us/business/paypal-business-fees) lists standard rates for receiving domestic transactions. PayPal Checkout and PayPal Guest Checkout cost **3.49% + fixed fee**, standard credit and debit card payments **2.99% + fixed fee**, PayPal Pay Later options **4.99% + fixed fee**, and QR code transactions **2.29% + fixed fee**. Send or receive money for goods and services costs 2.99% with no fixed fee listed. The fixed fee for U.S. dollars is $0.49.

![PayPal commercial transaction rates table showing PayPal Checkout at 3.49% plus a fixed fee](/assets/images/screenshots/paypal-merchant-fees.jpg "PayPal merchant fees page, owner-supplied capture, January 2, 2027. Page last updated November 4, 2026.")

![PayPal fixed fee table by currency showing 0.49 USD for U.S. dollars](/assets/images/screenshots/paypal-fixed-fees.jpg "PayPal fixed fees by currency, owner-supplied capture, January 2, 2027.")

## Braintree: PayPal's Developer Platform

[Braintree's fee page](https://www.paypal.com/us/enterprise/paypal-braintree-fees) lists **2.89% + $0.29** per transaction for cards and third-party digital wallets for standard merchants. Transactions presented in a non-USD currency and cards issued outside the United States each add 1%. A chargeback costs $15.00, and pass-through American Express transactions cost $0.15. ACH costs 0.75% per transaction, capped at $5.00. Use of Braintree "is subject to eligibility, application, approval by PayPal."

Braintree competes more directly with Stripe than PayPal's standard merchant account does. Both are built for businesses that want to design their own checkout and connect through an API. Braintree processes PayPal transactions under the merchant's PayPal account terms.

![Braintree commercial transaction rates showing 2.89% plus $0.29 for cards and a $15 chargeback fee](/assets/images/screenshots/braintree-pricing.jpg "PayPal Braintree fees page, owner-supplied capture, January 2, 2027. Page last updated May 7, 2026.")

## What a Sale Costs on Each Option

This illustrative example uses the published U.S. standard rates for a domestic card payment, and for a customer paying with a PayPal account. It ignores currency, international card and dispute fees.

| Sale amount | Stripe card (2.9% + $0.30) | PayPal card (2.99% + $0.49) | PayPal Checkout (3.49% + $0.49) | Braintree card (2.89% + $0.29) |
|---:|---:|---:|---:|---:|
| $20 | $0.88 | $1.09 | $1.19 | $0.87 |
| $100 | $3.20 | $3.48 | $3.98 | $3.18 |
| $500 | $14.80 | $15.44 | $17.94 | $14.74 |

Stripe and Braintree land within a few cents of each other at every size. PayPal's standard merchant rates cost more, partly because of the higher $0.49 fixed fee, which weighs most on small sales. On a $20 sale, the fixed fee alone is about 2.5% of the price.

### Bank Payments Cost Less

For larger invoices, bank payments can cost far less than cards. On a $2,000 ACH payment, Stripe's 0.8% rate would be $16, but its $5.00 cap limits the fee to $5.00. Braintree's 0.75% rate, with the same $5.00 cap, also comes to $5.00. A $2,000 card payment at Stripe's 2.9% + $0.30 would cost $58.30.

### International Payments Add Costs

Cross-border sales add fees on top of the base rate. Braintree adds 1% when a transaction is presented in a non-USD currency and another 1% when the card was issued outside the United States. A $100 sale in euros on a non-U.S. card would therefore cost about $5.18 at Braintree instead of $3.18. PayPal's fixed fee also changes with the currency received, for example 0.39 EUR or 0.59 CAD. Stripe's international card and conversion fees were not shown on the page read for this guide, so the PayPal vs Stripe comparison for cross-border sellers needs each provider's full schedule.

## What a Month of Sales Costs

This illustrative example assumes 500 domestic card sales a month at $40 each, or $20,000 in sales, using the published standard rates.

| Option | Fee per $40 sale | Monthly fees on 500 sales | Share of sales |
|---|---:|---:|---:|
| Braintree card | $1.45 | $723.00 | 3.6% |
| Stripe card | $1.46 | $730.00 | 3.7% |
| PayPal card | $1.69 | $843.00 | 4.2% |
| PayPal Checkout | $1.89 | $943.00 | 4.7% |

At this volume, the gap between Stripe and PayPal Checkout is about $213 a month, or roughly $2,556 a year. Businesses can set that against any sales they might gain by offering PayPal, since some customers prefer to pay that way. The numbers change with sale size, so run the PayPal vs Stripe comparison on your own typical order.

## Payouts and Disputes

**Payouts.** Stripe's [payout documentation](https://docs.stripe.com/payouts) says that after a business's first live payment, "Stripe typically schedules your initial payout to complete within 7–14 days, depending on your industry, country of operation, and risk level." After that, payouts follow a daily, weekly, monthly or manual schedule, and manual payouts "typically take 1–4 business days to arrive." PayPal's payout timing was not covered in the pages captured for this guide.

**Disputes.** Braintree lists a $15.00 chargeback fee. Stripe's [disputes documentation](https://docs.stripe.com/disputes/how-disputes-work) tells businesses to "see Stripe pricing or your Stripe contract for the dispute fees that apply to your business." PayPal's standard merchant dispute fees were not included in the captured pages. Dispute fees can exceed the processing fee on small orders, so check each schedule before choosing. Clear product descriptions and fast refunds can reduce how often disputes happen.

## PayPal vs Stripe Beyond Fees

Fees are only part of the PayPal vs Stripe decision, and for many businesses not the largest part. The services differ in what they offer at checkout and how much setup they need.

### Checkout and Customer Trust

PayPal's strength is its consumer account. Customers who already have PayPal can pay without typing card details, and PayPal Checkout puts its brand on the payment step. Fin Loom's [PayPal statistics](/payments/paypal-statistics/) guide shows PayPal's scale: $1.79 trillion in total payment volume in 2025 and 439 million active accounts. That reach is what merchants pay the higher Checkout rate for.

### Developer Tools and Payment Methods

Stripe is built around its API and says it supports "125+ payment methods and 135+ currencies with a single integration." It also sells billing, invoicing and platform tools, such as subscriptions at 0.7% of subscription volume and invoicing at 0.4% per paid invoice. Braintree offers a similar developer-first model inside PayPal.

## Which Fits Which Business

These PayPal vs Stripe decision points are common patterns, not recommendations:

| If you | Look at |
|---|---|
| Want the lowest published card rate | Stripe or Braintree |
| Want a PayPal button for customers who use PayPal | PayPal Checkout, or Stripe plus PayPal |
| Build a custom checkout with an API | Stripe or Braintree |
| Sell mainly small-ticket items | Compare the fixed fee: $0.30 Stripe, $0.29 Braintree, $0.49 PayPal |
| Take large invoices by bank transfer | Stripe ACH or Braintree ACH, both capped at $5.00 |

Many businesses use both, taking cards through Stripe and adding PayPal as a separate option. If you do, track what share of sales comes through each option for a few months. That mix, multiplied by each rate, gives your real blended cost, which is more useful than comparing headline rates alone. Fin Loom's [Stripe alternatives](/payments/stripe-alternatives/) guide compares other processors, and the [payment processing fee calculator](/payments/payment-processing-fee-calculator/) estimates fees for a given sale amount.

## Frequently Asked Questions

### Is PayPal or Stripe Cheaper?

For domestic card payments, Stripe's published rate of 2.9% + $0.30 is lower than PayPal's standard 2.99% + $0.49. When customers pay with a PayPal account, PayPal charges 3.49% + $0.49. PayPal's Braintree platform lists 2.89% + $0.29, slightly below Stripe. On a $100 sale, that is $3.20 at Stripe, $3.48 or $3.98 at PayPal and $3.18 at Braintree.

### What Is PayPal's Fee for Card Payments?

PayPal lists 2.99% plus a fixed fee for standard credit and debit card payments received through a U.S. merchant account. The fixed fee depends on the currency received and is $0.49 for U.S. dollars. PayPal Checkout, where customers pay with their PayPal account, costs 3.49% plus the same fixed fee.

### What Does Stripe Charge per Transaction?

Stripe's pricing page lists 2.9% + $0.30 per successful transaction for domestic cards, with no setup fees on standard pricing. Other rates include 0.8% for ACH Direct Debit capped at $5.00, 2.7% + $0.05 for in-person Terminal payments and 6% + $0.30 for Affirm buy now, pay later payments.

### What Is Braintree?

Braintree is PayPal's payment platform for businesses that build their own checkout through an API, competing more directly with Stripe. Its U.S. fee page lists 2.89% + $0.29 for cards and digital wallets, an extra 1% for non-USD and non-U.S. cards, and a $15.00 chargeback fee. Use requires an application and approval by PayPal.

### How Long Do Stripe Payouts Take?

Stripe says it typically schedules a business's first payout within 7 to 14 days of its first live payment, depending on industry, country and risk level. After that, payouts follow the schedule the business chooses, such as daily or weekly, and manual payouts typically take 1 to 4 business days to arrive.

### What Are Chargeback Fees at PayPal and Stripe?

Braintree lists a $15.00 chargeback fee for cards and digital wallets. Stripe's documentation says businesses should check Stripe's pricing page or their contract for the dispute fees that apply. PayPal's standard merchant dispute fees were not shown in the pages captured for this guide, so check PayPal's full fee page before relying on any figure.

### Does PayPal Charge a Fixed Fee?

Yes. Most PayPal commercial transaction rates add a fixed fee based on the currency received. For U.S. dollars it is $0.49; for euros it is 0.39 EUR and for UK pounds 0.39 GBP, according to PayPal's fixed fee table. Send or receive money for goods and services is listed at 2.99% with no fixed fee.

### Can I Use Both PayPal and Stripe?

Yes. Many online stores take card payments through one processor and offer PayPal as a separate payment button. Using both adds a second account to manage and reconcile, but it lets customers who prefer PayPal pay that way while other card payments go through the lower-cost processor.

### Which Is Better for Small Businesses?

It depends on how customers pay and the size of each sale. Small-ticket sellers feel PayPal's $0.49 fixed fee most, while Stripe's is $0.30. Businesses whose customers expect a PayPal button may accept PayPal's higher Checkout rate to keep those sales. Comparing your own typical sale size and payment mix gives the clearest answer.

### Does Stripe Accept PayPal?

Stripe's pricing page did not list PayPal as a payment method in the rates captured for this guide, so this guide does not confirm how PayPal works inside Stripe or what it costs. Businesses that want both usually add PayPal's own checkout alongside Stripe. Check Stripe's current payment method list for availability in your country.

### Are There Fees for International Payments?

Braintree adds 1% for transactions in non-USD currencies and another 1% for cards issued outside the United States. PayPal's fixed fee varies by currency received. Stripe's international card and currency conversion fees were not shown on the page read for this guide, so check its full pricing before selling abroad.

### Do PayPal and Stripe Offer Custom Pricing?

Yes. Stripe offers custom pricing for businesses with large volume or unique models, including IC+ pricing, volume discounts and multi-product discounts. Braintree lists standard merchant rates and notes that use is subject to approval. Businesses processing large volumes can ask each provider for a quote.

## Resources

- [Stripe: Pricing](https://stripe.com/pricing)
- [Stripe: Payouts](https://docs.stripe.com/payouts)
- [Stripe: How disputes work](https://docs.stripe.com/disputes/how-disputes-work)
- [PayPal: Merchant fees](https://www.paypal.com/us/business/paypal-business-fees)
- [PayPal: Braintree fees](https://www.paypal.com/us/enterprise/paypal-braintree-fees)
