<?php
// Fin Loom calculators for the MCP server. Each is a line-for-line port of the browser engine in
// src/scripts/calc-<id>.js, with the same input limits; tests/mcp-server.test.mjs checks that both
// give the same numbers. Inputs: [min, max] plus optional flags.
declare(strict_types=1);

$pmt = fn(float $b, float $rate, float $n): float => ($i = $rate / 1200) === 0.0 ? $b / $n : $b * $i / (1 - (1 + $i) ** -$n);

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
];
