<?php
// Fin Loom calculators for the MCP server. Each is a line-for-line port of the browser engine in
// src/scripts/calc-<id>.js, with the same input limits; tests/mcp-server.test.mjs checks that both
// give the same numbers. Inputs: [min, max] plus optional flags.
declare(strict_types=1);

// pmt: plain payment formula. pmt0: same, but 0 for a zero or negative balance. bal: balance after k payments.
$pmt = fn(float $b, float $rate, float $n): float => ($i = $rate / 1200) == 0 ? $b / $n : $b * $i / (1 - (1 + $i) ** -$n);
$pmt0 = fn(float $b, float $rate, float $n): float => $b <= 0 ? 0.0 : $pmt($b, $rate, $n);
$bal = function (float $b, float $rate, float $n, float $k) use ($pmt0): float {
    $i = $rate / 1200; $p = $pmt0($b, $rate, $n);
    return $i == 0 ? $b - $p * $k : $b * (1 + $i) ** $k - $p * ((1 + $i) ** $k - 1) / $i;
};
// Vehicle-style loans (auto, boat, land, mobile home, motorcycle) share one engine on the website.
$vehicle = fn(string $name, string $url, string $summary, int $maxYears, bool $tradeReducesTax) => [
    'name' => $name, 'url' => $url, 'summary' => $summary,
    'inputs' => ['price' => [100, 100000000, 'price $'], 'down' => [0, 100000000, 'down payment $'], 'trade' => [0, 100000000, 'trade-in value $', 'default' => 0], 'tax' => [0, 20, 'sales tax %'], 'fees' => [0, 1000000, 'fees $', 'default' => 0], 'rate' => [0, 40, 'annual rate %'], 'years' => [0.5, $maxYears, 'term years']],
    'rule' => fn(array $o) => $o['down'] + $o['trade'] > $o['price'] ? 'The down payment and trade-in cannot be more than the price.' : null,
    'run' => function (array $o) use ($pmt0, $tradeReducesTax): array {
        $taxable = max($o['price'] - ($tradeReducesTax ? $o['trade'] : 0), 0); $taxAmt = $taxable * $o['tax'] / 100;
        $financed = max($o['price'] - $o['down'] - $o['trade'] + $taxAmt + $o['fees'], 0);
        $n = (int) round($o['years'] * 12); $pay = $pmt0($financed, $o['rate'], $n); $total = $pay * $n;
        return ['taxAmt' => $taxAmt, 'financed' => $financed, 'n' => $n, 'pay' => $pay, 'total' => $total, 'interest' => $total - $financed, 'allIn' => $total + $o['down'] + $o['trade']];
    },
];

