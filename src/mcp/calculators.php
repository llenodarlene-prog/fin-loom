<?php
// Fin Loom calculators for the MCP server. Each is a line-for-line port of the browser engine in
// src/scripts/calc-<id>.js, with the same input limits; tests/mcp-server.test.mjs checks that both
// give the same numbers. Inputs: [min, max] plus optional flags.
declare(strict_types=1);

// CPI-U series for the inflation calculator, read from the website's own engine so both use one copy
// of the data (src/scripts in the repo, dist/scripts on the server). Annual averages are rounded the
// way BLS publishes them: one decimal before 2007, three from 2007.
if (!function_exists('mcp_cpi')) {
    function mcp_cpi(): array {
        static $cpi = null;
        if ($cpi !== null) return $cpi;
        $js = (string) @file_get_contents(__DIR__ . '/../scripts/calc-inflation.js');
        if (!preg_match("/const RAW = '([^']*)'/", $js, $m)) throw new RuntimeException('CPI data is unavailable');
        $monthly = array_map(fn($v) => $v === '' ? null : (float) $v, explode(',', $m[1]));
        $n = count($monthly); $lastYear = 1913 + intdiv($n - 1, 12); $annual = [];
        for ($y = 1913; $y <= $lastYear; $y++) {
            $vals = array_values(array_filter(array_slice($monthly, ($y - 1913) * 12, 12), fn($v) => $v !== null));
            $scale = $y < 2007 ? 10 : 1000; $annual[$y] = round(array_sum($vals) / count($vals) * $scale) / $scale;
        }
        return $cpi = ['monthly' => $monthly, 'annual' => $annual, 'last' => [$lastYear, (($n - 1) % 12) + 1]];
    }
}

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
        'name' => 'Expense Ratio Calculator', 'url' => '/investing/expense-ratio-calculator/', 'summary' => 'how two fee structures (fund expense ratio plus optional platform and advisory fees) change an investment balance and the fees paid',
        'inputs' => ['start' => [0, 1000000000, 'starting amount $'], 'monthly' => [0, 10000000, 'monthly contribution $'], 'years' => [1, 60, 'years', 'integer' => true], 'rate' => [-20, 30, 'annual return before fees %'], 'feeA' => [0, 5, 'fund A expense ratio %'], 'feeB' => [0, 5, 'fund B expense ratio %'], 'platA' => [0, 3, 'option A platform fee % a year', 'default' => 0], 'platB' => [0, 3, 'option B platform fee % a year', 'default' => 0], 'advA' => [0, 3, 'option A advisory fee % a year', 'default' => 0], 'advB' => [0, 3, 'option B advisory fee % a year', 'default' => 0]],
        'run' => function (array $o): array {
            $grow = function ($fee) use ($o) { $g = (1 + $o['rate'] / 100) ** (1 / 12) - 1; $f = $fee / 100 / 12; $bal = $o['start']; $fees = 0.0;
                for ($y = 1; $y <= $o['years']; $y++) for ($m = 0; $m < 12; $m++) { $bal *= 1 + $g; $x = $bal * $f; $bal -= $x; $fees += $x; $bal += $o['monthly']; } return [$bal, $fees]; };
            [$aB, $aF] = $grow($o['feeA'] + ($o['platA'] ?? 0) + ($o['advA'] ?? 0)); [$bB, $bF] = $grow($o['feeB'] + ($o['platB'] ?? 0) + ($o['advB'] ?? 0));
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
    // ---- Batch 4: planners and fee tools (2026-12-17) ----
    'dti' => [
        'name' => 'Debt-to-Income Ratio Calculator', 'url' => '/money-banking/debt-to-income-calculator/', 'summary' => 'debt-to-income ratio from monthly income and debt payments',
        'inputs' => ['income' => [1, 100000000, 'gross monthly income $'], 'housing' => [0, 10000000, 'mortgage or rent $ per month', 'default' => 0], 'auto' => [0, 10000000, 'auto loans $ per month', 'default' => 0], 'student' => [0, 10000000, 'student loans $ per month', 'default' => 0], 'cards' => [0, 10000000, 'credit card minimums $ per month', 'default' => 0], 'other' => [0, 10000000, 'other debt payments $ per month', 'default' => 0]],
        'run' => function (array $o): array { $total = $o['housing'] + $o['auto'] + $o['student'] + $o['cards'] + $o['other'];
            return ['total' => $total, 'ratio' => $total / $o['income'], 'housing' => $o['housing'] / $o['income'], 'leftover' => $o['income'] - $total]; },
    ],
    'credit-utilization' => [
        'name' => 'Credit Utilization Calculator', 'url' => '/money-banking/credit-utilization-calculator/', 'summary' => 'credit utilization across up to five cards and the pay-down needed for a target',
        'inputs' => array_merge(...array_map(fn($n) => ["limit$n" => [0, 10000000, "card $n credit limit \$", 'default' => 0], "balance$n" => [0, 10000000, "card $n balance \$", 'default' => 0]], range(1, 5))) + ['target' => [1, 100, 'target utilization %', 'default' => 30]],
        'run' => function (array $o): array {
            $t = $o['target'] / 100; $tl = 0.0; $tb = 0.0; $over = 0; $hi = null;
            for ($n = 1; $n <= 5; $n++) { $l = $o["limit$n"]; $b = $o["balance$n"]; if ($l <= 0 && $b <= 0) continue; $tl += $l; $tb += $b;
                $r = $l > 0 ? $b / $l : null; if ($r !== null && $r > $t) $over++; if ($r !== null && ($hi === null || $r > $hi[1])) $hi = [$n, $r]; }
            return ['totalLimit' => $tl, 'totalBalance' => $tb, 'overall' => $tl > 0 ? $tb / $tl : null, 'payDown' => max(0, $tb - $t * $tl), 'available' => max(0, $tl - $tb), 'over' => $over, 'highestCard' => $hi[0] ?? null, 'highestRatio' => $hi[1] ?? null];
        },
    ],
    'net-worth' => [
        'name' => 'Net Worth Calculator', 'url' => '/money-banking/net-worth-calculator/', 'summary' => 'net worth from assets and debts, compared with Federal Reserve SCF medians by age',
        'inputs' => array_merge(...array_map(fn($k) => [$k => [0, 1000000000, str_replace('_', ' ', $k) . ' $', 'default' => 0]], ['cash', 'investments', 'retirement', 'home', 'vehicles', 'other', 'mortgage', 'auto', 'student', 'cards', 'loans'])) + ['age' => [0, 0, 'age group', 'choices' => ['all', 'u35', 'a35', 'a45', 'a55', 'a65', 'a75'], 'default' => 'all']],
        'run' => function (array $o): array {
            $scf = ['all' => ['All families', 215900, 1241500], 'u35' => ['Under 35', 33000, 135400], 'a35' => ['35 to 44', 155600, 681900], 'a45' => ['45 to 54', 253700, 1244500], 'a55' => ['55 to 64', 411900, 1878000], 'a65' => ['65 to 74', 431300, 1897600], 'a75' => ['75 and older', 504900, 1962200]];
            $ta = $o['cash'] + $o['investments'] + $o['retirement'] + $o['home'] + $o['vehicles'] + $o['other']; $td = $o['mortgage'] + $o['auto'] + $o['student'] + $o['cards'] + $o['loans']; $g = $scf[$o['age']];
            return ['totalAssets' => $ta, 'totalDebts' => $td, 'net' => $ta - $td, 'homeEquity' => $o['home'] - $o['mortgage'], 'liquid' => $o['cash'] + $o['investments'], 'debtRatio' => $ta > 0 ? $td / $ta : null, 'groupLabel' => $g[0], 'groupMedian' => $g[1], 'groupMean' => $g[2]];
        },
    ],
    'budget-planner' => [
        'name' => 'Budget Planner', 'url' => '/money-banking/budget-planner/', 'summary' => 'monthly budget versus actual spending across nine categories',
        'inputs' => ['income' => [0, 10000000, 'monthly take-home income $', 'default' => 0]] + array_merge(...array_map(fn($k) => ["b$k" => [0, 10000000, "budget for $k \$", 'default' => 0], "a$k" => [0, 10000000, "actual spent on $k \$", 'default' => 0]], ['housing', 'utilities', 'food', 'transport', 'insurance', 'debt', 'saving', 'fun', 'misc'])),
        'run' => function (array $o): array {
            $tb = 0.0; $ta = 0.0; $over = 0;
            foreach (['housing', 'utilities', 'food', 'transport', 'insurance', 'debt', 'saving', 'fun', 'misc'] as $k) { $tb += $o["b$k"]; $ta += $o["a$k"]; if ($o["b$k"] - $o["a$k"] < 0) $over++; }
            $saved = $o['asaving'] + max(0, $o['income'] - $ta);
            return ['totalBudget' => $tb, 'totalActual' => $ta, 'unbudgeted' => $o['income'] - $tb, 'left' => $o['income'] - $ta, 'savingsRate' => $o['income'] > 0 ? $saved / $o['income'] : 0, 'over' => $over];
        },
    ],
    'goal-planner' => [
        'name' => 'Financial Goal Planner', 'url' => '/money-banking/financial-goal-planner/', 'summary' => 'monthly saving needed for up to four goals and whether current plans are on track',
        'inputs' => array_merge(...array_map(fn($n) => ["target$n" => [0, 100000000, "goal $n target \$", 'default' => 0], "months$n" => [0, 600, "goal $n months away", 'integer' => true, 'default' => 0], "saved$n" => [0, 100000000, "goal $n already saved \$", 'default' => 0], "monthly$n" => [0, 1000000, "goal $n planned monthly saving \$", 'default' => 0]], range(1, 4))) + ['apy' => [0, 20, 'savings APY %', 'default' => 0]],
        'run' => function (array $o): array {
            $i = (1 + $o['apy'] / 100) ** (1 / 12) - 1; $req = 0.0; $plan = 0.0; $on = 0; $count = 0;
            for ($k = 1; $k <= 4; $k++) { if ($o["target$k"] <= 0) continue; $count++; $n = $o["months$k"]; $grow = (1 + $i) ** $n; $ann = $i == 0 ? $n : ($grow - 1) / $i; $from = $o["saved$k"] * $grow;
                $r = $n > 0 ? max(0, ($o["target$k"] - $from) / $ann) : max(0, $o["target$k"] - $o["saved$k"]); $proj = $from + $o["monthly$k"] * $ann;
                $req += $r; $plan += $o["monthly$k"]; if ($proj >= $o["target$k"] - 0.005) $on++; }
            return ['goals' => $count, 'required' => $req, 'planned' => $plan, 'onTrack' => $on];
        },
    ],
    'crypto-allocation' => [
        'name' => 'Crypto Allocation Calculator', 'url' => '/crypto/crypto-allocation-calculator/', 'summary' => 'crypto share of a portfolio, the trade to reach a target and the effect of a price drop',
        'inputs' => ['other' => [0, 10000000000, 'non-crypto investments $'], 'crypto' => [0, 10000000000, 'crypto holdings $'], 'target' => [0, 100, 'target crypto %'], 'drop' => [0, 100, 'crypto price drop to test %']],
        'run' => function (array $o): array { $total = $o['other'] + $o['crypto']; $after = $o['other'] + $o['crypto'] * (1 - $o['drop'] / 100);
            return ['total' => $total, 'weight' => $total > 0 ? $o['crypto'] / $total : 0, 'change' => $o['target'] / 100 * $total - $o['crypto'], 'afterDrop' => $after, 'portfolioMove' => $total > 0 ? $after / $total - 1 : 0]; },
    ],
    'portfolio-rebalance' => [
        'name' => 'Portfolio Rebalancing Calculator', 'url' => '/investing/portfolio-rebalancing-calculator/', 'summary' => 'trades needed to bring up to six holdings back to target weights',
        'inputs' => array_merge(...array_map(fn($n) => ["value$n" => [0, 10000000000, "holding $n value \$", 'default' => 0], "target$n" => [0, 100, "holding $n target %", 'default' => 0]], range(1, 6))) + ['cash' => [0, 10000000000, 'new cash to add $', 'default' => 0], 'band' => [0, 50, 'drift band in percentage points', 'default' => 0]],
        'run' => function (array $o): array {
            $h = []; for ($n = 1; $n <= 6; $n++) if ($o["value$n"] > 0 || $o["target$n"] > 0) $h[$n] = [$o["value$n"], $o["target$n"]];
            $total = array_sum(array_column($h, 0)); $after = $total + $o['cash']; $buys = 0.0; $sells = 0.0; $out = 0; $largest = null; $lw = null;
            foreach ($h as $n => [$v, $t]) { $w = $total > 0 ? $v / $total : 0; $trade = $t / 100 * $after - $v; $buys += max(0, $trade); $sells += max(0, -$trade);
                if (abs($w - $t / 100) * 100 > $o['band']) $out++; if ($lw === null || $w > $lw) { $lw = $w; $largest = $n; } }
            return ['total' => $total, 'after' => $after, 'targetSum' => array_sum(array_column($h, 1)), 'buys' => $buys, 'sells' => $sells, 'outside' => $out, 'largestHolding' => $largest];
        },
    ],
    'dividend-income' => [
        'name' => 'Dividend Income Planner', 'url' => '/investing/dividend-income-planner/', 'summary' => 'projected dividend income with contributions, dividend growth and reinvestment',
        'inputs' => ['portfolio' => [0, 1000000000, 'portfolio value $'], 'yield' => [0.01, 20, 'dividend yield %'], 'growth' => [-20, 20, 'yearly dividend growth %', 'default' => 0], 'contribution' => [0, 10000000, 'yearly contribution $', 'default' => 0], 'years' => [1, 50, 'years', 'integer' => true], 'target' => [0, 100000000, 'income goal $ per year', 'default' => 0], 'reinvest' => [0, 0, 'true to reinvest dividends', 'choices' => [true, false], 'default' => true]],
        'run' => function (array $o): array {
            $value = $o['portfolio']; $y = $o['yield'] / 100; $total = 0.0; $first = null; $last = 0.0; $hit = null;
            for ($yr = 1; $yr <= $o['years']; $yr++) { $inc = $value * $y; $total += $inc; if ($first === null) $first = $inc; $last = $inc;
                if ($hit === null && $inc >= $o['target']) $hit = $yr; $value += $o['contribution'] + ($o['reinvest'] ? $inc : 0); $y *= 1 + $o['growth'] / 100; }
            return ['first' => $first, 'last' => $last, 'total' => $total, 'needed' => $o['target'] / ($o['yield'] / 100), 'hitYear' => $o['target'] > 0 ? $hit : null];
        },
    ],
    'college-529' => [
        'name' => '529 vs Custodial Account Calculator', 'url' => '/investing/529-calculator/', 'summary' => '529 plan growth and after-tax value versus a custodial account',
        'inputs' => ['start' => [0, 10000000, 'starting amount $'], 'monthly' => [0, 100000, 'monthly contribution $'], 'years' => [1, 40, 'years until college', 'integer' => true], 'ret' => [-10, 20, 'annual return %'], 'gainsRate' => [0, 50, 'capital gains tax rate on a custodial account %'], 'incomeRate' => [0, 60, 'income tax rate on nonqualified 529 earnings %']],
        'run' => function (array $o): array {
            $i = $o['ret'] / 100 / 12; $bal = $o['start']; for ($y = 1; $y <= $o['years']; $y++) for ($m = 0; $m < 12; $m++) $bal = $bal * (1 + $i) + $o['monthly'];
            $contrib = $o['start'] + $o['monthly'] * 12 * $o['years']; $growth = $bal - $contrib; $gain = max(0, $growth); $custodial = $bal - $gain * ($o['gainsRate'] / 100);
            return ['balance' => $bal, 'contrib' => $contrib, 'growth' => $growth, 'qualified' => $bal, 'nonqualified' => $bal - $gain * ($o['incomeRate'] / 100 + 0.10), 'custodial' => $custodial, 'edge' => $bal - $custodial];
        },
    ],
    'processor-compare' => [
        'name' => 'Stripe vs Square Fee Calculator', 'url' => '/payments/stripe-vs-square-fee-calculator/', 'summary' => 'monthly card processing cost on Stripe and Square plans at published U.S. rates',
        'inputs' => ['inCount' => [0, 1000000, 'in-person transactions per month', 'integer' => true], 'inAvg' => [0, 1000000, 'average in-person ticket $'], 'onCount' => [0, 1000000, 'online transactions per month', 'integer' => true], 'onAvg' => [0, 1000000, 'average online ticket $'], 'api' => [0, 0, 'true if Square online payments use the API', 'choices' => [true, false], 'default' => false]],
        'run' => function (array $o): array {
            $plans = ['stripe' => [2.7, 0.05, 2.9, 0.30, 0], 'square-free' => [2.6, 0.15, 3.3, 0.30, 0], 'square-plus' => [2.5, 0.15, 2.9, 0.30, 49], 'square-premium' => [2.4, 0.15, 2.9, 0.30, 149]];
            $sales = $o['inCount'] * $o['inAvg'] + $o['onCount'] * $o['onAvg']; $out = [];
            foreach ($plans as $k => [$ip, $ifx, $op, $ofx, $plan]) { if ($k === 'square-free' && $o['api']) { $op = 2.9; $ofx = 0.30; }
                $total = $o['inCount'] * ($o['inAvg'] * $ip / 100 + $ifx) + $o['onCount'] * ($o['onAvg'] * $op / 100 + $ofx) + $plan; $out[$k] = $total; }
            asort($out); $best = array_key_first($out); $worst = array_key_last($out);
            return ['stripe' => $out['stripe'], 'squareFree' => $out['square-free'], 'squarePlus' => $out['square-plus'], 'squarePremium' => $out['square-premium'], 'best' => $best, 'worst' => $worst, 'sales' => $sales];
        },
    ],
    'usdt-redemption' => [
        'name' => 'USDT Redemption Fee Calculator', 'url' => '/crypto/usdt-redemption-fee-calculator/', 'summary' => 'cost of redeeming USDT directly with Tether versus selling on an exchange',
        'inputs' => ['amount' => [1, 10000000000, 'USDT amount'], 'spread' => [0, 10, 'exchange spread and trading fee %'], 'withdraw' => [0, 10000, 'exchange withdrawal fee $'], 'firstTime' => [0, 0, 'true if a first-time verification fee applies', 'choices' => [true, false], 'default' => false]],
        'run' => function (array $o): array { $eligible = $o['amount'] >= 100000; $fee = max(1000, $o['amount'] * 0.001) + ($o['firstTime'] ? 150 : 0); $exFee = $o['amount'] * $o['spread'] / 100 + $o['withdraw'];
            return ['eligible' => $eligible, 'fee' => $fee, 'direct' => $eligible ? $o['amount'] - $fee : null, 'directRate' => $eligible ? $fee / $o['amount'] : null, 'exFee' => $exFee, 'exchange' => $o['amount'] - $exFee, 'exRate' => $exFee / $o['amount']]; },
    ],
    'fednow-fees' => [
        'name' => 'FedNow Fee Calculator', 'url' => '/payments/fednow-fee-calculator/', 'summary' => 'monthly FedNow Service fees for a bank under the 2026 fee schedule',
        'inputs' => ['credit' => [0, 100000000, 'credit transfers sent per month', 'integer' => true], 'ret' => [0, 10000000, 'return requests per month', 'integer' => true], 'rfp' => [0, 10000000, 'requests for payment per month', 'integer' => true], 'lmt' => [0, 100000, 'liquidity management transfers per month', 'integer' => true], 'rtns' => [1, 100, 'routing transit numbers', 'integer' => true], 'discount' => [0, 0, 'true to apply the 2026 participation waiver and 2,500-transfer discount', 'choices' => [true, false], 'default' => true]],
        'run' => function (array $o): array { $disc = $o['discount'] ? min($o['credit'], 2500) : 0; $credit = ($o['credit'] - $disc) * 0.045; $ret = $o['ret'] * 0.045; $rfp = $o['rfp'] * 0.01; $lmt = $o['lmt'] * 1; $part = $o['discount'] ? 0 : 25 * $o['rtns'];
            $total = $credit + $ret + $rfp + $lmt + $part;
            return ['discounted' => $disc, 'credit' => $credit, 'ret' => $ret, 'rfp' => $rfp, 'lmt' => $lmt, 'participation' => $part, 'total' => $total, 'perPayment' => $o['credit'] > 0 ? $total / $o['credit'] : 0, 'annual' => $total * 12]; },
    ],
    'payment-fees' => [
        'name' => 'Payment Processing Fee Calculator', 'url' => '/payments/payment-processing-fee-calculator/', 'summary' => 'processing fee, net payout and the price to charge to cover fees for Stripe, Venmo or a custom rate',
        'inputs' => ['amount' => [0.01, 10000000, 'payment amount $'], 'provider' => [0, 0, 'rate preset', 'choices' => ['stripe-online', 'stripe-international', 'stripe-in-person', 'venmo-business', 'venmo-tap', 'venmo-personal', 'custom'], 'default' => 'stripe-online'], 'pct' => [0, 20, 'custom percentage rate %', 'default' => 0], 'fixed' => [0, 100, 'custom fixed fee $', 'default' => 0], 'count' => [1, 1000000, 'payments per month', 'integer' => true, 'default' => 1]],
        'run' => function (array $o): array {
            $presets = ['stripe-online' => [2.9, 0.30], 'stripe-international' => [4.4, 0.30], 'stripe-in-person' => [2.7, 0.05], 'venmo-business' => [1.9, 0.10], 'venmo-tap' => [2.29, 0.09], 'venmo-personal' => [2.99, 0]];
            [$pct, $fixed] = $o['provider'] === 'custom' ? [$o['pct'], $o['fixed']] : $presets[$o['provider']]; $fee = $o['amount'] * $pct / 100 + $fixed;
            return ['pct' => $pct, 'fixed' => $fixed, 'fee' => $fee, 'net' => $o['amount'] - $fee, 'effective' => $fee / $o['amount'], 'charge' => ($o['amount'] + $fixed) / (1 - $pct / 100), 'monthlyFees' => $fee * $o['count'], 'monthlyNet' => ($o['amount'] - $fee) * $o['count']];
        },
    ],
    'stock-profit' => [
        'name' => 'Stock Profit Calculator', 'url' => '/markets-stocks/stock-profit-calculator/', 'summary' => 'gain or loss on a stock trade after buy and sell fees',
        'inputs' => ['buy' => [0, 1000000, 'buy price per share $'], 'sell' => [0, 1000000, 'sell price per share $'], 'shares' => [0.0001, 1000000000, 'shares'], 'buyFees' => [0, 1000000, 'buy fees $', 'default' => 0], 'sellFees' => [0, 1000000, 'sell fees $', 'default' => 0]],
        'rule' => fn(array $o) => $o['buy'] > 0 ? null : 'Enter a buy price above 0.',
        'run' => function (array $o): array { $cost = $o['buy'] * $o['shares'] + $o['buyFees']; $proceeds = $o['sell'] * $o['shares'] - $o['sellFees']; $net = $proceeds - $cost;
            return ['cost' => $cost, 'proceeds' => $proceeds, 'gross' => ($o['sell'] - $o['buy']) * $o['shares'], 'net' => $net, 'fees' => $o['buyFees'] + $o['sellFees'], 'returnPct' => $cost > 0 ? $net / $cost : 0, 'breakEven' => $o['shares'] > 0 ? ($cost + $o['sellFees']) / $o['shares'] : 0, 'perShare' => $o['shares'] > 0 ? $net / $o['shares'] : 0]; },
    ],
    'dividend-return' => [
        'name' => 'Dividend Total Return Calculator', 'url' => '/investing/dividend-total-return-calculator/', 'summary' => 'total and annualized return on a stock including dividends, with or without reinvestment',
        'inputs' => ['buy' => [0.01, 1000000, 'buy price per share $'], 'current' => [0, 1000000, 'current price per share $'], 'shares' => [0.0001, 100000000, 'shares'], 'years' => [0.01, 100, 'years held'], 'dividend' => [0, 100000, 'total dividends per share received $'], 'fees' => [0, 1000000000, 'fees $', 'default' => 0], 'reinvest' => [0, 0, 'true if dividends were reinvested', 'choices' => [true, false], 'default' => false]],
        'run' => function (array $o): array {
            $cost = $o['buy'] * $o['shares']; $start = $cost + $o['fees']; $priceGain = ($o['current'] - $o['buy']) * $o['shares']; $divs = $o['dividend'] * $o['shares']; $avg = ($o['buy'] + $o['current']) / 2;
            $extra = $o['reinvest'] && $avg > 0 ? $divs / $avg : 0; $dv = $o['reinvest'] ? $extra * $o['current'] : $divs; $end = $o['current'] * $o['shares'] + $dv; $total = $end - $start;
            return ['start' => $start, 'cost' => $cost, 'priceGain' => $priceGain, 'dividends' => $divs, 'dividendValue' => $dv, 'extraShares' => $extra, 'end' => $end, 'total' => $total, 'totalPct' => $start > 0 ? $total / $start : 0, 'annualized' => $start > 0 && $end > 0 ? ($end / $start) ** (1 / $o['years']) - 1 : null, 'fees' => $o['fees'], 'priceReturn' => $cost > 0 ? $priceGain / $cost : 0];
        },
    ],
    // ---- Batch 5: debt payoff planners (2026-12-17) ----
    'debt-snowball' => [
        'name' => 'Debt Snowball Calculator', 'url' => '/money-banking/debt-snowball-calculator/', 'summary' => 'debt-free date and interest under the snowball and avalanche methods for up to five debts',
        'inputs' => array_merge(...array_map(fn($n) => ["balance$n" => [0, 10000000, "debt $n balance \$", 'default' => 0], "apr$n" => [0, 100, "debt $n APR %", 'default' => 0], "minimum$n" => [0, 1000000, "debt $n minimum payment \$", 'default' => 0]], range(1, 5))) + ['budget' => [1, 10000000, 'total monthly budget for debt $'], 'strategy' => [0, 0, 'snowball or avalanche', 'choices' => ['snowball', 'avalanche'], 'default' => 'snowball']],
        'rule' => function (array $o) { for ($n = 1; $n <= 5; $n++) if ($o["balance$n"] > 0 && $o["minimum$n"] <= 0) return "Enter the minimum payment for debt $n."; return null; },
        'run' => function (array $o): array {
            $run = function ($strategy) use ($o) {
                $d = []; for ($n = 1; $n <= 5; $n++) if ($o["balance$n"] > 0) $d[] = ['b' => $o["balance$n"], 'apr' => $o["apr$n"], 'min' => $o["minimum$n"]];
                $month = 0; $interest = 0.0; $stuck = false; $last = array_sum(array_column($d, 'b'));
                $open = function () use (&$d) { foreach ($d as $x) if ($x['b'] > 0.005) return true; return false; };
                while ($open() && $month < 600) {
                    $month++; $acc = 0.0;
                    foreach ($d as &$x) if ($x['b'] > 0.005) { $i = $x['b'] * $x['apr'] / 1200; $x['b'] += $i; $acc += $i; } unset($x);
                    $cash = $o['budget'];
                    foreach ($d as &$x) if ($x['b'] > 0.005) { $pay = min($x['min'], $x['b'], $cash); $x['b'] -= $pay; $cash -= $pay; } unset($x);
                    $idx = array_keys(array_filter($d, fn($x) => $x['b'] > 0.005));
                    usort($idx, $strategy === 'avalanche' ? fn($a, $b) => ($d[$b]['apr'] <=> $d[$a]['apr']) ?: ($d[$a]['b'] <=> $d[$b]['b']) : fn($a, $b) => ($d[$a]['b'] <=> $d[$b]['b']) ?: ($d[$b]['apr'] <=> $d[$a]['apr']));
                    foreach ($idx as $k) { if ($cash <= 0) break; $pay = min($cash, $d[$k]['b']); $d[$k]['b'] -= $pay; $cash -= $pay; }
                    foreach ($d as &$x) if ($x['b'] <= 0.005) $x['b'] = 0; unset($x);
                    $interest += $acc; $total = array_sum(array_column($d, 'b'));
                    if ($total >= $last - 1e-9) { $stuck = true; break; } $last = $total;
                }
                $done = !$stuck && !$open();
                return [$month, $interest, $done, $stuck];
            };
            $s = $run('snowball'); $a = $run('avalanche'); $mins = 0.0; $total = 0.0;
            for ($n = 1; $n <= 5; $n++) { $total += $o["balance$n"]; if ($o["balance$n"] > 0) $mins += $o["minimum$n"]; }
            $c = $o['strategy'] === 'avalanche' ? $a : $s;
            return ['snowballMonths' => $s[0], 'snowballInterest' => $s[1], 'snowballDone' => $s[2], 'snowballStuck' => $s[3], 'avalancheMonths' => $a[0], 'avalancheInterest' => $a[1], 'avalancheDone' => $a[2], 'avalancheStuck' => $a[3], 'chosenMonths' => $c[0], 'chosenInterest' => $c[1], 'minimums' => $mins, 'extra' => $o['budget'] - $mins, 'total' => $total];
        },
    ],
    'credit-card-payoff' => [
        'name' => 'Credit Card Payoff Calculator', 'url' => '/money-banking/credit-card-payoff-calculator/', 'summary' => 'months and interest to pay off a credit card, with and without an extra monthly payment',
        'inputs' => ['balance' => [1, 100000000, 'card balance $'], 'apr' => [0, 100, 'APR %'], 'rule' => [0, 0, 'minimum payment rule', 'choices' => ['fixed', 'percent'], 'default' => 'fixed'], 'minimum' => [0.01, 10000000, 'fixed monthly payment $ (fixed rule)', 'default' => 25], 'percent' => [0.1, 100, 'minimum % of balance plus interest (percent rule)', 'default' => 1], 'floor' => [0, 1000000, 'minimum payment floor $ (percent rule)', 'default' => 25], 'extra' => [0, 10000000, 'extra monthly payment $', 'default' => 0]],
        'run' => function (array $o): array {
            $pay = function ($extra) use ($o) { $bal = $o['balance']; $int = 0.0; $paid = 0.0; $m = 0; $never = false;
                while ($bal > 0.005 && $m < 600) { $i = $bal * $o['apr'] / 1200; $due = $bal + $i; $min = $o['rule'] === 'percent' ? max($o['floor'], $bal * $o['percent'] / 100 + $i) : $o['minimum'];
                    $p = min($due, $min + $extra); if ($p <= $i + 1e-9) { $never = true; break; } $bal = $due - $p; if ($bal < 0.005) $bal = 0; $m++; $int += $i; $paid += $p; }
                $capped = !$never && $bal > 0; return [$m, $int, $paid, $never, $capped, !$never && !$capped]; };
            $b = $pay(0); $r = $pay($o['extra']);
            return ['months' => $r[0], 'interest' => $r[1], 'paid' => $r[2], 'never' => $r[3], 'capped' => $r[4], 'done' => $r[5], 'baseMonths' => $b[0], 'baseInterest' => $b[1], 'baseDone' => $b[5], 'saved' => $b[5] && $r[5] ? $b[1] - $r[1] : null];
        },
    ],
    'mortgage-payoff' => [
        'name' => 'Mortgage Payoff Calculator', 'url' => '/money-banking/mortgage-payoff-calculator/', 'summary' => 'months and interest saved by paying extra on a mortgage, monthly or as a lump sum',
        'inputs' => ['balance' => [1, 100000000, 'loan balance $'], 'apr' => [0, 30, 'interest rate %'], 'termYears' => [0, 50, 'remaining term years', 'integer' => true], 'termMonths' => [0, 11, 'remaining term extra months', 'integer' => true, 'default' => 0], 'payment' => [0.01, 10000000, 'current monthly principal and interest payment $'], 'extra' => [0, 10000000, 'extra monthly payment $', 'default' => 0], 'lump' => [0, 100000000, 'one-time extra payment $', 'default' => 0], 'lumpMonth' => [1, 600, 'month of the one-time payment', 'integer' => true, 'default' => 1]],
        'rule' => fn(array $o) => $o['termYears'] * 12 + $o['termMonths'] < 1 ? 'Enter a remaining term of at least one month.' : ($o['payment'] <= $o['balance'] * $o['apr'] / 1200 ? 'The payment does not cover the first month\'s interest, so the balance would never be paid off.' : null),
        'run' => function (array $o): array {
            $am = function ($extra, $lump) use ($o) { $r = $o['apr'] / 1200; $bal = $o['balance']; $int = 0.0; $m = 0;
                while ($bal > 1e-6 && $m < 1200) { $m++; $i = $bal * $r; $pay = $o['payment'] + $extra + ($lump && $m == $o['lumpMonth'] ? $lump : 0);
                    if ($pay >= $bal + $i) $pay = $bal + $i; if ($pay <= $i && $m === 1 && !($lump && $o['lumpMonth'] == 1)) return [false, null, null];
                    $bal -= $pay - $i; if ($bal > 1e-6 && $bal < max(1, $o['payment'] * 0.005)) { $pay += $bal; $bal = 0; } $int += $i; }
                return [$bal <= 1e-6, $m, $int]; };
            $base = $am(0, 0); $fast = $am($o['extra'], $o['lump']); $tm = $o['termYears'] * 12 + $o['termMonths']; $r = $o['apr'] / 1200;
            $sched = $tm <= 0 ? 0 : ($r == 0 ? $o['balance'] / $tm : $o['balance'] * $r / (1 - (1 + $r) ** -$tm)); $ok = $base[0] && $fast[0];
            return ['ok' => $ok, 'baseMonths' => $base[1], 'baseInterest' => $base[2], 'fastMonths' => $fast[1], 'fastInterest' => $fast[2], 'scheduled' => $sched, 'termMonths' => $tm, 'saved' => $ok ? $base[1] - $fast[1] : 0, 'interestSaved' => $ok ? $base[2] - $fast[2] : 0];
        },
    ],
    // ---- Batch 6: remaining planners and worksheets (2026-12-17) ----
    'apy' => [
        'name' => 'APY Calculator', 'url' => '/money-banking/apy-calculator/', 'summary' => 'annual percentage yield from an interest rate and compounding frequency, and the growth of a deposit',
        'inputs' => ['rate' => [0, 100, 'nominal interest rate %'], 'periods' => [0, 0, 'compounding periods per year', 'choices' => [365, 12, 4, 2, 1], 'default' => 12], 'balance' => [0, 100000000, 'deposit $', 'default' => 10000], 'years' => [1, 100, 'years', 'integer' => true, 'default' => 1]],
        'run' => function (array $o): array { $y = (1 + $o['rate'] / 100 / $o['periods']) ** $o['periods'] - 1; $cur = $o['balance']; for ($k = 1; $k <= $o['years']; $k++) $cur = $cur * (1 + $y);
            return ['apy' => $y, 'interest' => $cur - $o['balance'], 'end' => $cur]; },
    ],
    'savings' => [
        'name' => 'Savings Interest Calculator', 'url' => '/money-banking/savings-interest-calculator/', 'summary' => 'savings growth from a starting balance, APY and monthly deposits',
        'inputs' => ['balance' => [0, 100000000, 'starting balance $'], 'apy' => [0, 100, 'APY %'], 'monthly' => [0, 1000000, 'monthly deposit $', 'default' => 0], 'years' => [1, 100, 'years', 'integer' => true], 'timing' => [0, 0, 'deposit at the start or end of each month', 'choices' => ['start', 'end'], 'default' => 'end']],
        'run' => function (array $o): array {
            $r = (1 + $o['apy'] / 100) ** (1 / 12) - 1; $cur = $o['balance']; $contrib = 0.0;
            for ($y = 1; $y <= $o['years']; $y++) for ($m = 0; $m < 12; $m++) { if ($o['timing'] === 'start') { $cur += $o['monthly']; $contrib += $o['monthly']; } $cur += $cur * $r; if ($o['timing'] !== 'start') { $cur += $o['monthly']; $contrib += $o['monthly']; } }
            $int = $cur - $o['balance'] - $contrib;
            return ['end' => $cur, 'contributions' => $contrib, 'interest' => $int, 'interestShare' => $cur > 0 ? $int / $cur : 0];
        },
    ],
    'drip' => [
        'name' => 'Dividend Reinvestment Plan Calculator', 'url' => '/investing/dividend-reinvestment-plan-calculator/', 'summary' => 'shares, value and dividend income when dividends are reinvested, versus taking them as cash',
        'inputs' => ['shares' => [0, 100000000, 'starting shares'], 'price' => [0.01, 1000000, 'share price $'], 'dividend' => [0, 100000, 'dividend per share per payment $'], 'frequency' => [0, 0, 'dividend payments per year', 'choices' => [12, 4, 2, 1], 'default' => 4], 'dividendGrowth' => [-100, 100, 'yearly dividend growth %', 'default' => 0], 'priceGrowth' => [-100, 100, 'yearly share price growth %', 'default' => 0], 'years' => [1, 50, 'years', 'integer' => true], 'monthly' => [0, 1000000, 'monthly contribution $', 'default' => 0], 'timing' => [0, 0, 'contribution at the start or end of each month', 'choices' => ['start', 'end'], 'default' => 'end'], 'reinvest' => [0, 0, 'true to reinvest dividends', 'choices' => [true, false], 'default' => true]],
        'rule' => fn(array $o) => $o['shares'] == 0 && !($o['monthly'] > 0) ? 'Enter starting shares or a monthly contribution.' : null,
        'run' => function (array $o): array {
            $sim = function ($reinvest) use ($o) {
                $step = 12 / $o['frequency']; $pay = []; for ($m = $step; $m <= 12; $m += $step) $pay[] = $m;
                $mr = $o['priceGrowth'] <= -100 ? -1 : (1 + $o['priceGrowth'] / 100) ** (1 / 12) - 1; $start = $o['shares'] * $o['price'];
                $sh = $o['shares']; $price = $o['price']; $per = $o['dividend']; $cash = 0.0; $idle = 0.0; $paid = 0.0; $re = 0.0; $con = 0.0; $zero = false; $end = 0.0; $income = 0.0; $ok = true;
                $buy = function ($amt) use (&$con, &$sh, &$idle, &$zero, &$price) { if ($amt <= 0) return; $con += $amt; if ($price > 0) $sh += $amt / $price; else { $idle += $amt; $zero = true; } };
                for ($month = 1; $month <= $o['years'] * 12; $month++) {
                    if ($o['timing'] === 'start') $buy($o['monthly']);
                    if (in_array((($month - 1) % 12) + 1, $pay)) { $d = $sh * $per; $paid += $d; if ($reinvest && $price > 0) { $sh += $d / $price; $re += $d; } else { $cash += $d; if ($reinvest) $zero = true; } }
                    if ($o['timing'] !== 'start') $buy($o['monthly']);
                    $price = max(0, $price * (1 + $mr));
                    if ($month % 12 === 0) { $end = $sh * $price + $cash + $idle; $income = $sh * $per * $o['frequency'];
                        if (!is_finite($end) || !is_finite($sh) || $end > 1e15 || $paid > 1e15) $ok = false; if ($month < $o['years'] * 12) $per = max(0, $per * (1 + $o['dividendGrowth'] / 100)); }
                }
                $cap = $start + $con;
                return ['shares' => $sh, 'end' => $end, 'stockValue' => $sh * $price, 'cash' => $cash, 'idle' => $idle, 'dividends' => $paid, 'reinvested' => $re, 'contributions' => $con, 'startValue' => $start, 'capital' => $cap, 'growth' => $end - $cap, 'endPrice' => $price, 'endDividend' => $per, 'income' => $income, 'yieldOnCapital' => $cap > 0 ? $income / $cap : 0, 'priceZero' => $zero, 'tooLarge' => !$ok];
            };
            return $sim($o['reinvest']) + ['endWithoutReinvesting' => $sim(false)['end']];
        },
    ],
    'daily-compound' => [
        'name' => 'Daily Compound Interest Calculator', 'url' => '/money-banking/daily-compound-interest-calculator/', 'summary' => 'growth of a balance compounded daily, monthly, quarterly or annually over a number of days, with optional contributions',
        'inputs' => ['balance' => [0, 1000000000, 'starting balance $'], 'rate' => [0, 100, 'annual interest rate %'], 'days' => [1, 36500, 'number of days', 'integer' => true], 'periods' => [0, 0, 'compounding periods per year', 'choices' => [365, 12, 4, 1], 'default' => 365], 'contribution' => [0, 10000000, 'contribution amount $', 'default' => 0], 'contributionFrequency' => [0, 0, 'how often to contribute', 'choices' => ['none', 'daily', 'weekly', 'monthly'], 'default' => 'none']],
        'run' => function (array $o): array {
            $day = fn($d, $f) => $f === 'daily' ? true : ($f === 'weekly' ? $d % 7 === 0 : ($f === 'monthly' ? floor($d * 12 / 365) > floor(($d - 1) * 12 / 365) : false));
            $sim = function ($n) use ($o, $day) { $g = (1 + $o['rate'] / 100 / $n) ** ($n / 365); $c = $o['contributionFrequency'] === 'none' ? 0 : $o['contribution']; $b = $o['balance']; $add = 0.0;
                for ($d = 1; $d <= $o['days']; $d++) { $b *= $g; if ($c > 0 && $day($d, $o['contributionFrequency'])) { $b += $c; $add += $c; } } return [$b, $add, $g]; };
            [$end, $add, $g] = $sim($o['periods']); $r = $o['rate'] / 100;
            return ['end' => $end, 'contributions' => $add, 'interest' => $end - $o['balance'] - $add, 'effectiveYield' => (1 + $r / $o['periods']) ** $o['periods'] - 1, 'dailyStart' => $o['balance'] * ($g - 1), 'dailyEnd' => $end * ($g - 1), 'tooLarge' => !is_finite($end) || $end > 1e15, 'endIfDaily' => $sim(365)[0], 'endIfMonthly' => $sim(12)[0], 'endIfAnnual' => $sim(1)[0]];
        },
    ],
    'withdrawal' => [
        'name' => 'Investment Withdrawal Calculator', 'url' => '/investing/investment-withdrawal-calculator/', 'summary' => 'how long a balance lasts with monthly withdrawals (mode a), or the level withdrawal that spends it down over a set number of years (mode b)',
        'inputs' => ['mode' => [0, 0, 'a: how long a set withdrawal lasts; b: withdrawal that lasts a set number of years', 'choices' => ['a', 'b'], 'default' => 'a'], 'balance' => [1, 1000000000000, 'starting balance $'], 'ret' => [-50, 50, 'annual return %'], 'withdrawal' => [0, 1000000000, 'monthly withdrawal $ (mode a)', 'default' => 0], 'inflation' => [-10, 30, 'inflation % (mode a)', 'default' => 0], 'growth' => [-50, 50, 'yearly withdrawal increase % (mode a)', 'default' => 0], 'years' => [1, 100, 'years the money should last (mode b)', 'integer' => true, 'default' => 30], 'timing' => [0, 0, 'withdraw at the start or end of each month', 'choices' => ['start', 'end'], 'default' => 'start']],
        'rule' => fn(array $o) => $o['mode'] === 'a' && $o['withdrawal'] < 1 ? 'Enter a monthly withdrawal of at least $1 for mode a.' : null,
        'run' => function (array $o): array {
            $mrate = fn($p) => (1 + $p / 100) ** (1 / 12) - 1;
            $project = function ($p) use ($mrate) { $rate = $mrate($p['ret']); $cap = $p['capYears'] * 12; $bal = $p['balance']; $wd = 0.0; $gr = 0.0; $last = 0.0; $dep = null;
                $take = function ($amt) use (&$bal, &$wd, &$last) { $paid = min($amt, $bal); $bal -= $paid; $wd += $paid; if ($paid > 0) $last = $paid; return $paid < $amt - 1e-9; };
                for ($m = 1; $m <= $cap; $m++) { $plan = $p['withdrawal'] * (1 + $p['growth'] / 100) ** floor(($m - 1) / 12); $short = false;
                    if ($p['timing'] === 'start') $short = $take($plan); $e = $bal * $rate; $bal += $e; $gr += $e; if ($p['timing'] !== 'start' && !$short) $short = $take($plan);
                    if ($bal <= 1e-6) $bal = 0; if ($dep === null && ($short || ($bal == 0 && $m < $cap))) $dep = $m; if ($dep !== null) break; }
                $months = $dep === null ? $cap : $dep;
                return ['depletedAt' => $dep, 'months' => $months, 'end' => $bal, 'withdrawn' => $wd, 'growth' => $gr, 'lastWithdrawal' => $last, 'lastReal' => $last / (1 + $p['inflation'] / 100) ** ($months / 12), 'firstYearRate' => $p['balance'] > 0 ? ($p['withdrawal'] * 12) / $p['balance'] : 0]; };
            if ($o['mode'] === 'b') { $n = $o['years'] * 12; $i = $mrate($o['ret']); $pay = abs($i) < 1e-12 ? $o['balance'] / $n : $o['balance'] * $i / (1 - (1 + $i) ** -$n); if (abs($i) >= 1e-12 && $o['timing'] === 'start') $pay /= 1 + $i;
                return $project(['balance' => $o['balance'], 'withdrawal' => $pay, 'ret' => $o['ret'], 'inflation' => 0, 'growth' => 0, 'timing' => $o['timing'], 'capYears' => $o['years']]) + ['payment' => $pay]; }
            return $project($o + ['capYears' => 100]) + ['payment' => null];
        },
    ],
    'card-compare' => [
        'name' => 'Credit Card Comparison Worksheet', 'url' => '/money-banking/credit-card-comparison-worksheet/', 'summary' => 'first-year and ongoing value of up to three credit cards after fees, rewards, bonuses and interest',
        'inputs' => array_merge(...array_map(fn($n) => ["fee$n" => [0, 10000, "card $n annual fee \$", 'default' => 0], "apr$n" => [0, 60, "card $n APR %", 'default' => 0], "rewards$n" => [0, 20, "card $n rewards rate %", 'default' => 0], "bonus$n" => [0, 10000, "card $n sign-up bonus \$", 'default' => 0]], range(1, 3))) + ['spend' => [0, 1000000, 'monthly card spending $', 'default' => 0], 'carry' => [0, 1000000, 'average balance carried $', 'default' => 0]],
        'run' => function (array $o): array { $out = []; $b1 = null; $b2 = null;
            for ($n = 1; $n <= 3; $n++) { if (!($o["fee$n"] || $o["apr$n"] || $o["rewards$n"] || $o["bonus$n"])) { $out["card{$n}FirstYear"] = null; $out["card{$n}Ongoing"] = null; continue; }
                $ong = $o['spend'] * 12 * $o["rewards$n"] / 100 - $o["fee$n"] - $o['carry'] * $o["apr$n"] / 100; $y1 = $ong + $o["bonus$n"]; $out["card{$n}FirstYear"] = $y1; $out["card{$n}Ongoing"] = $ong;
                if ($b1 === null || $y1 > $b1[1]) $b1 = [$n, $y1]; if ($b2 === null || $ong > $b2[1]) $b2 = [$n, $ong]; }
            return $out + ['bestFirstYear' => $b1[0] ?? null, 'bestOngoing' => $b2[0] ?? null]; },
    ],
    'bank-fees' => [
        'name' => 'Bank Fee Comparison Worksheet', 'url' => '/money-banking/bank-fee-comparison/', 'summary' => 'yearly fees minus interest for two bank accounts based on how you use them',
        'inputs' => array_merge(...array_map(fn($s) => ["{$s}monthly" => [0, 1000, "account $s monthly fee \$", 'default' => 0], "{$s}atm" => [0, 100, "account $s out-of-network ATM fee \$", 'default' => 0], "{$s}overdraft" => [0, 100, "account $s overdraft fee \$", 'default' => 0], "{$s}wire" => [0, 200, "account $s wire fee \$", 'default' => 0], "{$s}other" => [0, 10000, "account $s other yearly fees \$", 'default' => 0], "{$s}apy" => [0, 20, "account $s APY %", 'default' => 0], "{$s}waived" => [0, 0, "true if account $s monthly fee is waived", 'choices' => [true, false], 'default' => false]], ['a', 'b'])) + ['atmUses' => [0, 100, 'ATM uses per month', 'default' => 0], 'overdrafts' => [0, 100, 'overdrafts per year', 'default' => 0], 'wires' => [0, 100, 'wires per year', 'default' => 0], 'balance' => [0, 100000000, 'average balance $', 'default' => 0]],
        'run' => function (array $o): array { $acc = function ($s) use ($o) { $fees = ($o["{$s}waived"] ? 0 : $o["{$s}monthly"] * 12) + $o["{$s}atm"] * $o['atmUses'] * 12 + $o["{$s}overdraft"] * $o['overdrafts'] + $o["{$s}wire"] * $o['wires'] + $o["{$s}other"]; $int = $o['balance'] * $o["{$s}apy"] / 100; return [$fees, $int, $fees - $int]; };
            $a = $acc('a'); $b = $acc('b'); return ['aFees' => $a[0], 'aInterest' => $a[1], 'aNet' => $a[2], 'bFees' => $b[0], 'bInterest' => $b[1], 'bNet' => $b[2], 'diff' => $a[2] - $b[2]]; },
    ],
    'stock-average' => [
        'name' => 'Stock Average Cost Calculator', 'url' => '/markets-stocks/stock-average-calculator/', 'summary' => 'average cost per share across up to ten purchases, and gain or loss at a current price',
        'inputs' => array_merge(...array_map(fn($n) => ["shares$n" => [0, 100000000, "purchase $n shares", 'default' => 0], "price$n" => [0, 1000000, "purchase $n price per share \$", 'default' => 0], "fees$n" => [0, 1000000, "purchase $n fees \$", 'default' => 0]], range(1, 10))) + ['current' => [0, 1000000, 'current share price $ (0 to skip)', 'default' => 0]],
        'rule' => function (array $o) { $t = 0; for ($n = 1; $n <= 10; $n++) $t += $o["shares$n"]; return $t <= 0 ? 'Enter shares in at least one purchase.' : null; },
        'run' => function (array $o): array { $sh = 0.0; $fees = 0.0; $inv = 0.0; for ($n = 1; $n <= 10; $n++) { $sh += $o["shares$n"]; $fees += $o["fees$n"]; $inv += $o["shares$n"] * $o["price$n"] + $o["fees$n"]; }
            $avg = $sh > 0 ? $inv / $sh : 0; $has = $o['current'] > 0; $val = $has ? $sh * $o['current'] : null; $gain = $has ? $val - $inv : null;
            return ['shares' => $sh, 'fees' => $fees, 'invested' => $inv, 'average' => $avg, 'averageBeforeFees' => $sh > 0 ? ($inv - $fees) / $sh : 0, 'breakEven' => $avg, 'current' => $has ? $o['current'] : null, 'value' => $val, 'gain' => $gain, 'gainPct' => $has && $inv > 0 ? $gain / $inv : null]; },
    ],
    'financial-ratios' => [
        'name' => 'Financial Ratio Analyzer', 'url' => '/markets-stocks/financial-ratio-analyzer/', 'summary' => 'liquidity, leverage, profitability and efficiency ratios from balance sheet and income statement figures',
        'inputs' => array_merge(...array_map(fn($k) => [$k => [-1e13, 1e13, "$k \$", 'default' => 0]], ['currentAssets', 'cash', 'inventory', 'currentLiabilities', 'totalAssets', 'totalLiabilities', 'equity', 'revenue', 'operatingIncome', 'netIncome', 'interest'])),
        'run' => function (array $o): array { $div = fn($a, $b) => $b != 0 && is_finite($a) && is_finite($b) ? $a / $b : null;
            return ['currentRatio' => $div($o['currentAssets'], $o['currentLiabilities']), 'quickRatio' => $div($o['currentAssets'] - $o['inventory'], $o['currentLiabilities']), 'cashRatio' => $div($o['cash'], $o['currentLiabilities']), 'debtToEquity' => $div($o['totalLiabilities'], $o['equity']), 'liabilitiesToAssets' => $div($o['totalLiabilities'], $o['totalAssets']), 'interestCoverage' => $div($o['operatingIncome'], $o['interest']), 'operatingMargin' => $div($o['operatingIncome'], $o['revenue']), 'netMargin' => $div($o['netIncome'], $o['revenue']), 'returnOnEquity' => $div($o['netIncome'], $o['equity']), 'returnOnAssets' => $div($o['netIncome'], $o['totalAssets']), 'assetTurnover' => $div($o['revenue'], $o['totalAssets'])]; },
    ],
    'iban-checker' => [
        'name' => 'IBAN Checker', 'url' => '/money-banking/iban-checker/', 'summary' => 'checks an IBAN\'s format and MOD 97 check digits (does not confirm the account exists)',
        'inputs' => ['iban' => [0, 0, 'IBAN to check', 'text' => 64]],
        'run' => function (array $o): array {
            $iban = strtoupper(preg_replace('/[\s-]/', '', $o['iban'])); $mod = function ($d) { $r = 0; foreach (str_split($d) as $ch) $r = ($r * 10 + (int) $ch) % 97; return $r; };
            $num = fn($s) => preg_replace_callback('/[A-Z]/', fn($m) => (string) (ord($m[0]) - 55), $s); $struct = (bool) preg_match('/^[A-Z]{2}[0-9]{2}[A-Z0-9]{1,30}$/', $iban);
            $rem = $struct ? $mod($num(substr($iban, 4) . substr($iban, 0, 4))) : null;
            return ['iban' => $iban, 'valid' => $struct && $rem === 1, 'remainder' => $rem, 'country' => substr($iban, 0, 2), 'checkDigits' => substr($iban, 2, 2), 'expected' => $struct ? str_pad((string) (98 - $mod($num(substr($iban, 4) . substr($iban, 0, 2) . '00'))), 2, '0', STR_PAD_LEFT) : null, 'bban' => substr($iban, 4), 'grouped' => trim(preg_replace('/(.{4})/', '$1 ', $iban))];
        },
    ],
    // ---- Tax and planning calculators (ported from src/scripts/calc-*.js; tests compare both) ----
    '401k-match' => [
        'name' => '401(k) Match Calculator', 'url' => '/investing/401k-match-calculator/',
        'summary' => 'employer 401(k) match on a contribution rate, with the 2027 deferral limit and any match left unclaimed',
        'inputs' => ['salary' => [1, 10000000, 'annual salary $'], 'contrib' => [0, 100, 'your contribution % of salary'], 'match' => [0, 200, 'employer match rate %'], 'cap' => [0, 100, 'match applies up to this % of salary'],
            'over50' => [0, 0, 'true if age 50 or older (adds the catch-up)', 'choices' => [true, false], 'default' => false]],
        'run' => function (array $o): array {
            $limit = 25500 + ($o['over50'] ? 8500 : 0);
            $wanted = $o['salary'] * $o['contrib'] / 100; $yours = min($wanted, $limit);
            $matchable = min($yours, $o['salary'] * $o['cap'] / 100); $employer = $matchable * $o['match'] / 100;
            $fullMatch = $o['salary'] * $o['cap'] / 100 * $o['match'] / 100;
            return ['limit' => $limit, 'wanted' => $wanted, 'yours' => $yours, 'capped' => $wanted > $limit, 'employer' => $employer, 'fullMatch' => $fullMatch,
                'total' => $yours + $employer, 'missed' => max(0, $fullMatch - $employer), 'needPct' => $o['cap'], 'perPaycheck' => ($yours + $employer) / 26];
        },
    ],
    'roth-traditional' => [
        'name' => 'Roth vs Traditional IRA Calculator', 'url' => '/investing/roth-vs-traditional-ira-calculator/',
        'summary' => 'after-tax value of yearly Roth versus traditional IRA contributions at a constant return and two tax rates',
        'inputs' => ['amount' => [1, 1000000, 'yearly pre-tax contribution $'], 'years' => [1, 60, 'years', 'integer' => true], 'rate' => [-20, 30, 'annual return %'],
            'nowTax' => [0, 60, 'tax rate now %'], 'retireTax' => [0, 60, 'tax rate in retirement %']],
        'run' => function (array $o): array {
            $r = $o['rate'] / 100; $factor = abs($r) < 1e-12 ? $o['years'] : ((1 + $r) ** $o['years'] - 1) / $r;
            $tradBalance = $o['amount'] * $factor; $tradAfterTax = $tradBalance * (1 - $o['retireTax'] / 100);
            $rothContribution = $o['amount'] * (1 - $o['nowTax'] / 100); $rothAfterTax = $rothContribution * $factor;
            return ['factor' => $factor, 'tradBalance' => $tradBalance, 'tradAfterTax' => $tradAfterTax, 'rothContribution' => $rothContribution, 'rothAfterTax' => $rothAfterTax,
                'diff' => $rothAfterTax - $tradAfterTax, 'tradTax' => $tradBalance - $tradAfterTax, 'overLimit' => $o['amount'] > 7500];
        },
    ],
    'currency-converter' => [
        'name' => 'Currency Converter', 'url' => '/payments/currency-converter/',
        'summary' => 'converted amount at an exchange rate you supply, after a flat fee and a percentage markup',
        'inputs' => ['amount' => [0.01, 1000000000, 'amount to convert'], 'rate' => [0.000001, 1000000, 'exchange rate (target units per 1 source unit)'], 'fee' => [0, 20, 'markup %', 'default' => 0], 'flat' => [0, 100000, 'flat fee in source currency', 'default' => 0]],
        'run' => function (array $o): array {
            $after = max($o['amount'] - $o['flat'], 0); $gross = $after * $o['rate']; $feeAmt = $gross * $o['fee'] / 100;
            return ['gross' => $gross, 'feeAmt' => $feeAmt, 'net' => $gross - $feeAmt, 'effective' => $o['amount'] > 0 ? ($gross - $feeAmt) / $o['amount'] : 0];
        },
    ],
    'eth-gas-fee' => [
        'name' => 'Ethereum Gas Fee Calculator', 'url' => '/crypto/ethereum-gas-fee-calculator/',
        'summary' => 'Ethereum transaction fee in ETH and dollars from gas used, base fee, priority fee and ETH price you supply',
        'inputs' => ['gas' => [21000, 30000000, 'gas units used', 'integer' => true], 'basefee' => [0, 10000, 'base fee in gwei'], 'tip' => [0, 10000, 'priority fee in gwei'], 'price' => [0, 1000000, 'ETH price $']],
        'run' => function (array $o): array { $gwei = $o['gas'] * ($o['basefee'] + $o['tip']); $eth = $gwei / 1e9; return ['gwei' => $gwei, 'eth' => $eth, 'usd' => $eth * $o['price']]; },
    ],
    'ss-benefits-tax' => [
        'name' => 'Social Security Benefits Tax Calculator', 'url' => '/money-banking/social-security-benefits-tax-calculator/',
        'summary' => 'taxable part of Social Security benefits under the IRS Publication 915 base amounts',
        'inputs' => ['benefits' => [0, 1000000, 'yearly Social Security benefits $'], 'other' => [0, 100000000, 'other income $'], 'exempt' => [0, 100000000, 'tax-exempt interest $', 'default' => 0],
            'status' => [0, 0, 'filing status', 'choices' => ['single', 'joint', 'separate'], 'default' => 'single']],
        'run' => function (array $o): array {
            $t = ['single' => [25000, 34000], 'joint' => [32000, 44000], 'separate' => [0, 0]]; [$base, $second] = $t[$o['status']];
            $prov = $o['other'] + $o['exempt'] + 0.5 * $o['benefits']; $taxable = 0;
            if ($prov > $base) $taxable = $prov <= $second ? min(0.5 * ($prov - $base), 0.5 * $o['benefits']) : min(0.85 * $o['benefits'], 0.85 * ($prov - $second) + min(0.5 * $o['benefits'], 0.5 * ($second - $base)));
            return ['prov' => $prov, 'base' => $base, 'second' => $second, 'taxable' => $taxable, 'share' => $o['benefits'] > 0 ? $taxable / $o['benefits'] : 0];
        },
    ],
    'take-home-pay' => [
        'name' => 'Take-Home Pay Calculator', 'url' => '/money-banking/take-home-pay-calculator/',
        'summary' => 'estimated take-home pay after 2027 federal income tax, Social Security, Medicare and a flat state rate',
        'inputs' => ['salary' => [1000, 100000000, 'annual salary $'], 'pretax' => [0, 1000000, 'pre-tax deductions $', 'default' => 0], 'state' => [0, 15, 'flat state tax rate %', 'default' => 0],
            'periods' => [1, 52, 'pay periods per year', 'integer' => true, 'default' => 26], 'status' => [0, 0, 'filing status', 'choices' => ['single', 'joint'], 'default' => 'single']],
        'run' => function (array $o): array {
            $br = ['single' => [16600, [12800, 52025, 109125, 208325, 264550, 661375]], 'joint' => [33200, [25600, 104050, 218250, 416650, 529100, 793650]]];
            $st = $o['status'] === 'joint' ? 'joint' : 'single'; [$std, $cuts] = $br[$st]; $rates = [0.10, 0.12, 0.22, 0.24, 0.32, 0.35, 0.37];
            $taxable = max($o['salary'] - $o['pretax'] - $std, 0); $fed = 0; $prev = 0;
            foreach ($rates as $i => $r) { $top = $cuts[$i] ?? INF; if ($taxable > $prev) $fed += (min($taxable, $top) - $prev) * $r; $prev = $top; }
            $ss = min($o['salary'], 192300) * 0.062; $med = $o['salary'] * 0.0145 + max($o['salary'] - 200000, 0) * 0.009;
            $stateTax = max($o['salary'] - $o['pretax'], 0) * $o['state'] / 100; $net = $o['salary'] - $o['pretax'] - $fed - $ss - $med - $stateTax;
            return ['taxable' => $taxable, 'fed' => $fed, 'ss' => $ss, 'med' => $med, 'stateTax' => $stateTax, 'net' => $net, 'per' => $net / $o['periods'], 'eff' => $o['salary'] > 0 ? ($fed + $ss + $med + $stateTax) / $o['salary'] : 0];
        },
    ],
    'rmd' => [
        'name' => 'RMD Calculator', 'url' => '/investing/rmd-calculator/',
        'summary' => 'required minimum distribution from the IRS Uniform Lifetime Table, and the projected balance after a number of years',
        'inputs' => ['balance' => [0, 1000000000, 'prior year-end balance $'], 'age' => [72, 120, 'age this year', 'integer' => true], 'ret' => [-10, 15, 'annual return %', 'default' => 0], 'years' => [1, 30, 'years to project', 'integer' => true, 'default' => 1]],
        'run' => function (array $o): array {
            $table = [27.4, 26.5, 25.5, 24.6, 23.7, 22.9, 22.0, 21.1, 20.2, 19.4, 18.5, 17.7, 16.8, 16.0, 15.2, 14.4, 13.7, 12.9, 12.2, 11.5, 10.8, 10.1, 9.5, 8.9, 8.4, 7.8, 7.3, 6.8, 6.4, 6.0, 5.6, 5.2, 4.9, 4.6, 4.3, 4.1, 3.9, 3.7, 3.5, 3.4, 3.3, 3.1, 3.0, 2.9, 2.8, 2.7, 2.5, 2.3, 2.0];
            $balance = $o['balance']; $first = null; $total = 0; $count = 0;
            for ($i = 0; $i < $o['years'] && $o['age'] + $i <= 120; $i++) {
                $p = $table[(int) min(max($o['age'] + $i, 72), 120) - 72]; $dist = $balance / $p;
                if ($first === null) $first = ['rmd' => $dist, 'period' => $p, 'pct' => 1 / $p];
                $total += $dist; $count++; $balance = ($balance - $dist) * (1 + $o['ret'] / 100);
            }
            return ['rmd' => $first['rmd'], 'period' => $first['period'], 'pct' => $first['pct'], 'totalRmd' => $total, 'endBalance' => $balance, 'years' => $count];
        },
    ],
    'self-employment-tax' => [
        'name' => 'Self-Employment Tax Calculator', 'url' => '/money-banking/self-employment-tax-calculator/',
        'summary' => '2027 Schedule SE self-employment tax, the deductible half and Additional Medicare Tax on net self-employment earnings',
        'inputs' => ['net' => [0, 1000000000, 'net self-employment earnings $'], 'wages' => [0, 1000000000, 'W-2 wages $', 'default' => 0],
            'status' => [0, 0, 'filing status', 'choices' => ['single', 'marriedJoint', 'marriedSeparate', 'headOfHousehold'], 'default' => 'single']],
        'run' => function (array $o): array {
            $c = fn($v) => round($v * 100) / 100; $thr = ['single' => 200000, 'marriedJoint' => 250000, 'marriedSeparate' => 125000, 'headOfHousehold' => 200000];
            $subject = max(0, $o['net']) * 0.9235; $owes = $subject >= 400; $room = max(0, 192300 - $o['wages']);
            $socialBase = $owes ? min($subject, $room) : 0; $ss = $c($socialBase * 0.124); $med = $owes ? $c($subject * 0.029) : 0;
            $threshold = max(0, $thr[$o['status']] - $o['wages']); $addBase = $owes ? max(0, $subject - $threshold) : 0; $add = $c($addBase * 0.009); $seTax = $ss + $med;
            return ['subject' => $subject, 'owes' => $owes, 'room' => $room, 'socialBase' => $socialBase, 'socialSecurity' => $ss, 'medicare' => $med, 'additionalBase' => $addBase, 'additional' => $add,
                'threshold' => $threshold, 'seTax' => $seTax, 'deductible' => $seTax / 2, 'effective' => $o['net'] > 0 ? $seTax / $o['net'] : 0, 'wageBaseReached' => $owes && $subject > $room];
        },
    ],
    'tax-1099' => [
        'name' => '1099 Tax Calculator', 'url' => '/money-banking/1099-tax-calculator/',
        'summary' => '2027 federal income tax and self-employment tax to set aside on 1099 income, with a flat state rate',
        'inputs' => ['income' => [0, 1000000000, '1099 income $'], 'expenses' => [0, 1000000000, 'business expenses $', 'default' => 0], 'wages' => [0, 1000000000, 'W-2 wages $', 'default' => 0], 'stateRate' => [0, 20, 'flat state tax rate %', 'default' => 0],
            'status' => [0, 0, 'filing status', 'choices' => ['single', 'marriedJoint', 'marriedSeparate', 'headOfHousehold'], 'default' => 'single']],
        'rule' => fn(array $o) => $o['expenses'] > $o['income'] ? 'expenses must not exceed 1099 income' : '',
        'run' => function (array $o): array {
            $rules = ['single' => [[12800, 52025, 109125, 208325, 264550, 661375], 16600, 200000], 'marriedJoint' => [[25600, 104050, 218250, 416650, 529100, 793650], 33200, 250000],
                'marriedSeparate' => [[12800, 52025, 109125, 208325, 264550, 396825], 16600, 125000], 'headOfHousehold' => [[18250, 69650, 109100, 208300, 264550, 661350], 24925, 200000]];
            [$br, $ded, $addThr] = $rules[$o['status']]; $rates = [0.10, 0.12, 0.22, 0.24, 0.32, 0.35, 0.37];
            $itax = function ($t) use ($br, $rates) { $lower = 0; $tax = 0; foreach ($rates as $i => $r) { $upper = $br[$i] ?? INF; $tax += max(0, min($t, $upper) - $lower) * $r; $lower = $upper; } return $tax; };
            $c = fn($v) => round($v * 100) / 100;
            $net = max(0, $o['income'] - $o['expenses']); $subject = $net * 0.9235; $owes = $subject >= 400; $room = max(0, 192300 - $o['wages']);
            $ss = $owes ? $c(min($subject, $room) * 0.124) : 0; $med = $owes ? $c($subject * 0.029) : 0; $add = $owes ? $c(max(0, $subject - max(0, $addThr - $o['wages'])) * 0.009) : 0; $seTax = $ss + $med;
            $half = $seTax / 2; $before = max(0, $o['wages'] - $ded); $after = max(0, $o['wages'] + $net - $half - $ded); $inc = $itax($after) - $itax($before);
            $federal = $seTax + $add + $inc; $state = $net * $o['stateRate'] / 100; $total = $federal + $state;
            $mi = null; foreach ($br as $i => $edge) if ($after <= $edge) { $mi = $i; break; }
            return ['net' => $net, 'seTax' => $seTax, 'additional' => $add, 'half' => $half, 'taxableBefore' => $before, 'taxableAfter' => $after, 'incomeTaxIncrease' => $inc, 'federal' => $federal,
                'state' => $state, 'total' => $total, 'setAside' => $net > 0 ? $total / $net : 0, 'afterTax' => $net - $total, 'quarterly' => $total / 4, 'marginal' => $rates[$mi ?? count($rates) - 1]];
        },
    ],
    'withdrawal-tax' => [
        'name' => '401(k) Withdrawal Tax Calculator', 'url' => '/investing/401k-withdrawal-tax-calculator/',
        'summary' => '2027 federal income tax, 10% early-withdrawal penalty and state tax on a 401(k) or IRA withdrawal',
        'inputs' => ['income' => [0, 100000000, 'other taxable income $', 'default' => 0], 'amount' => [0.01, 100000000, 'withdrawal amount $'], 'age' => [18, 120, 'age at withdrawal'], 'stateRate' => [0, 20, 'flat state tax rate %', 'default' => 0],
            'exception' => [0, 0, 'true if a penalty exception applies', 'choices' => [true, false], 'default' => false],
            'status' => [0, 0, 'filing status', 'choices' => ['single', 'marriedJoint', 'marriedSeparate', 'headOfHousehold'], 'default' => 'single']],
        'run' => function (array $o): array {
            $br = ['single' => [12800, 52025, 109125, 208325, 264550, 661375], 'marriedJoint' => [25600, 104050, 218250, 416650, 529100, 793650], 'marriedSeparate' => [12800, 52025, 109125, 208325, 264550, 396825], 'headOfHousehold' => [18250, 69650, 109100, 208300, 264550, 661350]][$o['status']];
            $rates = [0.10, 0.12, 0.22, 0.24, 0.32, 0.35, 0.37];
            $bands = function ($inc) use ($br, $rates) { $out = []; $lower = 0; foreach ($rates as $i => $r) { $upper = $br[$i] ?? INF; $out[] = max(0, min($inc, $upper) - $lower); $lower = $upper; } return $out; };
            $tax = fn($inc) => array_sum(array_map(fn($a, $r) => $a * $r, $bands($inc), $rates));
            $before = $bands($o['income']); $after = $bands($o['income'] + $o['amount']); $marginal = $rates[0];
            foreach ($after as $i => $a) if ($a - $before[$i] > 0.004) $marginal = $rates[$i];
            $federal = $tax($o['income'] + $o['amount']) - $tax($o['income']); $early = $o['age'] < 59.5;
            $penalty = $early && !$o['exception'] ? $o['amount'] * 0.10 : 0; $state = $o['amount'] * $o['stateRate'] / 100; $total = $federal + $penalty + $state;
            return ['federal' => $federal, 'penalty' => $penalty, 'state' => $state, 'total' => $total, 'early' => $early, 'net' => $o['amount'] - $total,
                'effective' => $o['amount'] > 0 ? $total / $o['amount'] : 0, 'withholding' => $o['amount'] * 0.20, 'marginal' => $marginal];
        },
    ],
    'capital-gains' => [
        'name' => 'Capital Gains Tax Calculator', 'url' => '/investing/capital-gains-tax-calculator/',
        'summary' => '2027 federal tax on a stock or asset sale, using long-term 0/15/20% rates or ordinary rates for short-term gains',
        'inputs' => ['income' => [0, 1000000000, 'ordinary taxable income $'], 'basis' => [0, 1000000000, 'cost basis $'], 'proceeds' => [0, 1000000000, 'sale proceeds $'], 'fees' => [0, 100000000, 'selling fees $', 'default' => 0],
            'dividends' => [0, 1000000000, 'qualified dividends $', 'default' => 0], 'holding' => [0, 0, 'held long-term (over a year) or short-term', 'choices' => ['long', 'short'], 'default' => 'long'],
            'status' => [0, 0, 'filing status', 'choices' => ['single', 'marriedJoint', 'marriedSeparate', 'headOfHousehold'], 'default' => 'single']],
        'run' => function (array $o): array {
            $rules = ['single' => [[12800, 52025, 109125, 208325, 264550, 661375], [51050, 563200], 200000], 'marriedJoint' => [[25600, 104050, 218250, 416650, 529100, 793650], [102100, 633600], 250000],
                'marriedSeparate' => [[12800, 52025, 109125, 208325, 264550, 396825], [51050, 316800], 125000], 'headOfHousehold' => [[18250, 69650, 109100, 208300, 264550, 661350], [68350, 598400], 200000]];
            [$br, [$zeroTop, $fifteenTop], $niit] = $rules[$o['status']]; $rates = [0.10, 0.12, 0.22, 0.24, 0.32, 0.35, 0.37];
            $ord = function ($inc) use ($br, $rates) { $out = []; $lower = 0; foreach ($rates as $i => $r) { $upper = $br[$i] ?? INF; $out[] = [$r, max(0, min($inc, $upper) - $lower)]; $lower = $upper; } return $out; };
            $cap = function ($ordinary, $pref) use ($zeroTop, $fifteenTop) { $top = $ordinary + $pref; $z = max(0, min($top, $zeroTop) - $ordinary); $f = max(0, min($top, $fifteenTop) - max($ordinary, $zeroTop)); return [[0, $z], [0.15, $f], [0.20, max(0, $pref - $z - $f)]]; };
            $sum = fn($list) => array_sum(array_map(fn($b) => $b[0] * $b[1], $list));
            $total = fn($ordinary, $pref) => $sum($ord($ordinary)) + $sum($cap($ordinary, $pref));
            $gain = $o['proceeds'] - $o['basis'] - $o['fees']; $taxable = max(0, $gain); $long = $o['holding'] === 'long';
            $base = $total($o['income'], $o['dividends']); $with = $long ? $total($o['income'], $o['dividends'] + $taxable) : $total($o['income'] + $taxable, $o['dividends']); $tax = $with - $base;
            [$b4, $af] = $long ? [$cap($o['income'], $o['dividends']), $cap($o['income'], $o['dividends'] + $taxable)] : [$ord($o['income']), $ord($o['income'] + $taxable)];
            $bandTax = 0; foreach ($af as $i => $band) { $amt = $band[1] - $b4[$i][1]; if ($amt > 0.004) $bandTax += $amt * $band[0]; }
            $shift = $tax - $bandTax;
            return ['gain' => $gain, 'taxable' => $taxable, 'longTerm' => $long, 'tax' => $tax, 'base' => $base, 'withGain' => $with, 'preferentialShift' => abs($shift) < 0.005 ? 0 : $shift,
                'effective' => $taxable > 0 ? $tax / $taxable : 0, 'afterTax' => $o['proceeds'] - $o['fees'] - $tax, 'niitPossible' => $o['income'] + $o['dividends'] + $taxable > $niit];
        },
    ],
    'inflation' => [
        'name' => 'Inflation Calculator', 'url' => '/money-banking/inflation-calculator/',
        'summary' => 'value of a dollar amount between two dates using the BLS CPI-U series from 1913 (month 0 means the annual average)',
        'inputs' => ['amount' => [0.01, 1000000000, 'amount $'], 'startYear' => [1913, 2100, 'start year', 'integer' => true], 'startMonth' => [0, 12, 'start month 1 to 12, or 0 for the annual average', 'integer' => true, 'default' => 0],
            'endYear' => [1913, 2100, 'end year', 'integer' => true], 'endMonth' => [0, 12, 'end month 1 to 12, or 0 for the annual average', 'integer' => true, 'default' => 0]],
        'rule' => function (array $o): string {
            $cpi = mcp_cpi(); $last = $cpi['last'];
            foreach (['start', 'end'] as $k) {
                $y = (int) $o[$k . 'Year']; $m = (int) $o[$k . 'Month'];
                if ($y > $last[0]) return "{$k}Year must be from 1913 to {$last[0]}";
                if ($m && $y === $last[0] && $m > $last[1]) return "the latest published month is $last[1]/$last[0]";
                if ($m && $cpi['monthly'][($y - 1913) * 12 + $m - 1] === null) return 'BLS did not publish an index for that month';
            }
            return '';
        },
        'run' => function (array $o): array {
            $cpi = mcp_cpi();
            $at = fn($y, $m) => $m ? $cpi['monthly'][((int) $y - 1913) * 12 + (int) $m - 1] : $cpi['annual'][(int) $y];
            $s = $at($o['startYear'], $o['startMonth']); $e = $at($o['endYear'], $o['endMonth']); $ratio = $e / $s;
            $years = (($o['endYear'] - $o['startYear']) * 12 + (($o['endMonth'] ?: 6.5) - ($o['startMonth'] ?: 6.5))) / 12;
            return ['startCpi' => $s, 'endCpi' => $e, 'value' => $o['amount'] * $ratio, 'cumulative' => $ratio - 1, 'purchasingPower' => $s / $e - 1,
                'averageAnnual' => $years > 0 ? $ratio ** (1 / $years) - 1 : 0, 'years' => $years];
        },
    ],
];
