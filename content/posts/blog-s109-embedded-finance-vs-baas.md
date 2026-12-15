---
title: "Embedded Finance vs Banking as a Service: Who Owns the Customer and the Risk?"
seo_title: "Embedded Finance vs Banking as a Service: Who Holds Risk"
description: "Embedded finance vs banking as a service explained with the 2024 joint statement from U.S. bank regulators: who holds deposits, keeps the ledger and carries the risk."
slug: /money-banking/embedded-finance-vs-baas/
type: blog
schema: BlogPosting
draft: false
tracker_id: Blog:S109
primary_keyword: embedded finance vs banking as a service
secondary_keywords: embedded finance vs baas; banking as a service; baas bank partner; pass-through deposit insurance
cluster: Money and Banking
approved_internal_links: /money-banking/saving-vs-investing/; /money-banking/chime-business-model/; /payments/plaid-business-model/
research_record: content/research/blog-s109.json
image: /assets/images/posts/embedded-finance-vs-baas/laptop-bank-selection-1600.jpg
image_alt: A laptop on a desk showing a list of banks to choose from, next to a phone, a notebook and a coffee mug
link_placement_site: 
charts_pending: 0
ai_exceptions: 
ai_exception_reason: 
author: Darlene Aberin
published: 2026-12-23
modified: 2026-12-23
---

# Embedded Finance vs Banking as a Service: Who Owns the Customer and the Risk?

A software platform that offers its users a debit card may call the feature embedded finance. The bank behind the card may call the same setup banking as a service, or BaaS. The embedded finance vs banking as a service question is less about which label is right and more about who does what. The labels overlap, but neither one tells a customer which company holds their money or fixes a missing payment.

The clearest public explanation comes from U.S. bank regulators. On July 25, 2024, the Federal Reserve, the FDIC and the OCC issued a joint statement on banks' arrangements with third parties to deliver deposit products. This guide uses that statement to compare embedded finance vs banking as a service. Sources were reviewed on December 15, 2026. It explains structures and risks for general education, not legal advice.

## Key Takeaways

- **Two angles on one setup:** embedded finance describes a financial feature inside another company's product, while BaaS describes how a bank supplies that feature through partners.
- **Regulators use both terms:** the 2024 joint statement says these arrangements are sometimes called "banking-as-a-service" or "embedded finance," depending on the structure.
- **The bank stays responsible:** regulators say a bank's use of third parties does not reduce its duty to follow all applicable laws.
- **Records are the weak point:** if a bank lacks access to the system of record, it may struggle to know what it owes, which can delay customers' access to deposits.
- **Insurance has limits:** FDIC insurance protects against a bank's failure, not the failure of a nonbank app, and pass-through coverage only applies when set conditions are met.

## Embedded Finance vs Banking as a Service at a Glance

The table compares embedded finance vs banking as a service on the questions customers and operators ask most. It describes common patterns, and each program's contracts set the actual roles.

| Question | Embedded finance | Banking as a service |
|---|---|---|
| What it describes | A financial feature inside a non-financial product | A bank supplying regulated products through partners |
| Who the customer sees | The app or platform brand | Often not visible to the customer |
| Who holds deposits | Usually a partner bank | The partner bank |
| Who keeps the ledger | Varies; sometimes a middleware provider | The bank or a third party under contract |
| Who owns compliance duties | The bank, even when tasks are delegated | The bank |
| Main risk focus | Customer confusion, support gaps | Operations, records and funding concentration |

The legal points in the table come from the regulators' [joint statement on third-party deposit arrangements](https://www.federalreserve.gov/newsevents/pressreleases/files/bcreg20240725c1.pdf). The statement does not define the two terms precisely. It notes they are used for similar arrangements depending on the structure and parties involved.

