---
title: "Stripe vs Square Fees in 2026: What a Merchant Pays at Different Ticket Sizes"
seo_title: "Stripe vs Square Fees: What Merchants Pay per Sale in 2026"
description: "Stripe vs Square compared with published U.S. rates: worked fees at $10 to $1,000 tickets, in-person vs online pricing, paid plans and costs a rate table leaves out."
slug: /payments/stripe-vs-square/
type: blog
schema: BlogPosting
draft: false
tracker_id: Blog:S103
primary_keyword: stripe vs square
secondary_keywords: square vs stripe; stripe vs square fees; square processing fees; stripe processing fees
cluster: Payments
approved_internal_links: /payments/paypal-statistics/; /payments/fednow-vs-rtp/; /payments/ach-vs-wire-transfer/; /payments/stripe-vs-square-fee-calculator/
research_record: content/research/blog-s103.json
image: /assets/images/posts/stripe-vs-square/shop-owner-tablet-terminal-1600.jpg
image_alt: A shop owner at a counter checking sales on a tablet next to a card terminal and receipt printer
link_placement_site: 
charts_pending: 0
ai_exceptions: 
ai_exception_reason: 
author: Darlene Aberin
published: 2026-12-17
modified: 2026-12-17
---

# Stripe vs Square Fees in 2026: What a Merchant Pays at Different Ticket Sizes

Two processing fees can look almost identical on a pricing page and still produce very different monthly bills. The Stripe vs Square decision shows this clearly. The final cost depends on how customers pay, how large each sale is and which plan or product the merchant uses.

This guide does not name a winner. Instead, it holds the payment scenario constant and works out the fee from each company's published U.S. rates. Every example below is a FinLoom calculation, not a quote from either provider. Rates were captured from Stripe's and Square's own pricing pages on December 9, 2026, and should be checked again before you sign up.

## Key Takeaways

- **Channel comes first:** Square Free charges 2.6% + 15¢ for tap, dip or swipe and 3.3% + 30¢ for online or invoice payments, so in-person and online sales need separate math.
- **Stripe's standard online rate:** Stripe lists 2.9% + $0.30 per successful transaction for U.S. domestic cards.
- **Fixed fees hit small tickets hardest:** at 2.9% + $0.30, a $10 sale costs $0.59 in fees, an effective 5.9%.
- **Paid plans change the math:** Square Plus costs $49 a month per location and lowers its card rates, which only pays off above certain monthly volumes.
- **Rates are not the whole bill:** hardware, software, disputes, manual entry and international cards can outweigh a small rate gap.

## Stripe vs Square: Published U.S. Rates

A fair Stripe vs Square comparison separates the payment channels before comparing numbers. The table lists the main published U.S. rates as captured on December 9, 2026.

| Payment type | Stripe | Square Free |
|---|---|---|
| Online card, standard | 2.9% + $0.30 | 3.3% + 30¢ (online or invoices) |
| Online through developer API | 2.9% + $0.30 | 2.9% + 30¢ |
| In-person card | 2.7% + $0.05 (Stripe Terminal) | 2.6% + 15¢ (tap, dip or swipe) |
| Manual entry or card on file | Not compared | 3.5% + 15¢ |
| Monthly plan fee | None for standard pricing | $0 per location |

