---
title: "Stop Loss vs Stop Limit: How Each Order Works and When It Can Fail"
seo_title: "Stop Loss vs Stop Limit: Differences, Risks and Examples"
description: "Stop loss vs stop limit orders explained with SEC and FINRA guidance: how each one triggers, why fills can differ from the stop price, and a worked example."
slug: /markets-stocks/stop-loss-vs-stop-limit/
type: blog
schema: BlogPosting
draft: false
tracker_id: Blog:S113
primary_keyword: stop loss vs stop limit
secondary_keywords: what is a stop limit order; stop loss vs stop limit order; trailing stop loss; stop order vs limit order
cluster: Markets & Stocks
approved_internal_links: /markets-stocks/stock-analysis-fundamentals/; /markets-stocks/technical-analysis-for-stocks/; /markets-stocks/bear-vs-bull-market/; /markets-stocks/position-size-calculator/
research_record: content/research/blog-s113.json
image: /assets/images/posts/stop-loss-vs-stop-limit/stop-and-limit-price-diagram-1600.jpg
image_alt: Diagram of a stock price falling through a stop price, showing a stop loss order filling at the next market price and a stop limit order waiting at its limit price
link_placement_site: 
charts_pending: 0
ai_exceptions: 
ai_exception_reason: 
author: Darlene Aberin
published: 2026-12-28
modified: 2026-12-28
---

# Stop Loss vs Stop Limit: How Each Order Works and When It Can Fail

The difference in stop loss vs stop limit comes down to what happens after the trigger. Both orders wait until a stock trades at a stop price you choose. A stop loss order then becomes a market order, so it will almost always fill, but not necessarily at your stop price. A stop limit order becomes a limit order, so it will not fill below your limit, but it may not fill at all.

This guide explains how each order works, using definitions from the SEC's Investor.gov, FINRA's rulebook and FINRA's guidance on stop orders in volatile markets. It includes an illustrative example with made-up prices and a checklist for choosing between the two. Sources were reviewed on December 27, 2026. This is general education about order types, not a recommendation to buy or sell any security.

## Key Takeaways

- A stop loss order, also called a stop order, becomes a market order once the stop price is reached. It favors getting out over getting a specific price.
- A stop limit order becomes a limit order at the stop price. It protects the price but can leave you holding the stock if the market moves past your limit.
- FINRA warns that stop prices are not guaranteed execution prices, and that a short, sharp price swing can trigger a stop order.
- Under FINRA Rule 5350, a stop or stop limit order is triggered by a transaction at the stop price, not by a quote.
- Check your broker's order types, time limits and handling rules before relying on either order.

## What Is a Stop Loss Order?

Investor.gov's page on [types of orders](https://www.investor.gov/introduction-investing/investing-basics/how-stock-markets-work/types-orders) defines a stop order, also called a stop-loss order, as an order to buy or sell a stock once its price reaches a specified level, the stop price. When the stop price is reached, the stop order becomes a market order.

A sell stop sits below the current price and is generally used to limit a loss or protect a profit on shares you own. A buy stop sits above the current price and is generally used to limit a loss on a short position, according to the same Investor.gov page.

### What a Stop Loss Does Well

Investor.gov's [stop order definition](https://www.investor.gov/introduction-investing/investing-basics/glossary/stop-order) says the advantage is that you do not have to monitor a stock every day. The order waits in the background and acts if the price reaches your level. For someone who cannot watch the market during working hours, that automatic exit is the main appeal.

### Where a Stop Loss Can Disappoint

The same definition lists two drawbacks. A short-term price fluctuation can activate the order, and the price you receive may differ from the stop price, especially in a fast-moving market. Because the order becomes a market order, it fills at whatever price is available next, which can be well below your stop if the price drops quickly.

## What Is a Stop Limit Order?

FINRA's [order types guide for investors](https://www.finra.org/investors/investing/investment-products/stocks/order-types) describes a stop limit order as one in which your stop order is designed to trigger a limit order, instead of a market order. You set two prices: the stop price, which activates the order, and the limit price, which is the worst price you will accept.

A limit order can only fill at the limit price or better, as Investor.gov explains. A sell limit fills only at the limit price or higher, and a buy limit only at the limit price or lower. A stop limit order simply delays that limit order until the stop price is reached.

### What a Stop Limit Does Well

The limit gives you price control. FINRA's [Regulatory Notice 16-19](https://www.finra.org/rules-guidance/notices/16-19) says that by using a stop limit order instead of a regular stop order, a customer receives additional certainty about the price. That can help during a sudden, temporary drop, when a plain stop order might sell far below where the stock trades an hour later.

### Where a Stop Limit Can Disappoint