![First page of the July 25, 2024 joint statement from the Federal Reserve, FDIC and OCC on banks' arrangements with third parties to deliver deposit products](/assets/images/screenshots/joint-statement-third-party-deposits-1600.jpg "Screenshot: Joint Statement on Banks' Arrangements with Third Parties to Deliver Bank Deposit Products and Services, July 25, 2024, captured December 9, 2026.")

## One Product, Several Responsibilities

A single account inside an app can involve several companies. Mapping their jobs is the most useful way to understand the arrangement.

### Who Does What

The joint statement says that in these arrangements a third party, rather than the bank, typically markets, distributes or provides access to the deposit product. It adds that some banks rely on one or more third parties to maintain the deposit and transaction system of record, process payments, perform compliance tasks, provide the customer-facing app, service accounts and handle complaints. Regulators call these firms intermediate platform providers, processors, middleware providers, aggregation layers or program managers.

### A Functional Map

A practical way to read any program is to assign each function to a named party. The regulated deposit account sits with the bank. The customer-facing experience usually sits with the app. The ledger may sit with the bank or a service provider. Payments access may run through a processor. Identity checks and anti-money laundering work may be shared, but the statement says the bank remains responsible for failures whether or not the work is shared.

## Why the Bank Stays Responsible

Outsourcing tasks does not outsource accountability. That principle runs through the regulators' statement.

### The Core Principle

The statement says plainly that a bank's use of third parties to perform certain activities does not diminish its responsibility to comply with all applicable laws and regulations. It covers consumer protection rules, such as fair lending and the bans on unfair, deceptive or abusive practices, and rules on financial crime. The statement also says it re-emphasizes existing guidance and does not create new legal requirements or supervisory expectations.

### Support for Innovation

Regulators also say they support responsible innovation and do not prohibit or discourage banks from serving any class of customer. Banks enter these arrangements to raise deposits, increase revenue, reach new areas or use new technology, the statement notes. The message is not that partnerships are banned. It is that the bank must manage them as if it were running the service itself. The Federal Reserve sent the statement to the banks it supervises with its [SR 24-5 letter](https://www.federalreserve.gov/supervisionreg/srletters/SR2405.htm) on the same day.

![Federal Reserve SR 24-5 letter transmitting the joint statement on banks' arrangements with third parties to deliver deposit products](/assets/images/screenshots/fed-sr-24-5-cover-letter-1600.jpg "Screenshot: Federal Reserve SR 24-5, July 25, 2024, captured December 9, 2026.")

## Why the Ledger Counts More Than the Branding

The customer sees a balance in an app. Whether that balance matches the bank's records is where many problems start.

### Access to Records

Regulators warn that if a bank lacks sufficient access to the deposit and transaction system of record held by a third party, it may struggle to determine what it owes depositors. The statement says such uncertainty can delay customers' access to their deposits. In practice, a customer may see a $2,500 balance in an app while the bank's books show something different. Someone has to decide which record is correct.

### Fragmented Operations

The statement also flags fragmented operations, where deposit functions are split among several third parties. That makes it harder for the bank to check whether each party does its job. Weak contracts add to the problem: where a bank has no direct contract with a firm performing a key function, the statement says it may struggle to identify and control risks. Reconciliation, audit coverage and a plan for vendor failure all follow from this.

## What Deposit Insurance Does and Does Not Cover

Deposit insurance is often the most misunderstood part of embedded finance. Regulators give it its own section.

### Insurance Protects Against Bank Failure

The statement warns that some nonbank firms could be mistaken for insured banks, especially when they mention FDIC insurance in marketing. Customers may not realize that access to their funds depends on the third party, and that deposit insurance does not protect against losses from the third party's failure. Telling customers their money is FDIC insured without that caveat can itself break the FDIC's rules on misrepresenting insurance.

### Pass-Through Coverage Has Conditions

Many app accounts rely on pass-through insurance, where money held in one account is insured for each underlying owner. The statement lists the conditions. The funds must be on deposit at an insured bank. The bank's records must show a basis for pass-through coverage, such as a custodial relationship. Each owner's identity and share must be ascertainable from records. And the relationship must be genuine, with the funds owned by the named owners.

## A Real Example: Chime and Its Partner Banks

Chime offers one of the best-known examples of this model. Its own filing shows how the roles divide.

### Two Partner Banks

Chime's 2025 annual report says its model is rooted in partnerships with two OCC-regulated, FDIC-insured national banks, The Bancorp Bank and Stride Bank. Members get checking and savings accounts, debit cards, secured credit cards and network connections through those banks. Chime supplies the app and the customer relationship. FinLoom's guide to the [Chime business model](/money-banking/chime-business-model/) explains how this split shapes its revenue.

![Chime 2025 Form 10-K section on bank partnerships naming The Bancorp Bank and Stride Bank](/assets/images/screenshots/chime-10k-bank-partnerships-1600.jpg "Screenshot: Chime Financial, Form 10-K for 2025, Our Bank Partnerships, captured December 9, 2026.")

### Benefits on Both Sides

Chime's filing says its partner banks gain inexpensive access to deposits, which lets them grow and diversify their income. Chime earns interchange and service fees in return. This mutual benefit is exactly what the joint statement describes as a reason banks enter such programs. It is also why regulators look at funding concentration, since a large share of a bank's deposits can come from one partner.

## How Revenue Gets Shared

Embedded finance can earn money in several ways. The split between parties is set by private contracts.

### Many Revenue Sources

A program might earn from software subscriptions, card interchange, banking service fees, payment processing or interest-related arrangements. These are different sources with different risks. An app that advertises a free account may earn from card spending, while its bank partner earns from deposits it can lend or invest. Reading which source drives a program helps explain its incentives.

### No Standard Split

There is no reliable industry-wide revenue split between banks and their fintech partners. Contracts differ by bank, program, product, customer type and volume. Claims of a standard percentage split should not be repeated without a primary contract or disclosure behind them. What a reader can say is that the bank and the app each earn something, and the contract decides how much.

## Growth Can Outrun Controls

Fast growth is a goal for most fintech programs. Regulators see it as a risk factor too.

### Misaligned Incentives

The statement says a third party's incentives may not match the bank's, for example when the partner pushes growth with too little attention to compliance. It also warns that rapid growth, in the number or size of arrangements, can leave risk management and operations struggling to keep up. A program that signs up customers faster than it can verify and support them builds risk at the regulated layer.

### Funding and Liquidity

Regulators also flag funding concentration. If a large share of a bank's deposits or revenue comes from one partner, the bank may face liquidity risk and may hesitate to make hard decisions, including ending the arrangement. Rapid balance sheet growth without matching capital is another concern the statement lists. These risks sit with the bank, even when customers only see the app.

## Data Connections Are a Separate Layer

Embedded finance often relies on linking to customers' existing bank accounts. That data layer is different from holding deposits.

### Account Linking Providers

Many apps use data aggregators to verify accounts, check balances and pull transaction history from other banks. These providers do not hold the customer's deposits. They supply data and connectivity to the app. FinLoom's guide to the [Plaid business model](/payments/plaid-business-model/) explains how one large provider charges apps for these services.

### Different Risks

A data provider's risks center on permissions, accuracy and privacy, while a bank partner's risks center on deposits, ledgers and compliance. An app may depend on both. When something goes wrong, a customer should know whether the problem is with the data connection, the app or the bank holding the money, because each has a different path to a fix.

## A Checklist for Customers and Operators

The regulators' statement suggests questions that both customers and businesses can ask before relying on an embedded product.

### For Customers

Customers can check four things. First, the name of the bank that holds the deposits. Second, whether the app's insurance claims explain that coverage protects against bank failure only. Third, who handles complaints and payment disputes. Fourth, what happens to the account if the app closes. The account agreement and disclosures should answer each question in plain terms.

### For Operators

Operators can ask who is the regulated provider, who keeps the authoritative ledger and how often it is reconciled. They can also check which payment rails are used and how disputes and errors are handled. A plan for retrieving records and returning funds if a vendor fails rounds out the list. More vendors are not automatically worse, but every handoff needs to be governed and tested.

## Where Deposits Fit in a Household's Money

For most people, the embedded finance vs banking as a service debate comes down to one question: is my money safe and easy to reach? The answer depends on where the deposits sit.

### Savings Still Need a Plan

An account inside an app can hold emergency savings or everyday spending money, just like a bank account. The same planning rules apply: keep money needed soon in safe, easy-to-reach accounts, and confirm how the account is insured. FinLoom's guide to [saving vs investing](/money-banking/saving-vs-investing/) explains how to match money to goals and time frames, whichever provider holds it.

### Know Your Path to Your Money

Before keeping large balances in an embedded account, a customer can check how to withdraw quickly, which bank holds the funds and what the app says would happen if it shut down. The embedded finance vs banking as a service structure can work well, but customers are better protected when they know each step between their balance and their cash.

## Questions Operators Should Ask Their Bank Partner

Businesses weighing embedded finance vs banking as a service programs can use the regulators' list of risks as a due diligence guide.

### Records and Reconciliation

Operators can ask who holds the system of record, how often the bank reconciles it and whether the bank can see every customer balance directly. These questions follow the statement's warnings about access to records and fragmented operations. Clear answers reduce the chance that customers face delays when something goes wrong.

### Growth and Exit Plans

Operators can also ask how the bank monitors growth, funding concentration and complaint volumes, and what happens if the partnership ends. A plan for moving customers and records to a new provider protects both sides. Regulators list these points because problems have often surfaced during rapid growth or a sudden exit.

## Frequently Asked Questions

### What Is the Difference Between Embedded Finance and BaaS?

Embedded finance describes a financial feature inside another company's product. Banking as a service describes how a bank supplies that feature through partners. Regulators use both terms for similar arrangements.

### Is My Money FDIC Insured in a Fintech App?

Only if it sits at an insured bank and the rules are met. FDIC insurance protects against bank failure, not against the failure of the app or other nonbank firms.

### Who Is Responsible If Something Goes Wrong?

The bank remains responsible for complying with banking and consumer protection laws, even when a fintech partner performs tasks. The app usually handles first-line customer support.

### What Is Pass-Through Deposit Insurance?

It insures each owner of funds held in a pooled account. Records must show the custodial relationship and each owner's identity and share, and the ownership must be genuine.

### Did Regulators Ban Bank and Fintech Partnerships?

No. The 2024 joint statement says regulators support responsible innovation. It highlights risks and good practices, and it does not create new legal requirements.

## Resources

- [Federal Reserve, FDIC and OCC: Joint Statement on Banks' Arrangements With Third Parties to Deliver Bank Deposit Products and Services, July 25, 2024](https://www.federalreserve.gov/newsevents/pressreleases/files/bcreg20240725c1.pdf)
- [Federal Reserve: SR 24-5 Letter](https://www.federalreserve.gov/supervisionreg/srletters/SR2405.htm)
- [Chime Financial: Form 10-K for 2025](https://www.sec.gov/Archives/edgar/data/1795586/000179558626000013/chym-20251231.htm)

*This article explains banking arrangements for general education. It is not legal, regulatory or financial advice.*
