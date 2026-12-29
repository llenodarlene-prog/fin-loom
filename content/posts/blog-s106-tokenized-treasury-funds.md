---
title: "Tokenized Treasury Funds: What Investors Own, How Yield Works and Where Liquidity Can Fail"
seo_title: "Tokenized Treasury Funds: What You Own and How Yield Works"
description: "Tokenized Treasury funds explained with the SEC's 2026 staff statement and the BENJI fund: what a token represents, how yield accrues and liquidity limits."
slug: /crypto/tokenized-treasury-funds/
type: blog
schema: BlogPosting
draft: false
tracker_id: Blog:S106
primary_keyword: tokenized treasury funds
secondary_keywords: tokenized treasuries; tokenized money market fund; benji token; tokenized securities; real world asset tokenization
cluster: Crypto
approved_internal_links: /crypto/crypto-custody/; /crypto/usdc-vs-usdt/; /money-banking/treasury-bills-vs-cd/
research_record: content/research/blog-s106.json
image: /assets/images/posts/tokenized-treasury-funds/reviewing-financial-charts-1600.jpg
image_alt: A woman at a desk reviewing printed financial charts with a pen, a calculator and a laptop showing graphs
link_placement_site: 
charts_pending: 0
ai_exceptions: 
ai_exception_reason: 
author: Darlene Aberin
published: 2026-12-20
modified: 2026-12-20
---

# Tokenized Treasury Funds: What Investors Own, How Yield Works and Where Liquidity Can Fail

A Treasury investment can be recorded on a blockchain without the investor owning a Treasury bill. That distinction sits at the center of tokenized Treasury funds. Some products represent shares in a registered fund. Others represent a claim on a third party, with different rights and redemption rules. The word "tokenized" alone does not say which.

The answer lives in the product's legal documents: who issued it, what the token represents, who keeps the official ownership record and how holders get cash back. This guide explains tokenized Treasury funds using the SEC staff's January 28, 2026 statement on tokenized securities and Franklin Templeton's BENJI platform as a worked example. Sources were reviewed on December 15, 2026. It is an explanation of structure and risk, not a recommendation to buy, sell or hold any product.

## Key Takeaways

- **A token is not a Treasury bill:** a tokenized fund share is a claim defined by the fund's documents, even when the fund holds government securities.
- **Two SEC categories:** the SEC staff splits tokenized securities into those tokenized by or for the issuer and those tokenized by unaffiliated third parties.
- **Third-party tokens carry extra risk:** the SEC staff says holders may face risks tied to the third party, such as its bankruptcy.
- **BENJI as an example:** Franklin Templeton says one share of its FOBXX fund equals one BENJI token, with the transfer agent keeping the official record.
- **Transfer is not redemption:** moving a token in seconds does not put cash in a bank account; redemption and bank settlement are separate steps.

## Start With the Legal Structure

Every analysis of tokenized Treasury funds should start with one question: what does the token legally represent? The SEC staff's statement gives a useful way to sort the answers.

### What the SEC Staff Says

On January 28, 2026, the SEC's Divisions of Corporation Finance, Investment Management, and Trading and Markets issued a [statement on tokenized securities](https://www.sec.gov/newsroom/speeches-statements/corp-fin-statement-tokenized-securities-012826-statement-tokenized-securities). It describes a tokenized security as a security formatted as or represented by a crypto asset, with ownership records kept at least partly on a crypto network. The staff says such securities generally fall into two categories: those tokenized by or on behalf of the issuer, and those tokenized by unaffiliated third parties.

### Format Does Not Change the Law

The staff states that the format in which a security is issued, onchain or offchain, does not affect how federal securities laws apply. Every offer and sale must still be registered with the SEC unless an exemption applies. The statement is a staff view meant to help firms comply. It is not an approval of any product, and it does not make every token described as a security equal to a registered fund share.