The same notice warns that because brokers cannot sell below the limit price, there is a possibility that the order will not execute at all. If a stock falls straight through both your stop and your limit, a stop limit order stays unfilled. You keep the shares and every loss that follows, which is the exact outcome many investors placed the order to avoid.

## Stop Loss vs Stop Limit at a Glance

The table summarizes how the two orders behave. Each row reflects the Investor.gov and FINRA sources cited above.

| Feature | Stop Loss (Stop) Order | Stop Limit Order |
|---|---|---|
| Prices you set | Stop price | Stop price and limit price |
| Becomes, once triggered | Market order | Limit order |
| Execution | Very likely once triggered | Not guaranteed |
| Price | Not guaranteed; can be far from the stop | No worse than the limit |
| Main risk | Selling well below the stop in a fast drop | Not selling at all in a fast drop |
| Best suited to | Prioritizing an exit | Prioritizing a minimum price |

FINRA's notice puts the choice plainly: customers should be encouraged to use limit orders when they care more about achieving a target price than about getting an immediate execution regardless of price.

## What Triggers a Stop Order

The trigger is more precise than many investors assume. FINRA's [Rule 5350](https://www.finra.org/rules-guidance/rulebooks/finra-rules/5350) defines a stop order as one that becomes a market order when a transaction occurs at or above the stop price for a buy, or at or below it for a sell. A stop limit order becomes a limit order on the same kind of transaction.

### Trades Versus Quotes

Supplementary material to Rule 5350 adds that a broker may offer an order that activates on something other than a trade, such as a quote at the stop price. If it does, the order cannot be labeled a stop order or a stop limit order, and the broker must disclose the triggering event before you place it. Read the order description in your trading app to see which trigger it uses.

### Why the Trigger Detail Counts

The trigger affects timing. A stock can show a bid near your stop without any trade printing there, and under the rule a true stop order waits for an actual transaction. In a thinly traded stock, trades can be sparse, so the gap between the last trade and the next one may be wide. That is one reason both order types behave less predictably in illiquid shares.

## A Worked Example With Illustrative Prices

The numbers below are hypothetical, chosen only to show the mechanics. They do not describe any real stock or forecast any price.

Suppose you own 100 shares of a stock trading at $50. You want protection if it falls, so you consider two orders:

- A sell stop at $45.
- A sell stop limit with a $45 stop and a $44 limit.

The two scenarios below run both orders through the same price path, first in a calm market and then after an overnight gap.

### Scenario One: A Gradual Decline

The stock drifts lower over several days and trades at $45, then $44.90. The stop loss order triggers at $45 and sells at the next available price, perhaps around $44.90. The stop limit order also triggers at $45 and becomes a limit order at $44, so it can fill at $44.90 too. In a steady market, the two orders end up in roughly the same place.

### Scenario Two: An Overnight Gap

Now the company reports bad news after the close and the stock opens the next morning at $40. Both orders trigger at the first trade at or below $45. The stop loss order becomes a market order and could sell near $40, giving proceeds of about $4,000 instead of the $4,500 the stop price suggested. That $500 shortfall is a Fin Loom calculation from the assumed prices. The stop limit order becomes a limit order at $44, which cannot fill while the stock trades near $40. You still own the shares, worth about $4,000, and the outcome now depends on where the price goes next.

### What the Example Shows

In the stop loss vs stop limit comparison, neither order avoided the drop. The stop loss guaranteed an exit at a worse price, and the stop limit guaranteed a price but no exit. Choosing between them means deciding which risk you would rather carry. A wider gap between the stop and limit prices raises the chance of a fill but lowers the minimum price.

## Volatile Markets and Stop Orders

FINRA's Regulatory Notice 16-19 focuses on what can go wrong when markets swing sharply. It lists several points firms should share with customers, and they are useful for any investor to know.

### What FINRA Warns About

The notice says stop prices are not guaranteed execution prices, and that a stop order can be triggered by a short-lived, dramatic price change after which the stock may return to its earlier level. It also says sell stop orders can add downward pressure during extreme volatility and are then more likely to execute well below the stop price.

### Safeguards Firms May Use

The notice suggests firms consider making stop limit orders the default stop type, restricting when stop orders can trigger around the market open and close, and limiting how long good-til-canceled stop orders last, giving 90 days as an example. Your broker may use some, all or none of these, so its order-entry screens and disclosures are the place to check.

## Trailing Stops and Time Limits

Many brokers offer variations on the basic stop. FINRA's order types guide describes a trailing stop loss order as a stop that sets its stop price as a percentage or dollar amount below the stock's market price at the moment, rather than at a fixed level.

### How a Trailing Stop Moves

A trailing stop follows the price up but not down. If a stock rises, the stop price rises with it by the same distance. If the stock falls, the stop stays where it last was and triggers if the price reaches it. Once triggered it behaves like any other stop, so the gap and slippage risks above still apply.