return [
    'mortgage' => [
        'name' => 'Mortgage Calculator', 'url' => '/money-banking/mortgage-calculator/',
        'summary' => 'monthly house payment with principal, interest, tax, insurance, HOA and PMI',
        'inputs' => ['price' => [10000, 100000000, 'home price $'], 'down' => [0, 100, 'down payment %'], 'rate' => [0, 20, 'annual rate %'],
            'years' => [5, 40, 'loan term', 'integer' => true], 'tax' => [0, 10, 'property tax % of price per year'],
            'insurance' => [0, 100000, 'insurance $ per year'], 'hoa' => [0, 100000, 'HOA $ per month'], 'pmi' => [0, 5, 'PMI % of loan per year']],
        'run' => function (array $o) use ($pmt): array {
            $loan = $o['price'] * (1 - $o['down'] / 100); $n = $o['years'] * 12;
            $pi = $loan <= 0 ? 0.0 : $pmt($loan, $o['rate'], $n);
            $taxM = $o['price'] * $o['tax'] / 100 / 12; $insM = $o['insurance'] / 12;
            $pmiM = $o['down'] < 20 ? $loan * $o['pmi'] / 100 / 12 : 0.0;
            return ['loan' => $loan, 'downAmt' => $o['price'] - $loan, 'pi' => $pi, 'taxM' => $taxM, 'insM' => $insM, 'pmiM' => $pmiM,
                'hoa' => $o['hoa'], 'total' => $pi + $taxM + $insM + $pmiM + $o['hoa'], 'interest' => $pi * $n - $loan];
        },
    ],
    'loan-payment' => [
        'name' => 'Loan Payment Calculator', 'url' => '/money-banking/loan-payment-calculator/',
        'summary' => 'fixed monthly payment and total interest on a loan',
        'inputs' => ['amount' => [100, 100000000, 'loan amount $'], 'rate' => [0, 40, 'annual rate %'], 'years' => [0.5, 40, 'term in years']],
        'run' => function (array $o) use ($pmt): array {
            $n = (int) round($o['years'] * 12); $pay = $pmt($o['amount'], $o['rate'], $n);
            return ['n' => $n, 'pay' => $pay, 'total' => $pay * $n, 'interest' => $pay * $n - $o['amount']];
        },
    ],
    'cagr' => [
        'name' => 'CAGR Calculator', 'url' => '/investing/cagr-calculator/',
        'summary' => 'compound annual growth rate between two values',
        'inputs' => ['begin' => [0.01, 1000000000000, 'beginning value $'], 'end' => [0, 1000000000000, 'ending value $'], 'years' => [0.1, 100, 'years']],
        'run' => function (array $o): array {
            $rate = ($o['end'] / $o['begin']) ** (1 / $o['years']) - 1;
            return ['rate' => $rate, 'total' => $o['end'] / $o['begin'] - 1, 'gain' => $o['end'] - $o['begin'], 'doubling' => $rate > 0 ? log(2) / log(1 + $rate) : null];
        },
    ],
    'rule-of-72' => [
        'name' => 'Rule of 72 Calculator', 'url' => '/investing/rule-of-72-calculator/',
        'summary' => 'years for money to double at a rate, and the rate needed to double in a number of years',
        'inputs' => ['rate' => [0.1, 100, 'annual rate %'], 'years' => [0.5, 100, 'target years to double']],
        'run' => function (array $o): array {
            $exact = log(2) / log(1 + $o['rate'] / 100);
            return ['approx' => 72 / $o['rate'], 'exact' => $exact, 'r70' => 70 / $o['rate'], 'approxRate' => 72 / $o['years'],
                'exactRate' => (2 ** (1 / $o['years']) - 1) * 100, 'error' => 72 / $o['rate'] - $exact];
        },
    ],
    'roi' => [
        'name' => 'ROI Calculator', 'url' => '/fintech/roi-calculator/',
        'summary' => 'total and annualized return on an investment',
        'inputs' => ['cost' => [0.01, 1000000000, 'amount invested $'], 'extra' => [0, 1000000000, 'extra costs $'], 'final' => [0, 1000000000, 'final value $'], 'years' => [0.1, 100, 'years held']],
        'run' => function (array $o): array {
            $total = $o['cost'] + $o['extra']; $gain = $o['final'] - $total;
            return ['total' => $total, 'gain' => $gain, 'roi' => $gain / $total, 'annual' => $o['final'] > 0 ? ($o['final'] / $total) ** (1 / $o['years']) - 1 : -1];
        },
    ],
    'investment-growth' => [
        'name' => 'Investment Growth Calculator', 'url' => '/investing/investment-growth-calculator/',
        'summary' => 'future value of a starting amount plus monthly contributions',
        'inputs' => ['start' => [0, 1e9, 'starting amount $'], 'monthly' => [0, 1e7, 'monthly contribution $', 'default' => 0], 'rate' => [-50, 50, 'annual return %'],
            'years' => [1, 100, 'years', 'integer' => true], 'increase' => [0, 50, 'yearly contribution increase %', 'default' => 0],
            'inflation' => [0, 20, 'inflation % for today\'s dollars', 'default' => 0], 'timing' => [0, 0, 'start or end of month', 'choices' => ['start', 'end'], 'default' => 'end']],
        'run' => function (array $o): array {
            $mr = $o['rate'] <= -100 ? -1 : (1 + $o['rate'] / 100) ** (1 / 12) - 1;
            $balance = $o['start']; $contribution = $o['monthly']; $added = $o['start'];
            for ($year = 1; $year <= $o['years']; $year++) {
                if ($year > 1) $contribution *= 1 + $o['increase'] / 100;
                for ($m = 0; $m < 12; $m++) {
                    if ($o['timing'] === 'start') { $balance += $contribution; $added += $contribution; }
                    $balance *= 1 + $mr;
                    if ($o['timing'] !== 'start') { $balance += $contribution; $added += $contribution; }
                }
            }
            $real = $balance / (1 + $o['inflation'] / 100) ** $o['years'];
            return ['end' => $balance, 'contributions' => $added, 'growth' => $balance - $added, 'real' => $real];
        },
    ],
    // ---- Batch 2: simple-formula calculators (2026-12-17) ----
    'sba-loan' => [
        'name' => 'SBA Loan Calculator', 'url' => '/fintech/sba-loan-calculator/', 'summary' => 'monthly payment and cost of an SBA loan with its guarantee fee',
        'inputs' => ['amount' => [1000, 100000000, 'loan amount $'], 'rate' => [0, 30, 'annual rate %'], 'years' => [1, 30, 'term in years', 'integer' => true], 'fee' => [0, 10, 'guarantee fee %'], 'other' => [0, 1000000, 'other financed costs $']],
        'run' => function (array $o) use ($pmt0): array {
            $feeAmt = $o['amount'] * $o['fee'] / 100; $principal = $o['amount'] + $feeAmt + $o['other']; $n = $o['years'] * 12;
            $pay = $pmt0($principal, $o['rate'], $n); $total = $pay * $n;
            return ['feeAmt' => $feeAmt, 'principal' => $principal, 'pay' => $pay, 'total' => $total, 'interest' => $total - $principal, 'cost' => $total - $o['amount']];
        },
    ],
    'car-refinance' => [
        'name' => 'Car Refinance Calculator', 'url' => '/money-banking/car-refinance-calculator/', 'summary' => 'old versus new car loan payment and interest after refinancing',
        'inputs' => ['balance' => [500, 10000000, 'current balance $'], 'rate' => [0, 40, 'current rate %'], 'months' => [1, 120, 'months left', 'integer' => true], 'newRate' => [0, 40, 'new rate %'], 'newMonths' => [6, 120, 'new term months', 'integer' => true], 'fees' => [0, 100000, 'refinance fees $']],
        'run' => function (array $o) use ($pmt0): array {
            $oldPay = $pmt0($o['balance'], $o['rate'], $o['months']); $principal = $o['balance'] + $o['fees'];
            $newPay = $pmt0($principal, $o['newRate'], $o['newMonths']);
            return ['oldPay' => $oldPay, 'newPay' => $newPay, 'savings' => $oldPay - $newPay, 'oldInterest' => $oldPay * $o['months'] - $o['balance'], 'newInterest' => $newPay * $o['newMonths'] - $principal, 'change' => $oldPay * $o['months'] - $newPay * $o['newMonths']];
        },
    ],
    'commercial-mortgage' => [
        'name' => 'Commercial Mortgage Calculator', 'url' => '/fintech/commercial-mortgage-calculator/', 'summary' => 'commercial property loan payment, balloon, DSCR, debt yield and cap rate',
        'inputs' => ['value' => [10000, 1000000000, 'property value $'], 'ltv' => [10, 90, 'loan-to-value %'], 'rate' => [0, 30, 'annual rate %'], 'amort' => [5, 40, 'amortization years', 'integer' => true], 'term' => [1, 40, 'loan term years', 'integer' => true], 'noi' => [0, 1000000000, 'net operating income $ per year']],
        'run' => function (array $o) use ($pmt0, $bal): array {
            $loan = $o['value'] * $o['ltv'] / 100; $n = $o['amort'] * 12; $k = min($o['term'], $o['amort']) * 12;
            $pay = $pmt0($loan, $o['rate'], $n); $annual = $pay * 12;
            $balloon = $o['term'] >= $o['amort'] ? 0.0 : max($bal($loan, $o['rate'], $n, $k), 0);
            return ['loan' => $loan, 'pay' => $pay, 'annual' => $annual, 'balloon' => $balloon, 'dscr' => $annual > 0 ? $o['noi'] / $annual : null, 'debtYield' => $loan > 0 ? $o['noi'] / $loan : 0, 'cap' => $o['noi'] / $o['value']];
        },
    ],
    'home-equity-loan' => [
        'name' => 'Home Equity Loan Calculator', 'url' => '/money-banking/home-equity-loan-calculator/', 'summary' => 'how much home equity you can borrow and the monthly payment',
        'inputs' => ['value' => [10000, 100000000, 'home value $'], 'mortgage' => [0, 100000000, 'mortgage balance $'], 'cltv' => [10, 100, 'lender max combined LTV %'], 'amount' => [100, 100000000, 'amount to borrow $'], 'rate' => [0, 30, 'annual rate %'], 'years' => [1, 30, 'term years', 'integer' => true]],
        'run' => function (array $o) use ($pmt0): array {
            $available = max($o['value'] * $o['cltv'] / 100 - $o['mortgage'], 0); $n = $o['years'] * 12; $pay = $pmt0($o['amount'], $o['rate'], $n);
            return ['available' => $available, 'newCltv' => ($o['mortgage'] + $o['amount']) / $o['value'], 'equity' => $o['value'] - $o['mortgage'], 'pay' => $pay, 'interest' => $pay * $n - $o['amount'], 'fits' => $o['amount'] <= $available + 1e-9];
        },
    ],
    'commercial-loan' => [
        'name' => 'Commercial Loan Calculator', 'url' => '/fintech/commercial-loan-calculator/', 'summary' => 'commercial loan payment, balloon and total interest',
        'inputs' => ['amount' => [1000, 1000000000, 'loan amount $'], 'rate' => [0, 30, 'annual rate %'], 'amort' => [1, 40, 'amortization years', 'integer' => true], 'term' => [1, 40, 'loan term years', 'integer' => true]],
        'run' => function (array $o) use ($pmt0, $bal): array {
            $n = $o['amort'] * 12; $k = min($o['term'], $o['amort']) * 12;
            $pay = $pmt0($o['amount'], $o['rate'], $n); $balloon = $o['term'] >= $o['amort'] ? 0.0 : max($bal($o['amount'], $o['rate'], $n, $k), 0);
            $paid = $pay * $k;
            return ['pay' => $pay, 'balloon' => $balloon, 'paid' => $paid, 'interest' => $paid + $balloon - $o['amount'], 'total' => $paid + $balloon];
        },
    ],
    'interest-only-loan' => [
        'name' => 'Interest-Only Loan Calculator', 'url' => '/money-banking/interest-only-loan-calculator/', 'summary' => 'interest-only payment, the payment after it ends, and the extra interest',
        'inputs' => ['amount' => [1000, 100000000, 'loan amount $'], 'rate' => [0, 30, 'annual rate %'], 'ioYears' => [1, 15, 'interest-only years', 'integer' => true], 'years' => [2, 40, 'total term years', 'integer' => true]],
        'rule' => fn(array $o) => $o['ioYears'] >= $o['years'] ? 'The interest-only period must be shorter than the loan term.' : null,
        'run' => function (array $o) use ($pmt0): array {
            $ioPay = $o['amount'] * $o['rate'] / 1200; $rest = ($o['years'] - $o['ioYears']) * 12;
            $amPay = $pmt0($o['amount'], $o['rate'], $rest); $full = $pmt0($o['amount'], $o['rate'], $o['years'] * 12);
            $interest = $ioPay * $o['ioYears'] * 12 + $amPay * $rest - $o['amount']; $fullInterest = $full * $o['years'] * 12 - $o['amount'];
            return ['ioPay' => $ioPay, 'amPay' => $amPay, 'jump' => $amPay - $ioPay, 'full' => $full, 'interest' => $interest, 'fullInterest' => $fullInterest, 'extra' => $interest - $fullInterest];
        },
    ],
    'fha-loan' => [
        'name' => 'FHA Loan Calculator', 'url' => '/money-banking/fha-loan-calculator/', 'summary' => 'FHA payment with upfront and annual mortgage insurance',
        'inputs' => ['price' => [10000, 100000000, 'home price $'], 'down' => [3.5, 100, 'down payment %'], 'rate' => [0, 20, 'annual rate %'], 'years' => [16, 30, 'term years', 'integer' => true], 'tax' => [0, 10, 'property tax % per year'], 'insurance' => [0, 100000, 'insurance $ per year']],
        'run' => function (array $o) use ($pmt0): array {
            $base = $o['price'] * (1 - $o['down'] / 100); $ltv = $base / $o['price']; $big = $base > 726200;
            $bps = $ltv <= 0.90 ? ($big ? 70 : 50) : ($ltv <= 0.95 ? ($big ? 70 : 50) : ($big ? 75 : 55));
            $ufmip = $base * 0.0175; $loan = $base + $ufmip; $n = $o['years'] * 12;
            $pi = $pmt0($loan, $o['rate'], $n); $mip = $base * $bps / 10000 / 12; $taxM = $o['price'] * $o['tax'] / 1200; $insM = $o['insurance'] / 12;
            return ['base' => $base, 'ltv' => $ltv, 'bps' => $bps, 'duration' => $ltv <= 0.90 ? '11 years' : 'Mortgage term', 'ufmip' => $ufmip, 'loan' => $loan, 'pi' => $pi, 'mip' => $mip, 'taxM' => $taxM, 'insM' => $insM, 'total' => $pi + $mip + $taxM + $insM];
        },
    ],
    'home-affordability' => [
        'name' => 'Home Affordability Calculator', 'url' => '/money-banking/home-affordability-calculator/', 'summary' => 'home price you can afford from income, debts and debt-to-income limits',
        'inputs' => ['income' => [1000, 100000000, 'gross income $ per year'], 'debts' => [0, 1000000, 'monthly debt payments $'], 'down' => [0, 100000000, 'down payment $'], 'rate' => [0, 20, 'annual rate %'], 'years' => [5, 40, 'term years', 'integer' => true], 'tax' => [0, 10, 'property tax % per year'], 'insurance' => [0, 100000, 'insurance $ per year'], 'front' => [10, 60, 'front-end DTI limit %'], 'back' => [10, 70, 'back-end DTI limit %']],
        'run' => function (array $o) use ($pmt0): array {
            $m = $o['income'] / 12; $n = $o['years'] * 12;
            $maxHousing = max(min($m * $o['front'] / 100, $m * $o['back'] / 100 - $o['debts']), 0);
            $i = $o['rate'] / 1200; $factor = $i == 0 ? 1 / $n : $i / (1 - (1 + $i) ** -$n);
            $price = max(($maxHousing - $o['insurance'] / 12 + $o['down'] * $factor) / ($factor + $o['tax'] / 1200), 0);
            $loan = max($price - $o['down'], 0);
            return ['maxHousing' => $maxHousing, 'price' => $price, 'loan' => $loan, 'pi' => $pmt0($loan, $o['rate'], $n), 'limit' => $m * $o['front'] / 100 <= $m * $o['back'] / 100 - $o['debts'] ? 'housing' : 'debt'];
        },
    ],
    'business-valuation' => [
        'name' => 'Business Valuation Calculator', 'url' => '/fintech/business-valuation-calculator/', 'summary' => 'business value by earnings multiple and by capitalized earnings',
        'inputs' => ['earnings' => [1, 10000000000, 'annual earnings $'], 'multiple' => [0.5, 50, 'earnings multiple'], 'ret' => [1, 50, 'required return %'], 'growth' => [-10, 20, 'long-term growth %'], 'cash' => [0, 10000000000, 'cash $'], 'debt' => [0, 10000000000, 'debt $']],
        'run' => function (array $o): array {
            $byMultiple = $o['earnings'] * $o['multiple'];
            $byCap = $o['ret'] > $o['growth'] ? $o['earnings'] * (1 + $o['growth'] / 100) / (($o['ret'] - $o['growth']) / 100) : null;
            return ['byMultiple' => $byMultiple, 'byCap' => $byCap, 'eqMultiple' => $byMultiple + $o['cash'] - $o['debt'], 'eqCap' => $byCap === null ? null : $byCap + $o['cash'] - $o['debt'], 'implied' => $byCap === null ? null : $byCap / $o['earnings']];
        },
    ],
    'reverse-mortgage' => [
        'name' => 'Reverse Mortgage Calculator', 'url' => '/money-banking/reverse-mortgage-calculator/', 'summary' => 'HECM principal limit and net proceeds after costs and payoff',
        'inputs' => ['value' => [10000, 100000000, 'home value $'], 'limit' => [10000, 100000000, 'FHA lending limit $'], 'plf' => [10, 80, 'principal limit factor %'], 'mip' => [0, 3, 'upfront MIP %'], 'costs' => [0, 1000000, 'other closing costs $'], 'mortgage' => [0, 100000000, 'existing mortgage to pay off $']],
        'run' => function (array $o): array {
            $mca = min($o['value'], $o['limit']); $principal = $mca * $o['plf'] / 100; $upfront = $mca * $o['mip'] / 100;
            return ['mca' => $mca, 'principal' => $principal, 'upfront' => $upfront, 'net' => $principal - $upfront - $o['costs'] - $o['mortgage']];
        },
    ],
    'sales-tax' => [
        'name' => 'Sales Tax Calculator', 'url' => '/payments/sales-tax-calculator/', 'summary' => 'add sales tax to a price or remove it from a tax-included total',
        'inputs' => ['amount' => [0, 1000000000, 'amount $'], 'rate' => [0, 30, 'tax rate %'], 'mode' => [0, 0, 'add tax to a pre-tax price, or remove tax from a total', 'choices' => ['add', 'remove'], 'default' => 'add']],
        'run' => function (array $o): array {
            $r = $o['rate'] / 100;
            if ($o['mode'] === 'remove') { $price = $o['amount'] / (1 + $r); return ['price' => $price, 'tax' => $o['amount'] - $price, 'total' => $o['amount']]; }
            return ['price' => $o['amount'], 'tax' => $o['amount'] * $r, 'total' => $o['amount'] * (1 + $r)];
        },
    ],
    'mortgage-recast' => [
        'name' => 'Mortgage Recast Calculator', 'url' => '/money-banking/mortgage-recast-calculator/', 'summary' => 'new payment and interest saved after a lump-sum recast',
        'inputs' => ['balance' => [1000, 100000000, 'loan balance $'], 'rate' => [0, 20, 'annual rate %'], 'remaining' => [1, 40, 'years remaining'], 'lump' => [0, 100000000, 'lump sum $'], 'fee' => [0, 100000, 'recast fee $']],
        'rule' => fn(array $o) => $o['lump'] >= $o['balance'] ? 'The lump sum must be less than the loan balance.' : null,
        'run' => function (array $o) use ($pmt0): array {
            $n = (int) round($o['remaining'] * 12); $newBalance = $o['balance'] - $o['lump'];
            $oldPay = $pmt0($o['balance'], $o['rate'], $n); $newPay = $pmt0($newBalance, $o['rate'], $n);
            $oldInterest = $oldPay * $n - $o['balance']; $newInterest = $newPay * $n - $newBalance; $savings = $oldPay - $newPay; $saved = $oldInterest - $newInterest;
            return ['n' => $n, 'newBalance' => $newBalance, 'oldPay' => $oldPay, 'newPay' => $newPay, 'savings' => $savings, 'oldInterest' => $oldInterest, 'newInterest' => $newInterest, 'saved' => $saved, 'net' => $saved - $o['fee'], 'feeMonths' => $savings > 0 && $o['fee'] > 0 ? $o['fee'] / $savings : null];
        },
    ],
    'profit-margin' => [
        'name' => 'Profit Margin Calculator', 'url' => '/fintech/profit-margin-calculator/', 'summary' => 'gross margin, markup and the price needed for a target margin',
        'inputs' => ['cost' => [0, 1000000000, 'unit cost $'], 'price' => [0.01, 1000000000, 'selling price $'], 'units' => [1, 100000000, 'units sold'], 'target' => [0, 99, 'target margin %']],
        'run' => function (array $o): array {
            $profit = $o['price'] - $o['cost'];
            return ['profit' => $profit, 'margin' => $profit / $o['price'], 'markup' => $o['cost'] > 0 ? $profit / $o['cost'] : null, 'revenue' => $o['price'] * $o['units'], 'totalCost' => $o['cost'] * $o['units'], 'totalProfit' => $profit * $o['units'], 'targetPrice' => $o['cost'] / (1 - $o['target'] / 100)];
        },
    ],
    'position-size' => [
        'name' => 'Position Size Calculator', 'url' => '/markets-stocks/position-size-calculator/', 'summary' => 'shares to buy for a set account risk and stop-loss',
        'inputs' => ['account' => [1, 1000000000, 'account size $'], 'risk' => [0.01, 100, 'risk per trade %'], 'entry' => [0.0001, 1000000, 'entry price $'], 'stop' => [0.0001, 1000000, 'stop-loss price $'], 'target' => [0, 1000000, 'profit target price $ (0 for none)', 'default' => 0]],
        'rule' => fn(array $o) => $o['stop'] == $o['entry'] ? 'The stop must differ from the entry price.' : ($o['target'] > 0 && (($o['stop'] < $o['entry'] && $o['target'] <= $o['entry']) || ($o['stop'] > $o['entry'] && $o['target'] >= $o['entry'])) ? 'The target should be on the profit side of the entry.' : null),
        'run' => function (array $o): array {
            $perShare = abs($o['entry'] - $o['stop']); $dollarRisk = $o['account'] * $o['risk'] / 100;
            $shares = $perShare > 0 ? floor($dollarRisk / $perShare) : 0.0; $value = $shares * $o['entry']; $long = $o['stop'] < $o['entry'];
            $reward = $o['target'] > 0 ? ($long ? $o['target'] - $o['entry'] : $o['entry'] - $o['target']) : null;
            return ['perShare' => $perShare, 'dollarRisk' => $dollarRisk, 'shares' => $shares, 'value' => $value, 'share' => $value / $o['account'], 'actualRisk' => $shares * $perShare, 'long' => $long, 'rr' => $reward !== null && $perShare > 0 ? $reward / $perShare : null, 'profit' => $reward !== null ? $reward * $shares : null];
        },
    ],
    'refinance' => [
        'name' => 'Mortgage Refinance Calculator', 'url' => '/money-banking/mortgage-refinance-calculator/', 'summary' => 'monthly savings, break-even and lifetime cost of refinancing a mortgage',
        'inputs' => ['balance' => [1000, 100000000, 'loan balance $'], 'rate' => [0, 20, 'current rate %'], 'remaining' => [1, 40, 'years remaining'], 'newRate' => [0, 20, 'new rate %'], 'term' => [1, 40, 'new term years'], 'costs' => [0, 1000000, 'closing costs $'], 'roll' => [0, 0, 'true to add closing costs to the loan', 'choices' => [true, false], 'default' => false]],
        'run' => function (array $o): array {
            $pmtY = fn($b, $rate, $years) => ($i = $rate / 1200) == 0 ? $b / ($years * 12) : $b * $i / (1 - (1 + $i) ** -($years * 12));
            $oldPay = $pmtY($o['balance'], $o['rate'], $o['remaining']); $principal = $o['balance'] + ($o['roll'] ? $o['costs'] : 0);
            $newPay = $pmtY($principal, $o['newRate'], $o['term']); $savings = $oldPay - $newPay; $upfront = $o['roll'] ? 0.0 : $o['costs'];
            $oldTotal = $oldPay * $o['remaining'] * 12; $newTotal = $newPay * $o['term'] * 12 + $upfront;
            return ['oldPay' => $oldPay, 'newPay' => $newPay, 'savings' => $savings, 'upfront' => $upfront, 'breakEven' => $savings > 0 && $upfront > 0 ? $upfront / $savings : ($savings > 0 ? 0 : null), 'oldInterest' => $oldTotal - $o['balance'], 'newInterest' => $newPay * $o['term'] * 12 - $principal, 'lifetime' => $oldTotal - $newTotal];
        },
    ],
    'crypto-profit' => [
        'name' => 'Crypto Profit Calculator', 'url' => '/crypto/crypto-profit-calculator/', 'summary' => 'profit or loss on a crypto trade after buy and sell fees',
        'inputs' => ['invest' => [0.01, 1000000000, 'amount invested $'], 'buy' => [0.00000001, 100000000, 'buy price $'], 'sell' => [0, 100000000, 'sell price $'], 'buyFee' => [0, 10, 'buy fee %'], 'sellFee' => [0, 10, 'sell fee %']],
        'run' => function (array $o): array {
            $buyFee = $o['invest'] * $o['buyFee'] / 100; $coins = ($o['invest'] - $buyFee) / $o['buy'];
            $gross = $coins * $o['sell']; $sellFee = $gross * $o['sellFee'] / 100; $proceeds = $gross - $sellFee; $gain = $proceeds - $o['invest'];
            return ['coins' => $coins, 'buyFee' => $buyFee, 'sellFee' => $sellFee, 'fees' => $buyFee + $sellFee, 'proceeds' => $proceeds, 'gain' => $gain, 'roi' => $gain / $o['invest'], 'breakEven' => $o['invest'] / ($coins * (1 - $o['sellFee'] / 100)), 'change' => $o['sell'] / $o['buy'] - 1];
        },
    ],
    'personal-loan' => [
        'name' => 'Personal Loan Calculator', 'url' => '/money-banking/personal-loan-calculator/', 'summary' => 'personal loan payment, origination fee and true APR',
        'inputs' => ['amount' => [100, 10000000, 'loan amount $'], 'rate' => [0, 40, 'annual rate %'], 'years' => [0.5, 10, 'term years'], 'fee' => [0, 15, 'origination fee %']],
        'run' => function (array $o) use ($pmt): array {
            $pv = fn($pay, $rate, $n) => ($i = $rate / 1200) == 0 ? $pay * $n : $pay * (1 - (1 + $i) ** -$n) / $i;
            $n = (int) round($o['years'] * 12); $pay = $pmt($o['amount'], $o['rate'], $n);
            $feeAmt = $o['amount'] * $o['fee'] / 100; $cash = $o['amount'] - $feeAmt; $total = $pay * $n;
            if ($cash >= $pay * $n) $apr = 0.0;
            else { $lo = 0.0; $hi = 200.0; for ($k = 0; $k < 200; $k++) { $mid = ($lo + $hi) / 2; if ($pv($pay, $mid, $n) > $cash) $lo = $mid; else $hi = $mid; } $apr = ($lo + $hi) / 2; }
            return ['n' => $n, 'pay' => $pay, 'feeAmt' => $feeAmt, 'cash' => $cash, 'total' => $total, 'interest' => $total - $o['amount'], 'cost' => $total - $cash, 'apr' => $apr, 'needed' => $o['fee'] < 100 ? $o['amount'] / (1 - $o['fee'] / 100) : null];
        },
    ],
    'dividend-yield' => [
        'name' => 'Dividend Yield Calculator', 'url' => '/investing/dividend-yield-calculator/', 'summary' => 'dividend yield and income from an investment',
        'inputs' => ['price' => [0.01, 1000000, 'share price $'], 'dividend' => [0, 100000, 'dividend per payment $'], 'frequency' => [1, 12, 'payments per year'], 'invest' => [0, 1000000000, 'amount invested $']],
        'run' => function (array $o): array {
            $annual = $o['dividend'] * $o['frequency']; $shares = $o['invest'] / $o['price'];
            return ['annual' => $annual, 'yield' => $annual / $o['price'], 'shares' => $shares, 'income' => $shares * $annual, 'perPayment' => $shares * $o['dividend']];
        },
    ],
    'salary-hourly' => [
        'name' => 'Salary to Hourly Calculator', 'url' => '/money-banking/salary-to-hourly-calculator/', 'summary' => 'hourly, daily, weekly and monthly pay from an annual salary',
        'inputs' => ['salary' => [1, 100000000, 'annual salary $'], 'hours' => [1, 100, 'hours per week'], 'days' => [1, 7, 'days per week'], 'weeks' => [1, 52, 'paid weeks per year'], 'pto' => [0, 260, 'paid days off per year', 'default' => 0]],
        'rule' => fn(array $o) => $o['pto'] > $o['days'] * $o['weeks'] ? 'Paid days off cannot be more than the paid workdays in a year.' : null,
        'run' => function (array $o): array {
            $paidHours = $o['hours'] * $o['weeks']; $hourly = $o['salary'] / $paidHours; $dayHours = $o['hours'] / $o['days'];
            $workedHours = max($paidHours - $o['pto'] * $dayHours, 0);
            return ['hourly' => $hourly, 'daily' => $hourly * $dayHours, 'weekly' => $o['salary'] / $o['weeks'], 'biweekly' => $o['salary'] / $o['weeks'] * 2, 'monthly' => $o['salary'] / 12, 'paidHours' => $paidHours, 'workedHours' => $workedHours, 'effective' => $workedHours > 0 ? $o['salary'] / $workedHours : null];
        },
    ],
    'rental-property' => [
        'name' => 'Rental Property Calculator', 'url' => '/investing/rental-property-calculator/', 'summary' => 'rental cash flow, NOI, cap rate, cash-on-cash return and DSCR',
        'inputs' => ['price' => [1000, 100000000, 'purchase price $'], 'down' => [0, 100, 'down payment %'], 'rate' => [0, 20, 'annual rate %'], 'term' => [1, 40, 'loan term years'], 'closing' => [0, 10000000, 'closing costs $', 'default' => 0], 'rent' => [0, 1000000, 'monthly rent $'], 'vacancy' => [0, 100, 'vacancy %', 'default' => 0], 'taxes' => [0, 10000000, 'property tax $ per year', 'default' => 0], 'insurance' => [0, 1000000, 'insurance $ per year', 'default' => 0], 'hoa' => [0, 100000, 'HOA $ per month', 'default' => 0], 'maintenance' => [0, 50, 'maintenance % of gross rent', 'default' => 0], 'management' => [0, 50, 'management % of collected rent', 'default' => 0]],
        'run' => function (array $o): array {
            $loan = $o['price'] * (1 - $o['down'] / 100); $i = $o['rate'] / 1200; $n = $o['term'] * 12;
            $payment = $loan == 0 ? 0.0 : ($i == 0 ? $loan / $n : $loan * $i / (1 - (1 + $i) ** -$n));
            $gross = $o['rent'] * 12; $effective = $gross * (1 - $o['vacancy'] / 100);
            $expenses = $o['taxes'] + $o['insurance'] + $o['hoa'] * 12 + $gross * $o['maintenance'] / 100 + $effective * $o['management'] / 100;
            $noi = $effective - $expenses; $debt = $payment * 12; $cashFlow = $noi - $debt; $invested = $o['price'] * $o['down'] / 100 + $o['closing'];
            return ['loan' => $loan, 'payment' => $payment, 'gross' => $gross, 'effective' => $effective, 'expenses' => $expenses, 'noi' => $noi, 'debt' => $debt, 'cashFlow' => $cashFlow, 'monthly' => $cashFlow / 12, 'cap' => $noi / $o['price'], 'coc' => $invested > 0 ? $cashFlow / $invested : null, 'invested' => $invested, 'dscr' => $debt > 0 ? $noi / $debt : null];
        },
    ],
    'options-profit' => [
        'name' => 'Options Profit Calculator', 'url' => '/markets-stocks/options-profit-calculator/', 'summary' => 'profit, break-even and max loss on a bought call or put at expiration',
        'inputs' => ['kind' => [0, 0, 'call or put', 'choices' => ['call', 'put'], 'default' => 'call'], 'strike' => [0.01, 1000000, 'strike price $'], 'premium' => [0, 1000000, 'premium per share $'], 'contracts' => [1, 100000, 'contracts'], 'price' => [0, 1000000, 'stock price at expiration $'], 'fees' => [0, 100000, 'total fees $', 'default' => 0]],
        'run' => function (array $o): array {
            $shares = $o['contracts'] * 100; $cost = $o['premium'] * $shares + $o['fees'];
            $intrinsic = $o['kind'] === 'put' ? max($o['strike'] - $o['price'], 0) : max($o['price'] - $o['strike'], 0);
            $payoff = $intrinsic * $shares; $profit = $payoff - $cost;
            return ['shares' => $shares, 'cost' => $cost, 'payoff' => $payoff, 'profit' => $profit, 'roi' => $cost > 0 ? $profit / $cost : null,
                'breakeven' => $o['kind'] === 'put' ? $o['strike'] - $o['premium'] - $o['fees'] / $shares : $o['strike'] + $o['premium'] + $o['fees'] / $shares,
                'maxLoss' => $cost, 'maxGain' => $o['kind'] === 'put' ? max($o['strike'] * $shares - $cost, 0) : null];
        },
    ],
    'auto-loan' => $vehicle('Auto Loan Calculator', '/money-banking/auto-loan-calculator/', 'monthly payment and total cost of a car loan with tax and fees', 10, true),
    'boat-loan' => $vehicle('Boat Loan Calculator', '/money-banking/boat-loan-calculator/', 'monthly payment and total cost of a boat loan with tax and fees', 20, true),
    'land-loan' => $vehicle('Land Loan Calculator', '/money-banking/land-loan-calculator/', 'monthly payment and total cost of a land loan with tax and fees', 30, false),
    'mobile-home-loan' => $vehicle('Mobile Home Loan Calculator', '/money-banking/mobile-home-loan-calculator/', 'monthly payment and total cost of a mobile home loan with tax and fees', 30, false),
    'motorcycle-loan' => $vehicle('Motorcycle Loan Calculator', '/money-banking/motorcycle-loan-calculator/', 'monthly payment and total cost of a motorcycle loan with tax and fees', 10, true),
    // ---- Batch 3: multi-step calculators (2026-12-17) ----
    '401k' => [
        'name' => '401k Calculator', 'url' => '/investing/401k-calculator/', 'summary' => '401(k) balance at retirement from contributions, employer match, raises and returns',
        'inputs' => ['age' => [16, 80, 'current age', 'integer' => true], 'retire' => [30, 85, 'retirement age', 'integer' => true], 'salary' => [1000, 10000000, 'annual salary $'], 'balance' => [0, 100000000, 'current balance $'], 'contrib' => [0, 100, 'your contribution % of salary'], 'match' => [0, 200, 'employer match % of your contribution'], 'matchLimit' => [0, 100, 'match applies up to % of salary'], 'raise' => [0, 20, 'yearly raise %'], 'ret' => [0, 20, 'annual return %']],
        'rule' => fn(array $o) => $o['retire'] <= $o['age'] ? 'Retirement age must be above your current age.' : null,
        'run' => function (array $o): array {
            $years = $o['retire'] - $o['age']; $b = $o['balance']; $s = $o['salary']; $mine = 0.0; $theirs = 0.0;
            $i = (1 + $o['ret'] / 100) ** (1 / 12) - 1;
            for ($y = 1; $y <= $years; $y++) {
                $c = $s * $o['contrib'] / 100; $e = $s * min($o['contrib'], $o['matchLimit']) / 100 * $o['match'] / 100;
                for ($m = 0; $m < 12; $m++) $b = $b * (1 + $i) + ($c + $e) / 12;
                $mine += $c; $theirs += $e; $s *= 1 + $o['raise'] / 100;
            }
            return ['years' => $years, 'end' => $b, 'mine' => $mine, 'theirs' => $theirs, 'growth' => $b - $o['balance'] - $mine - $theirs];
        },
    ],
    '401k-loan' => [
        'name' => '401(k) Loan Calculator', 'url' => '/investing/401k-loan-calculator/', 'summary' => '401(k) loan payment, interest and the market growth given up',
        'inputs' => ['vested' => [0, 100000000, 'vested balance $'], 'amount' => [0, 50000, 'loan amount $'], 'rate' => [0, 20, 'loan rate %'], 'years' => [1, 30, 'repayment years', 'integer' => true], 'market' => [-10, 20, 'expected market return %'], 'freq' => [0, 0, 'payments per year', 'choices' => [12, 26, 52, 4], 'default' => 26], 'home' => [0, 0, 'true if the loan is for a home purchase', 'choices' => [true, false], 'default' => false]],
        'rule' => function (array $o) { $max = min(50000, max(min(10000, $o['vested']), $o['vested'] * 0.5));
            if ($o['amount'] > $max) return 'The IRS maximum for this vested balance is $' . number_format($max, 2) . '.';
            return $o['years'] > 5 && !$o['home'] ? 'General-purpose 401(k) loans must be repaid within 5 years. Set home to true for a longer term.' : null; },
        'run' => function (array $o): array {
            $n = $o['years'] * $o['freq']; $i = $o['rate'] / 100 / $o['freq'];
            $payment = $i == 0 ? $o['amount'] / $n : $o['amount'] * $i / (1 - (1 + $i) ** -$n);
            $max = min(50000, max(min(10000, $o['vested']), $o['vested'] * 0.5));
            $g = (1 + $o['market'] / 100) ** (1 / $o['freq']) - 1; $without = $o['amount']; $with = 0.0;
            for ($k = 0; $k < $n; $k++) { $without *= 1 + $g; $with = $with * (1 + $g) + $payment; }
            return ['payment' => $payment, 'totalPaid' => $payment * $n, 'interest' => $payment * $n - $o['amount'], 'n' => $n, 'max' => $max, 'over' => $o['amount'] > $max, 'opportunity' => $without - $with];
        },
    ],
    'debt-consolidation' => [
        'name' => 'Debt Consolidation Calculator', 'url' => '/money-banking/debt-consolidation-calculator/', 'summary' => 'interest on up to three debts versus one consolidation loan',
        'inputs' => ['b1' => [0, 10000000, 'debt 1 balance $'], 'r1' => [0, 40, 'debt 1 rate %'], 'p1' => [0, 1000000, 'debt 1 monthly payment $'], 'b2' => [0, 10000000, 'debt 2 balance $', 'default' => 0], 'r2' => [0, 40, 'debt 2 rate %', 'default' => 0], 'p2' => [0, 1000000, 'debt 2 payment $', 'default' => 0], 'b3' => [0, 10000000, 'debt 3 balance $', 'default' => 0], 'r3' => [0, 40, 'debt 3 rate %', 'default' => 0], 'p3' => [0, 1000000, 'debt 3 payment $', 'default' => 0], 'rate' => [0, 40, 'new loan rate %'], 'years' => [1, 10, 'new loan years', 'integer' => true], 'fee' => [0, 15, 'origination fee %']],
        'rule' => fn(array $o) => $o['b1'] + $o['b2'] + $o['b3'] <= 0 ? 'Enter at least one debt balance.' : null,
        'run' => function (array $o) use ($pmt0): array {
            $payoff = function ($b, $r, $p) { if ($b <= 0) return [0, 0.0, true]; $i = $r / 1200; if ($p <= $b * $i) return [null, null, false];
                $bl = $b; $int = 0.0; $m = 0; while ($bl > 0.005 && $m < 1200) { $x = $bl * $i; $int += $x; $bl = $bl + $x - $p; $m++; } return [$m, $int, true]; };
            $d = [$payoff($o['b1'], $o['r1'], $o['p1']), $payoff($o['b2'], $o['r2'], $o['p2']), $payoff($o['b3'], $o['r3'], $o['p3'])];
            $ok = $d[0][2] && $d[1][2] && $d[2][2]; $balance = $o['b1'] + $o['b2'] + $o['b3'];
            $oldPay = $o['p1'] * ($o['b1'] > 0) + $o['p2'] * ($o['b2'] > 0) + $o['p3'] * ($o['b3'] > 0);
            $oldInterest = $ok ? $d[0][1] + $d[1][1] + $d[2][1] : null; $oldMonths = $ok ? max($d[0][0], $d[1][0], $d[2][0]) : null;
            $loan = $balance / (1 - $o['fee'] / 100); $n = $o['years'] * 12; $newPay = $pmt0($loan, $o['rate'], $n); $newCost = $newPay * $n - $balance;
            return ['balance' => $balance, 'oldPay' => $oldPay, 'ok' => $ok, 'oldInterest' => $oldInterest, 'oldMonths' => $oldMonths, 'loan' => $loan, 'newPay' => $newPay, 'newCost' => $newCost, 'saved' => $ok ? $oldInterest - $newCost : null];
        },
    ],
    'pension' => [
        'name' => 'Pension Calculator', 'url' => '/investing/pension-calculator/', 'summary' => 'value of a monthly pension versus a lump sum, and the break-even return',
        'inputs' => ['monthly' => [1, 1000000, 'monthly pension $'], 'lump' => [1, 100000000, 'lump sum offer $'], 'years' => [1, 50, 'years of payments', 'integer' => true], 'ret' => [0, 20, 'return on the lump sum %'], 'cola' => [0, 10, 'yearly cost-of-living increase %', 'default' => 0]],
        'run' => function (array $o): array {
            $pvAt = function ($rate) use ($o) { $i = (1 + $rate / 100) ** (1 / 12) - 1; $pv = 0.0; $p = $o['monthly'];
                for ($m = 1; $m <= $o['years'] * 12; $m++) { $pv += $p / (1 + $i) ** $m; if ($m % 12 === 0) $p *= 1 + $o['cola'] / 100; } return $pv; };
            $pv = $pvAt($o['ret']); $total = $pvAt(0);
            if ($pvAt(100) > $o['lump']) return ['pv' => $pv, 'total' => $total, 'breakeven' => null];
            $lo = -50.0; $hi = 100.0; for ($k = 0; $k < 200; $k++) { $mid = ($lo + $hi) / 2; if ($pvAt($mid) > $o['lump']) $lo = $mid; else $hi = $mid; }
            return ['pv' => $pv, 'total' => $total, 'breakeven' => ($lo + $hi) / 2];
        },
    ],
    'rent-vs-buy' => [
        'name' => 'Rent vs Buy Calculator', 'url' => '/money-banking/rent-vs-buy-calculator/', 'summary' => 'net cost of renting versus buying a home over a number of years',
        'inputs' => ['rent' => [0, 1000000, 'monthly rent $'], 'rentGrowth' => [0, 20, 'yearly rent increase %'], 'price' => [10000, 100000000, 'home price $'], 'down' => [0, 100, 'down payment %'], 'rate' => [0, 20, '30-year mortgage rate %'], 'years' => [1, 30, 'years you stay', 'integer' => true], 'tax' => [0, 10, 'property tax % per year'], 'upkeep' => [0, 10, 'maintenance and insurance % per year'], 'growth' => [-10, 20, 'home price growth % per year'], 'invest' => [0, 20, 'return on invested down payment %'], 'sell' => [0, 15, 'selling costs %']],
        'run' => function (array $o) use ($pmt0, $bal): array {
            $loan = $o['price'] * (1 - $o['down'] / 100); $pay = $pmt0($loan, $o['rate'], 360); $months = $o['years'] * 12;
            $rentPaid = 0.0; $rentM = $o['rent']; $ownCost = 0.0; $value = $o['price'];
            for ($m = 1; $m <= $months; $m++) { $rentPaid += $rentM; if ($m % 12 === 0) $rentM *= 1 + $o['rentGrowth'] / 100;
                $ownCost += $pay + $value * ($o['tax'] + $o['upkeep']) / 1200; $value *= (1 + $o['growth'] / 100) ** (1 / 12); }
            $left = max($bal($loan, $o['rate'], 360, min($months, 360)), 0); $downAmt = $o['price'] - $loan;
            $equity = $value * (1 - $o['sell'] / 100) - $left; $buyNet = $downAmt + $ownCost - $equity;
            $opp = $downAmt * ((1 + $o['invest'] / 100) ** $o['years'] - 1); $rentNet = $rentPaid - $opp;
            return ['pay' => $pay, 'rentPaid' => $rentPaid, 'ownCost' => $ownCost, 'value' => $value, 'equity' => $equity, 'buyNet' => $buyNet, 'rentNet' => $rentNet, 'opp' => $opp, 'diff' => $rentNet - $buyNet];
        },
    ],
    'fers-retirement' => [
        'name' => 'Federal Employee Retirement Calculator', 'url' => '/investing/federal-employee-retirement-calculator/', 'summary' => 'FERS basic annuity from high-3 salary, years of service and retirement age',
        'inputs' => ['high3' => [1000, 10000000, 'high-3 average salary $'], 'years' => [1, 50, 'years of creditable service'], 'age' => [50, 80, 'age at retirement', 'integer' => true]],
        'run' => function (array $o): array { $rate = $o['age'] >= 62 && $o['years'] >= 20 ? 0.011 : 0.01; $annual = $o['high3'] * $rate * $o['years'];
            return ['rate' => $rate, 'annual' => $annual, 'monthly' => $annual / 12, 'pct' => $rate * $o['years']]; },
    ],
    'military-retirement' => [
        'name' => 'Military Retirement Calculator', 'url' => '/investing/military-retirement-calculator/', 'summary' => 'military retired pay under High-3 or the Blended Retirement System',
        'inputs' => ['high36' => [100, 100000, 'average of highest 36 months of basic pay $'], 'years' => [20, 40, 'years of service'], 'plan' => [0, 0, 'high3 or brs', 'choices' => ['high3', 'brs'], 'default' => 'high3']],
        'run' => function (array $o): array { $per = $o['plan'] === 'brs' ? 0.02 : 0.025; $mult = $per * $o['years']; $monthly = $o['high36'] * $mult;
            return ['per' => $per, 'mult' => $mult, 'monthly' => $monthly, 'annual' => $monthly * 12]; },
    ],
    'coast-fire' => [
        'name' => 'Coast FIRE Calculator', 'url' => '/investing/coast-fire-calculator/', 'summary' => 'amount needed today to coast to a retirement target without new savings',
        'inputs' => ['age' => [16, 80, 'current age', 'integer' => true], 'retire' => [30, 85, 'retirement age', 'integer' => true], 'spending' => [1000, 10000000, 'yearly spending in retirement $'], 'withdraw' => [1, 10, 'withdrawal rate %'], 'ret' => [-5, 15, 'annual return %'], 'inflation' => [0, 10, 'inflation %'], 'invested' => [0, 1000000000, 'invested today $']],
        'rule' => fn(array $o) => $o['retire'] <= $o['age'] ? 'Enter a retirement age above your current age.' : null,
        'run' => function (array $o): array {
            $years = $o['retire'] - $o['age']; $r = (1 + $o['ret'] / 100) / (1 + $o['inflation'] / 100) - 1; $fire = $o['spending'] / ($o['withdraw'] / 100);
            $target = $fire / (1 + $r) ** $years; $projected = $o['invested'] * (1 + $r) ** $years;
            return ['years' => $years, 'real' => $r, 'fire' => $fire, 'target' => $target, 'projected' => $projected, 'gap' => $projected - $fire, 'reached' => $o['invested'] >= $target];
        },
    ],
    'ss-breakeven' => [
        'name' => 'Social Security Break-Even Calculator', 'url' => '/investing/social-security-break-even-calculator/', 'summary' => 'age when claiming Social Security later catches up with claiming earlier',
        'inputs' => ['early' => [62, 70, 'earlier claiming age', 'integer' => true], 'late' => [62, 70, 'later claiming age', 'integer' => true], 'earlyBenefit' => [1, 100000, 'monthly benefit at the earlier age $'], 'lateBenefit' => [1, 100000, 'monthly benefit at the later age $'], 'cola' => [0, 10, 'yearly cost-of-living increase %'], 'horizon' => [70, 100, 'age to compare up to', 'integer' => true]],
        'rule' => fn(array $o) => $o['late'] <= $o['early'] ? 'Enter a later claiming age than the first one.' : ($o['horizon'] <= $o['late'] ? 'Enter an age after the later claiming age.' : null),
        'run' => function (array $o): array {
            $a = 0.0; $b = 0.0; $cross = null; $g = $o['cola'] / 100;
            for ($m = $o['early'] * 12; $m < $o['horizon'] * 12; $m++) { $yrs = floor(($m - $o['early'] * 12) / 12);
                $a += $o['earlyBenefit'] * (1 + $g) ** $yrs; if ($m >= $o['late'] * 12) $b += $o['lateBenefit'] * (1 + $g) ** $yrs;
                if ($cross === null && $m >= $o['late'] * 12 && $b >= $a) $cross = ($m + 1) / 12; }
            return ['crossAge' => $cross, 'early' => $a, 'late' => $b, 'increase' => $o['lateBenefit'] / $o['earlyBenefit'] - 1];
        },
    ],
    'cd-interest' => [
        'name' => 'CD Interest Calculator', 'url' => '/money-banking/cd-interest-calculator/', 'summary' => 'CD interest at maturity and the result of an early withdrawal penalty',
        'inputs' => ['deposit' => [1, 100000000, 'deposit $'], 'apy' => [0, 20, 'APY %'], 'term' => [1, 120, 'term in months', 'integer' => true], 'penalty' => [0, 60, 'early withdrawal penalty in months of interest', 'integer' => true, 'default' => 0], 'early' => [0, 120, 'month of early withdrawal (0 for none)', 'integer' => true, 'default' => 0]],
        'rule' => fn(array $o) => $o['early'] >= $o['term'] && $o['early'] > 0 ? 'Enter a month before the end of the term, or 0.' : null,
        'run' => function (array $o): array {
            $grown = fn($p, $apy, $months) => $p * (1 + $apy / 100) ** ($months / 12);
            $maturity = $grown($o['deposit'], $o['apy'], $o['term']); $early = $o['early'] > 0 && $o['early'] < $o['term'];
            $earned = $early ? $grown($o['deposit'], $o['apy'], $o['early']) - $o['deposit'] : 0.0; $pen = $early ? $grown($o['deposit'], $o['apy'], $o['penalty']) - $o['deposit'] : 0.0;
            return ['maturity' => $maturity, 'interest' => $maturity - $o['deposit'], 'early' => $early, 'earnedEarly' => $earned, 'penaltyCost' => $pen, 'earlyNet' => $earned - $pen, 'earlyBalance' => $o['deposit'] + $earned - $pen];
        },
    ],
    'expense-ratio' => [
        'name' => 'Expense Ratio Calculator', 'url' => '/investing/expense-ratio-calculator/', 'summary' => 'how two expense ratios change an investment balance and the fees paid',
        'inputs' => ['start' => [0, 1000000000, 'starting amount $'], 'monthly' => [0, 10000000, 'monthly contribution $'], 'years' => [1, 60, 'years', 'integer' => true], 'rate' => [-20, 30, 'annual return before fees %'], 'feeA' => [0, 5, 'fund A expense ratio %'], 'feeB' => [0, 5, 'fund B expense ratio %']],
        'run' => function (array $o): array {
            $grow = function ($fee) use ($o) { $g = (1 + $o['rate'] / 100) ** (1 / 12) - 1; $f = $fee / 100 / 12; $bal = $o['start']; $fees = 0.0;
                for ($y = 1; $y <= $o['years']; $y++) for ($m = 0; $m < 12; $m++) { $bal *= 1 + $g; $x = $bal * $f; $bal -= $x; $fees += $x; $bal += $o['monthly']; } return [$bal, $fees]; };
            [$aB, $aF] = $grow($o['feeA']); [$bB, $bF] = $grow($o['feeB']);
            return ['aBalance' => $aB, 'aFees' => $aF, 'bBalance' => $bB, 'bFees' => $bF, 'contributions' => $o['start'] + $o['monthly'] * 12 * $o['years'], 'gap' => $aB - $bB, 'feeGap' => $bF - $aF];
        },
    ],
    'dca' => [
        'name' => 'Dollar-Cost Averaging Calculator', 'url' => '/investing/dollar-cost-averaging-calculator/', 'summary' => 'dollar-cost averaging versus a lump sum along an illustrative price path that dips then recovers',
        'inputs' => ['amount' => [1, 10000000, 'amount per purchase $'], 'periods' => [2, 120, 'number of purchases', 'integer' => true], 'start' => [0.01, 1000000, 'starting price $'], 'dip' => [0, 95, 'dip at the midpoint %'], 'end' => [0.01, 1000000, 'ending price $']],
        'run' => function (array $o): array {
            $low = $o['start'] * (1 - $o['dip'] / 100); $mid = (int) floor(($o['periods'] - 1) / 2); $prices = [];
            for ($i = 0; $i < $o['periods']; $i++) $prices[] = $i <= $mid ? ($mid === 0 ? $o['start'] : $o['start'] + ($low - $o['start']) * ($i / $mid)) : $low + ($o['end'] - $low) * (($i - $mid) / ($o['periods'] - 1 - $mid));
            $shares = 0.0; foreach ($prices as $p) $shares += $o['amount'] / $p;
            $invested = $o['amount'] * $o['periods']; $value = $shares * $o['end']; $lumpShares = $invested / $o['start']; $lumpValue = $lumpShares * $o['end'];
            return ['invested' => $invested, 'shares' => $shares, 'value' => $value, 'gain' => $value - $invested, 'avgCost' => $shares > 0 ? $invested / $shares : 0, 'avgPrice' => array_sum($prices) / count($prices), 'lumpShares' => $lumpShares, 'lumpValue' => $lumpValue, 'diff' => $value - $lumpValue, 'low' => min($prices)];
        },
    ],
    'treasury-bill' => [
        'name' => 'Treasury Bill Calculator', 'url' => '/investing/treasury-bill-calculator/', 'summary' => 'T-bill price, discount rate and investment (bond-equivalent) yield',
        'inputs' => ['face' => [100, 100000000, 'face value $ (multiples of $100)'], 'mode' => [0, 0, 'enter a discount rate or a price', 'choices' => ['rate', 'price'], 'default' => 'rate'], 'rate' => [0, 25, 'discount rate % (when mode is rate)', 'default' => 0], 'price' => [50, 100, 'price per $100 (when mode is price)', 'default' => 100], 'days' => [1, 366, 'days to maturity', 'integer' => true], 'year' => [0, 0, 'days in the year', 'choices' => [365, 366], 'default' => 365]],
        'rule' => fn(array $o) => fmod($o['face'], 100) != 0 ? 'Treasury bills are sold in $100 increments.' : null,
        'run' => function (array $o): array {
            $price = $o['mode'] === 'price' ? $o['price'] : 100 * (1 - ($o['rate'] / 100) * $o['days'] / 360);
            $discount = $o['mode'] === 'price' ? ((100 - $o['price']) / 100) * (360 / $o['days']) * 100 : $o['rate'];
            $r = $o['days']; $y = $o['year'];
            if ($r <= $y / 2) $inv = ((100 - $price) / $price) * ($y / $r) * 100;
            else { $a = $r / (2 * $y) - 0.25; $b = $r / $y; $c = ($price - 100) / $price; $inv = ((-$b + sqrt($b * $b - 4 * $a * $c)) / (2 * $a)) * 100; }
            $cost = $o['face'] * $price / 100;
            return ['price' => $price, 'discount' => $discount, 'cost' => $cost, 'interest' => $o['face'] - $cost, 'investment' => $inv, 'proceeds' => $o['face'], 'weeks' => $o['days'] / 7];
        },
    ],
    'balance-transfer' => [
        'name' => 'Balance Transfer Calculator', 'url' => '/money-banking/balance-transfer-calculator/', 'summary' => 'interest saved by moving a card balance to a promotional rate, after the transfer fee',
        'inputs' => ['balance' => [1, 10000000, 'card balance $'], 'apr' => [0, 60, 'current APR %'], 'payment' => [1, 1000000, 'monthly payment $'], 'fee' => [0, 10, 'transfer fee %'], 'promo' => [0, 30, 'promotional APR %'], 'months' => [0, 60, 'promotional months', 'integer' => true], 'goto' => [0, 60, 'APR after the promotion %']],
        'run' => function (array $o): array {
            $sim = function ($start, $pay, $rateFor, $promoMonths) { $bal = $start; $m = 0; $int = 0.0; $at = null;
                while ($bal > 0.005 && $m < 600) { $i = $bal * $rateFor($m) / 1200; if ($pay <= $i + 1e-9) return [$m, $int, false, true, $at];
                    $bal = $bal + $i - min($pay, $bal + $i); $int += $i; $m++; if ($promoMonths !== null && $m === $promoMonths) $at = max(0, $bal); }
                return [$m, $int, $bal <= 0.005, false, $at === null ? 0 : $at]; };
            $stay = $sim($o['balance'], $o['payment'], fn($m) => $o['apr'], null); $fee = $o['balance'] * $o['fee'] / 100; $months = (int) $o['months'];
            $move = $sim($o['balance'] + $fee, $o['payment'], fn($m) => $m < $months ? $o['promo'] : $o['goto'], $months);
            $clear = $months > 0 ? ($o['promo'] == 0 ? ($o['balance'] + $fee) / $months : ($o['balance'] + $fee) * ($o['promo'] / 1200) / (1 - (1 + $o['promo'] / 1200) ** -$months)) : null;
            return ['stayMonths' => $stay[0], 'stayInterest' => $stay[1], 'stayDone' => $stay[2], 'stayNever' => $stay[3], 'moveMonths' => $move[0], 'moveInterest' => $move[1], 'moveDone' => $move[2], 'moveNever' => $move[3], 'moveAtPromoEnd' => $move[4], 'fee' => $fee, 'stayCost' => $stay[1], 'moveCost' => $move[1] + $fee, 'savings' => $stay[1] - ($move[1] + $fee), 'clearInPromo' => $clear];
        },
    ],
    'student-loan' => [
        'name' => 'Student Loan Payoff Calculator', 'url' => '/money-banking/student-loan-payoff-calculator/', 'summary' => 'student loan payoff time and interest saved with extra monthly payments',
        'inputs' => ['balance' => [1, 10000000, 'loan balance $'], 'rate' => [0, 30, 'interest rate %'], 'term' => [1, 30, 'repayment term years', 'integer' => true], 'extra' => [0, 100000, 'extra monthly payment $', 'default' => 0]],
        'run' => function (array $o): array {
            $i0 = $o['rate'] / 1200; $n = $o['term'] * 12; $payment = $i0 == 0 ? $o['balance'] / $n : $o['balance'] * $i0 / (1 - (1 + $i0) ** -$n);
            $payoff = function ($pay) use ($o) { $bal = $o['balance']; $months = 0; $int = 0.0; while ($bal > 0.005 && $months < 600) { $i = $bal * $o['rate'] / 1200; $p = min($bal + $i, $pay); $bal = $bal + $i - $p; $months++; $int += $i; } return [$months, $int]; };
            $base = $payoff($payment); $fast = $payoff($payment + $o['extra']);
            return ['payment' => $payment, 'baseMonths' => $base[0], 'baseInterest' => $base[1], 'fastMonths' => $fast[0], 'fastInterest' => $fast[1], 'saved' => $base[1] - $fast[1], 'sooner' => $base[0] - $fast[0]];
        },
    ],
    'emergency-fund' => [
        'name' => 'Emergency Fund Calculator', 'url' => '/money-banking/emergency-fund-calculator/', 'summary' => 'emergency fund target and how long monthly deposits take to reach it',
        'inputs' => ['expenses' => [1, 1000000, 'monthly essential expenses $'], 'months' => [1, 24, 'months of expenses to cover', 'integer' => true], 'saved' => [0, 100000000, 'already saved $', 'default' => 0], 'deposit' => [0, 1000000, 'monthly deposit $', 'default' => 0], 'apy' => [0, 20, 'savings APY %', 'default' => 0]],
        'run' => function (array $o): array {
            $target = $o['expenses'] * $o['months']; $rate = (1 + $o['apy'] / 100) ** (1 / 12) - 1; $bal = $o['saved']; $month = 0; $dep = 0.0;
            while ($bal < $target && $month < 600 && ($o['deposit'] > 0 || ($rate > 0 && $bal > 0))) { $month++; $bal = $bal * (1 + $rate) + $o['deposit']; $dep += $o['deposit']; }
            $reached = $bal >= $target; $already = $o['saved'] >= $target;
            return ['target' => $target, 'shortfall' => max(0, $target - $o['saved']), 'reached' => $already || $reached, 'monthsToGoal' => $already ? 0 : ($reached ? $month : null), 'deposits' => $dep, 'interest' => $reached ? $bal - $o['saved'] - $dep : 0, 'covered' => $o['saved'] / $o['expenses'], 'progress' => min(1, $o['saved'] / $target)];
        },
    ],
];