![SEC statement on tokenized securities dated January 28, 2026, describing the two categories and issuer-sponsored tokenized securities](/assets/images/screenshots/sec-tokenized-securities-issuer-1600.jpg "Screenshot: SEC staff Statement on Tokenized Securities, January 28, 2026, captured December 9, 2026.")

## Issuer-Sponsored Versus Third-Party Tokens

The two SEC categories carry different rights and risks. Knowing which category a product falls into is the most useful first step.

### Issuer-Sponsored Tokens

Under the issuer-sponsored model, the issuer or its agent builds blockchain records into the master securityholder file. A transfer of the token on the network then transfers the security itself. The SEC staff notes that the only difference from a traditional security is where the master file is kept. The staff also describes a variant where the token does not carry the security's rights but is used to trigger a transfer on an offchain master file.

### Third-Party Tokens

Under the third-party model, a company unaffiliated with the issuer tokenizes someone else's security. The staff says the token may or may not represent an ownership interest in the underlying security, and may or may not give holders any of its rights. Holders may face risks tied to the third party, such as bankruptcy. The staff describes two forms: custodial tokens backed by a security held in custody, and synthetic tokens giving price exposure through a linked note or swap.

![SEC statement section on third party-sponsored tokenized securities describing custodial and synthetic models](/assets/images/screenshots/sec-tokenized-securities-third-party-1600.jpg "Screenshot: SEC staff Statement on Tokenized Securities, third party-sponsored section, captured December 9, 2026.")

## A Working Example: Franklin Templeton's BENJI

Franklin Templeton runs one of the longest-standing tokenized fund platforms. Its public product page shows how an issuer-sponsored structure works in practice.

### One Share, One Token