### Day and Good-Til-Canceled Orders

FINRA's guide notes that market, limit and stop orders can carry time instructions. A day order expires at the end of the trading day if it has not executed. A good-til-canceled order stays active until it executes or you cancel it, subject to any limit your broker sets. Check which one you selected, because a stop you thought was active may have expired.

## How to Choose Between the Two

The right answer to stop loss vs stop limit depends on what you are trying to protect and how the stock usually trades. A short set of questions narrows it down.

### Questions to Ask Before Placing the Order

Is getting out more important than the exact price? A stop loss fits that goal. Would selling far below your stop be worse than holding through a drop? A stop limit fits that goal. How liquid is the stock, and how wide is its usual bid-ask spread? Does it often gap at the open after earnings? Each answer shifts the balance between the two order types.

### Costs and Taxes to Consider

FINRA's guide suggests asking your firm which order types it offers, what they cost and how it handles them in volatile conditions. It also notes that orders with automatic triggers can have unintended tax consequences, such as selling sooner than planned and paying a higher rate on a short-term gain. Neither order type removes market risk.

## Common Mistakes in Stop Loss vs Stop Limit Choices

Most problems with these orders come from setting them once and forgetting how they work. A few habits cause the bulk of the disappointing outcomes described in FINRA's guidance.

### Setting the Limit Too Close to the Stop

A stop limit with the limit price just a cent or two below the stop leaves almost no room for the price to move. In a fast decline the stock can skip past both levels between trades, and the order never fills. The stop loss vs stop limit tradeoff is clearest here: the tighter the limit, the more price control you keep and the less likely you are to exit at all.

### Placing a Stop Too Close to the Current Price

Investor.gov warns that a short-term fluctuation can trigger a stop order. A stop set within the stock's normal daily range may be hit by ordinary noise, selling shares that then recover the same day. FINRA's notice describes exactly that pattern during volatile markets. Looking at how far the stock usually moves in a day before choosing a stop level reduces the chance of an accidental exit.

### Forgetting the Order Is Still Open

A good-til-canceled stop can sit in an account for months. By the time it triggers, the reason for placing it may no longer apply. Reviewing open orders whenever you review a holding keeps the stop loss vs stop limit decision current rather than left over from an earlier plan.

## Where These Orders Fit in a Research Process

An order type controls how a trade executes, not whether a stock is worth owning. The [stock analysis fundamentals](/markets-stocks/stock-analysis-fundamentals/) guide covers the research that comes before any order. Chart-based traders often set stop levels from support and resistance, which the guide to [technical analysis for stocks](/markets-stocks/technical-analysis-for-stocks/) explains, alongside the limits of those signals.

Market conditions also shape how stops behave, since FINRA's warnings center on volatile periods. The comparison of a [bear vs bull market](/markets-stocks/bear-vs-bull-market/) sets out how those broader market phases are defined. To size a position against a planned stop level, the Fin Loom [position size calculator](/markets-stocks/position-size-calculator/) works through the math.

## Frequently Asked Questions

### What Is the Main Difference Between a Stop Loss and a Stop Limit?

A stop loss becomes a market order, so it fills but the price can slip. A stop limit becomes a limit order, protecting the price but possibly not filling.

### Is a Stop Loss the Same as a Stop Order?

Yes. Investor.gov uses stop order and stop-loss order for the same thing: an order that becomes a market order once the stock reaches the stop price you set.

### Can a Stop Limit Order Fail to Execute?

Yes. FINRA notes that a stop limit order cannot sell below its limit price, so if the stock moves past the limit quickly, the order may not execute at all.

### Does a Stop Loss Guarantee My Stop Price?

No. FINRA states that stop prices are not guaranteed execution prices. A triggered order fills at the next market price, which can be far from the stop.

### What Is a Trailing Stop Loss?

FINRA describes it as a stop order set a percentage or dollar amount below the market price, so the stop rises as the stock price rises.

### Do Stop Orders Work Outside Regular Trading Hours?

It depends on your broker. FINRA has suggested firms consider limiting when stop orders can trigger, so check your broker's rules on sessions and order expiry before relying on one.

## Resources

- [Investor.gov: Types of orders](https://www.investor.gov/introduction-investing/investing-basics/how-stock-markets-work/types-orders)
- [Investor.gov: Stop order](https://www.investor.gov/introduction-investing/investing-basics/glossary/stop-order)
- [FINRA: Order types for investors](https://www.finra.org/investors/investing/investment-products/stocks/order-types)
- [FINRA Rule 5350: Stop orders](https://www.finra.org/rules-guidance/rulebooks/finra-rules/5350)
- [FINRA Regulatory Notice 16-19: Stop orders during volatile markets](https://www.finra.org/rules-guidance/notices/16-19)