The figures come from [Stripe's pricing page](https://stripe.com/pricing) and [Square's processing fee guide](https://squareup.com/help/us/en/article/5068-what-are-square-s-fees). Square lists separate rates for its Free, Plus and Premium plans. Its online API rate is a distinct category from its standard online and invoice rate, so the two should not be blended.

![Stripe pricing page showing 2.9% plus 30 cents per successful transaction for domestic cards](/assets/images/screenshots/stripe-pricing-domestic-cards-1600.jpg "Screenshot: Stripe pricing, U.S. standard pricing, captured December 9, 2026.")

## Worked Fees at Six Ticket Sizes

The next table applies each published base rate to six sale amounts. It shows the dollar fee on a single payment in each scenario.

| Sale amount | Stripe online, 2.9% + $0.30 | Square Free online, 3.3% + 30¢ | Square Free in person, 2.6% + 15¢ |
|---|---|---|---|
| $10 | $0.59 | $0.63 | $0.41 |
| $25 | $1.03 | $1.13 | $0.80 |
| $50 | $1.75 | $1.95 | $1.45 |
| $100 | $3.20 | $3.60 | $2.75 |
| $250 | $7.55 | $8.55 | $6.65 |
| $1,000 | $29.30 | $33.30 | $26.15 |

These are FinLoom calculations, checked against whole-cent arithmetic. They leave out other charges and assume no rounding beyond the cent. For a $50 online sale, Stripe's base fee is $50 × 0.029 + $0.30, or $1.75. Square Free's online rate gives $1.95, and an in-person Square tap gives $1.45. Each figure describes a different payment context.

![FinLoom calculation table of Stripe and Square Free fees at ticket sizes from 10 to 1,000 dollars](/assets/images/screenshots/finloom-stripe-square-fee-table-1600.jpg "FinLoom calculation from published U.S. rates captured December 9, 2026. Not a provider quote.")

## Why Payment Channel Comes Before Price

The Stripe vs Square question changes as soon as you ask where the customer pays. A cafe taking tap payments is not buying the same thing as a software company billing cards online.

### In-Person Sales

For card-present sales, Square Free lists 2.6% + 15¢ for tap, dip or swipe. Stripe lists 2.7% + $0.05 for domestic cards through Stripe Terminal, with its reader sold separately starting at $59. On a $10 sale the Stripe Terminal fee works out to $0.32 and Square's to $0.41. On a $100 sale, Stripe's is $2.75 and Square's is $2.75. The lower fixed fee helps Stripe on small tickets, while the rates converge as tickets grow.

### Online and Invoice Sales

For online cards, Stripe's standard 2.9% + $0.30 sits below Square Free's 3.3% + 30¢ for online or invoice payments. Square's online API rate matches Stripe at 2.9% + 30¢, but it applies to merchants who build their own checkout on Square's developer tools. A merchant using Square's ready-made online store or invoices pays the higher rate on the Free plan. That gap grows with ticket size, reaching $4.00 on a $1,000 sale.

![Square pricing page showing the Square Free plan with 2.6% plus 15 cents for tap, dip or swipe and 3.3% plus 30 cents online](/assets/images/screenshots/square-free-plan-fees-1600.jpg "Screenshot: Square pricing, U.S. Square Free plan, captured December 9, 2026.")

## Fixed Fees and the Small-Ticket Problem

Most card pricing combines a percentage with a fixed amount per transaction. The fixed part is what makes small sales expensive.

### Effective Rates Rise on Small Sales

At 2.9% + $0.30, a $10 payment carries a $0.59 fee, an effective rate of 5.9%. A $100 payment carries $3.20, or 3.2%. The percentage never changed, but the fixed 30 cents takes a far bigger bite from the small sale. A coffee shop or accessory seller with many low tickets feels the fixed fee much more than a business selling higher-priced goods.

### Same Sales, Different Costs

Consider two hypothetical merchants, each with $10,000 in monthly online sales at 2.9% + $0.30. Merchant A has 100 sales of $100. Merchant B has 1,000 sales of $10. The percentage part costs both $290. The fixed part is $30 for A and $300 for B, so total fees come to $320 against $590. Same revenue, nearly double the processing cost, purely because of transaction count.

## When Square's Paid Plans Pay Off

Square also sells paid plans with lower card rates. Whether they help depends on monthly volume, which makes a simple [break-even calculation](/payments/stripe-vs-square-fee-calculator/) useful.

### What the Plans Charge

Square's pricing page lists Square Plus at $49 a month per location, with 2.5% + 15¢ in person and 2.9% + 30¢ online. Square Premium costs $149 a month per location, with 2.4% + 15¢ in person and 2.9% + 30¢ online. Both plans also bundle extra software features, such as advanced point-of-sale tools and staff management, which some merchants value apart from fees.

### A Break-Even Calculation

Moving from Square Free to Square Plus saves 0.1 percentage point on in-person sales and 0.4 percentage point on online sales. On fees alone, a merchant needs about $49,000 a month of in-person card sales, or about $12,250 of online sales, to recover the $49 plan fee. These are FinLoom calculations that ignore the software features. A merchant who wants those features may come out ahead at lower volumes.

## Build a Monthly Cost Model

A single-sale table helps, but a merchant's real decision rests on a month of mixed payments. A simple model makes the Stripe vs Square comparison concrete.

### A Worked Example

Suppose a business takes 1,000 in-person sales of $25 and 200 online sales of $60 in a month. At 2.6% + $0.15 in person, that portion costs $650 in percentage fees plus $150 fixed, or $800. At 2.9% + $0.30 online, the online portion costs $348 plus $60, or $408. The combined modeled fee is $1,208 on $37,000 of sales. These are illustrative rates chosen to show the method, not a quote.

### Test More Than One Month

The model is most useful when you change the inputs. Shift the mix to 600 in-person and 600 online sales and the total moves, because each channel is priced differently. Run at least three cases: a normal month, a seasonal peak and a growth scenario. Feeding in your own average ticket and transaction count is the fastest way to see which provider's pricing fits your business.

## Costs a Rate Table Leaves Out

Headline rates rarely tell the whole story. Several other costs can outweigh a small difference in processing percentages.

### Hardware and Software

A restaurant may need a terminal, receipt printing and tipping. A retailer may need inventory tools and barcode support. A subscription business may care more about checkout APIs, saved cards and recurring billing. Stripe's reader starts at $59, and Square sells its own hardware. Feature availability varies by plan, so spread equipment costs over their expected life and compare the full setup, not just the rate.

### Disputes, Refunds and International Cards

Square lists 3.5% + 15¢ for manually entered cards and cards on file, which is higher than its tap rate. Both companies publish extra charges for international cards and currency conversion. Disputes also cost staff time to answer. Check how each provider treats refunds and chargebacks in its current terms, because these details change by product and region and are not captured in the base rates above.

## How Fees Affect Profit per Sale

Processing fees come out of the margin on each sale, not out of revenue. Seeing them against profit puts the Stripe vs Square gap in proportion.

### A Margin Example

Take a hypothetical $40 sale with $20 of goods cost and $8 of other variable expenses, leaving $12 before payment fees. An illustrative fee of $1.46 cuts that to $10.54, a 12% drop in profit on the sale. A 10-cent difference between processors looks tiny on a pricing page. Across tens of thousands of sales a year, it adds up to real money.

### When Switching Is Not Worth It

Moving providers carries costs of its own. Stored cards, customer records, invoices and subscriptions may need to be migrated, and staff must learn new tools. If a business would lose features it relies on, a slightly lower rate may not justify the change. Payment speed also plays a part. Instant bank rails, compared in FinLoom's [FedNow vs RTP](/payments/fednow-vs-rtp/) guide, are starting to offer another way to collect money that skips card fees entirely.

## Three Merchant Scenarios

The right answer depends on the business. These hypothetical profiles show how the Stripe vs Square comparison shifts with the operation.

### A Neighborhood Bakery

A bakery runs many small in-person sales and a handful of online catering orders. The fixed fee per transaction and the speed of the checkout line weigh most for it. It should compare a typical busy Saturday, including tips and refunds, rather than relying on its total monthly deposits. Low-ticket card-present pricing will drive most of its cost.

### A Subscription Software Company

A software company bills mostly recurring online cards. It needs retry logic for failed payments, saved payment methods and good reporting. Its fee profile differs from the bakery's even at the same monthly volume, because almost all of its sales are online. Developer tools and billing features may weigh as heavily as the processing rate itself.

### A Mobile Service Business

An electrician who invoices customers after each job and takes the odd in-person deposit has a different profile again. Invoice fees, bank transfer options and how fast money reaches the account weigh more than tap rates. On Square Free, invoices fall under the 3.3% + 30¢ online rate, so a $1,500 invoice carries $49.80 in card fees. The same business should compare real invoices, not a retail checkout model.

## How to Read a Processor's Fee Statement

Once a merchant signs up, the monthly statement is where the real cost shows. Reading it well keeps the Stripe vs Square comparison honest after the switch.

### Find the Effective Rate

Divide total processing fees by total card volume for the month. That single number, the effective rate, captures the mix of channels, ticket sizes and extra charges. A merchant paying 2.9% + $0.30 with many small sales may see an effective rate above 4%. Tracking it month to month shows whether a change in sales mix is quietly raising costs.

### Separate One-Off Charges

Statements can also include charges that do not recur, such as a hardware purchase, a dispute fee or an international card surcharge. Pulling these out shows the underlying processing cost more clearly. Keeping a simple log of each type helps when it is time to compare providers again or to ask for custom pricing.

## Alternatives to Card Payments

Cards are not the only way to get paid. For larger invoices especially, bank transfers can cost far less.

### ACH Bank Transfers

Square lists ACH bank transfers through payment links at 1%, with a $1 minimum and a $5 cap. On a $2,000 invoice that is $5, against $58.30 on Stripe's standard online card rate. For businesses that bill large amounts, bank transfers can be a meaningful saving. FinLoom's guide to [ACH vs wire transfer](/payments/ach-vs-wire-transfer/) explains how these rails differ on speed and recovery.

### Digital Wallets and Payment Apps

Customers increasingly pay with digital wallets, and large networks such as PayPal sit alongside card processors. FinLoom's [PayPal statistics](/payments/paypal-statistics/) guide looks at how one big payment platform makes money and grows. That context helps a merchant see processing fees as one part of a wider payments market, not a fixed cost of doing business.

## A Seven-Step Checklist Before You Choose

Before signing up, a merchant can work through a short list. It keeps the Stripe vs Square decision tied to real data instead of a headline rate.

1. **Confirm your country:** rates above are U.S. rates and do not apply elsewhere.
2. **Match the plan:** check which plan each compared rate belongs to.
3. **Count your channels:** record in-person, online, invoice and manual sales from at least three months.
4. **Calculate by channel:** apply each provider's rate to your real ticket sizes.
5. **Add fixed costs:** include subscriptions, hardware and software.
6. **Read the extras:** check dispute, refund and international card terms.
7. **Get it in writing:** ask each provider to confirm any custom or volume pricing.

## Frequently Asked Questions

### Is Square Cheaper Than Stripe for In-Person Payments?

Not always. Square Free charges 2.6% + 15¢ and Stripe Terminal 2.7% + $0.05, so Stripe costs less on small tickets and they converge near $100.

### What Does Stripe Charge per Transaction?

Stripe lists 2.9% + $0.30 per successful transaction for U.S. domestic cards online. In-person payments through Stripe Terminal are listed at 2.7% + $0.05.

### Why Is Square's Online Rate Higher Than Stripe's?

On the Free plan, Square charges 3.3% + 30¢ for online and invoice payments. Its separate online API rate is 2.9% + 30¢, matching Stripe's standard rate.

### Is Square Plus Worth the Monthly Fee?

On fees alone, Square Plus pays off at about $49,000 a month of in-person sales or $12,250 online. Its extra software features may justify it sooner.

### Are These Fee Examples Real Quotes?

No. They are FinLoom calculations from published U.S. rates captured December 9, 2026. Your actual fees can differ with plan, card type and other charges.

## Resources

- [Stripe: Pricing and Fees](https://stripe.com/pricing)
- [Square: What Are Square's Fees?](https://squareup.com/help/us/en/article/5068-what-are-square-s-fees)
- [Square: Processing Fees, Plans and Software Pricing](https://squareup.com/us/en/pricing)

*This article explains payment pricing for general education. It is not financial or business advice, and published rates can change.*