Franklin Templeton tokenized a money market fund called the Franklin OnChain U.S. Government Money Fund, ticker FOBXX. Its [BENJI product page](https://digitalassets.franklintempleton.com/benji/) states that one share of FOBXX equals one BENJI token. The fund's transfer agent keeps the official record of share ownership through a proprietary blockchain-integrated system. So the token is a record of a fund share, not a direct holding of the fund's Treasury securities.

### How the Platform Grew

The same page lists the platform's timeline. The Stellar network went live and FOBXX launched in April 2021. A mobile app for retail investors followed in February 2022. Peer-to-peer transfers opened to institutional investors in April 2024 and to retail investors in May 2025. The page lists several networks, including Stellar, Polygon, Arbitrum, Avalanche, Aptos, Base, Solana and BNB Smart Chain. It marks Stellar as available to retail investors and the others as institutional.

![Franklin Templeton BENJI page stating that one share of FOBXX equals one BENJI token and that the transfer agent maintains the official ownership record](/assets/images/screenshots/franklin-benji-one-share-one-token-1600.jpg "Screenshot: Franklin Templeton, Invest with Benji, retrieved December 9, 2026.")

## Treasury Exposure Is Not a Treasury Guarantee

A fund that invests in government securities carries their credit quality, but the investor still owns a fund share. That gap is easy to miss.

### Fund Shares, Not Government Debt

A tokenized government money fund may hold short-term Treasury securities and related instruments. The investor, though, holds what the fund documents say: shares in the fund. The U.S. Treasury owes nothing directly to the token holder. Money market funds are investment products, not FDIC-insured bank deposits, and they carry expenses, investment policies and operating arrangements of their own.

### Compared With Buying Bills Directly

An investor can also buy Treasury bills directly, through TreasuryDirect or a brokerage account. That route gives a direct claim on the government, with no fund expenses but less flexibility on timing. FinLoom's comparison of [Treasury bills vs CDs](/money-banking/treasury-bills-vs-cd/) explains how bills are sold at a discount and paid at face value. A tokenized fund adds a layer of convenience, and a layer of intermediaries, on top of that exposure.

## How Yield Is Generated and Paid

Yield on tokenized Treasury funds comes from the fund's holdings, not from the blockchain. The token only changes how that income is recorded and delivered.

### BENJI's Daily Accrual

Franklin Templeton says BENJI accrues yield daily through newly minted BENJI tokens airdropped into shareholders' wallets. So income shows up as a growing token count rather than a separate cash payment. This changes the timing and form of income, but it does not guarantee any particular yield. The fund's return still depends on short-term interest rates, its holdings and its expenses.

### A Simple Illustration

Consider a hypothetical $10,000 balance with an annualized net yield of 4%. Under a simple, non-compounding approximation, the investor would earn about $400 if that yield held for a full year. This is a FinLoom illustration, not a forecast or a quoted current yield. Actual income changes with interest rates, fees and the fund's portfolio, and a seven-day yield shown on one date describes only that window.

## Where Liquidity Can Break Down

Fast token transfers can create an impression of instant cash access. In practice, getting dollars out involves several steps, each with its own rules.

### Transfer Versus Redemption

Imagine an eligible holder sending tokens to another approved wallet. The blockchain records the move quickly, but no bank account has received cash. The recipient may still need to meet eligibility rules, ask the fund to redeem shares and wait for bank settlement. The fund's documents set that timing. A careful reader separates three things: the wallet transfer, the fund's ownership register and the redemption into dollars.

### Stress and Restrictions

Under market stress, a fund may restrict or delay redemptions under its terms, or bank payment systems may be closed. A token can still move on the blockchain while cash redemption slows. The reverse can also happen: the fund may keep processing redemptions while a wallet app has trouble displaying a balance. Franklin Templeton's timeline lists same-day settlement from May 2026, but each product's current terms govern actual timing.

## Custody, Keys and Transfer Controls

Who holds the token, and who can move or freeze it, shapes the risks of tokenized Treasury funds as much as the portfolio does.

### Who Controls the Keys

Some products let holders use their own eligible wallets, while others rely on a custodian. A holder using self-custody carries the risk of losing access to keys. Losing a wallet is not always the same as losing the fund interest, because the transfer agent keeps the official register. Recovery depends on the issuer's legal records and technology. FinLoom's guide to [crypto custody](/crypto/crypto-custody/) explains the trade-offs between holding keys yourself and using a custodian.

### Freezes and Whitelists

Many tokenized funds limit transfers to approved addresses and can freeze or replace tokens in some situations. These controls help prevent fraud and keep the official register accurate. They also mean the token does not move as freely as an open cryptocurrency. A reader should check who can whitelist addresses, freeze transfers and respond to a fraudulent transfer before relying on transferability.

## Who Can Buy These Products

Eligibility often decides whether a product is relevant at all. It belongs near the top of any review, not at the end.

### Investor Type and Jurisdiction

Some tokenized fund products are open only to certain investor types, through approved platforms or in certain countries. On BENJI, Franklin Templeton marks most networks as institutional, with retail access on Stellar. A product advertised as global may still have strict onboarding and transfer rules. The offering documents decide whether a particular reader can take part.

### Legal Labels Count

A registered investment fund, a private fund interest and an unsecured tokenized note are different things, even when each references Treasury assets. The word "fund" should only describe a product that is a fund under its documents. Before comparing yields, a reader should confirm the legal form, the minimum investment and the identity, tax and custody requirements that apply.

## How Tokenized Funds Differ From Stablecoins

Tokenized Treasury funds and dollar stablecoins are often grouped together, but they are built for different jobs.

### Income Versus a Stable Dollar

A tokenized money market fund passes income from its holdings to shareholders, minus expenses. A dollar stablecoin aims to hold one dollar and, under issuers' terms, does not pay holders the interest earned on reserves. FinLoom's comparison of [USDC vs USDT](/crypto/usdc-vs-usdt/) explains how stablecoin issuers keep reserve income. The two products answer different needs, even when both are backed by short-term government debt.

### Different Rules Apply

A tokenized fund share is a security, subject to securities laws whatever its format, as the SEC staff statement makes clear. A stablecoin follows its issuer's terms and the rules of the jurisdiction where it is issued. Redemption access, eligibility and disclosure also differ. Treating a tokenized fund and a stablecoin as interchangeable cash can lead to surprises when it is time to exit.

## Yield Measures That Are Easy to Confuse

Fund documents and apps often show several yield figures for tokenized Treasury funds. Each answers a different question, so mixing them leads to wrong conclusions.

### Seven-Day Yield Versus Annual Return

A seven-day yield annualizes income from the most recent week. It describes current conditions, not what an investor will earn over the next year. A return over a completed period, such as the past 12 months, describes what happened, not what will happen. Neither one is a promise, and both move as short-term interest rates change.

### Income Credited Versus Cash Received

With daily token accrual, income appears as more tokens rather than cash. Those tokens still need to be redeemed before they become dollars in a bank account. For tax and planning purposes, an investor should track when income is credited, when it is paid out and what fees came off first. The fund's statements and tax documents set out how each is reported.

## Common Misreadings of Tokenized Treasury Funds

A few mistakes come up often in coverage of tokenized Treasury funds. Each comes from treating the token as the investment itself.

### Treating Speed as Safety

A token that moves across a blockchain in seconds can feel safer than a traditional fund share. Speed of transfer says nothing about the quality of the holdings, the fund's redemption terms or the issuer's controls. The underlying portfolio and legal structure carry the risk, whatever the speed of the record.

### Ranking by Market Size

Tokenized products are sometimes ranked by how much value sits in their tokens. Two products of the same size can give very different rights, fees and redemption access. A useful comparison sets out legal claim, holdings, eligibility and costs side by side, with a date on every figure, rather than relying on size.

## A Five-Part Evaluation Framework

A short framework keeps a review of tokenized Treasury funds focused on the facts that drive risk.

1. **Legal claim:** confirm what the token represents and who issued it.
2. **Underlying assets:** check the fund's holdings and how income is calculated.
3. **Official record:** identify who keeps the ownership register, on chain or off.
4. **Access and redemption:** confirm eligibility, transfer rules and how cash is returned.
5. **Fees, custody and recovery:** note expenses, key control and what happens if access is lost.

A smart contract audit is useful evidence about code, but it does not replace the fund's disclosure documents or legal analysis. The two forms of review answer different questions and work best together.

## Frequently Asked Questions

### Is a Tokenized Treasury Fund the Same as a Treasury Bill?

No. A tokenized fund share is a claim on a fund that may hold Treasury bills. The U.S. Treasury owes nothing directly to the token holder.

### What Does One BENJI Token Represent?

Franklin Templeton says one share of its FOBXX money market fund equals one BENJI token, and the fund's transfer agent keeps the official ownership record.

### Does the SEC Approve Tokenized Funds?

No. The SEC staff's January 2026 statement explains how securities laws apply to tokenized securities. It does not approve or endorse any particular product or issuer.

### Can I Redeem a Tokenized Fund Instantly?

Not necessarily. Moving a token and redeeming fund shares for cash are separate steps, each governed by the fund's terms, eligibility rules and bank settlement timing.

### How Does BENJI Pay Yield?

Franklin Templeton says BENJI accrues yield daily through newly minted tokens airdropped into shareholders' wallets. Yield depends on the fund's holdings and expenses.

## Resources

- [SEC: Statement on Tokenized Securities, January 28, 2026](https://www.sec.gov/newsroom/speeches-statements/corp-fin-statement-tokenized-securities-012826-statement-tokenized-securities)
- [Franklin Templeton: Invest With Benji](https://digitalassets.franklintempleton.com/benji/)
- [TreasuryDirect: Treasury Bills](https://www.treasurydirect.gov/marketable-securities/treasury-bills/)

*This article explains tokenized investment products for general education. It is not investment, legal or tax advice, and it is not a recommendation to buy, sell or hold any security or digital asset.*
