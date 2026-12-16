<?php

declare(strict_types=1);

namespace ungrindfi\firemath\services;

use InvalidArgumentException;

/**
 * 100% offline closed-form Coast FIRE, Barista FIRE, Fisher real return,
 * and deterministic SWR stress-test service for Craft CMS 4 & 5.
 *
 * Zero external network calls, zero live feeds, zero frontend credit links.
 * Educational mathematical modelling only — not personalized financial,
 * investment, or tax advice.
 */
class FireMathService
{
    public const DISCLAIMER = 'Educational mathematical modelling only — not personalized financial, investment, or tax advice.';
    public const MAX_MONEY = 1000000000.0;
    public const MAX_HORIZON_YEARS = 80;

    private function checkRange(string $name, float $value, float $low, float $high): float
    {
        if (!is_finite($value) || $value < $low || $value > $high) {
            throw new InvalidArgumentException(sprintf('%s must be finite and between %s and %s.', $name, $low, $high));
        }
        return $value;
    }

    public function realReturnRate(float $nominalReturnPercent, float $inflationPercent = 3.0): float
    {
        $nom = $this->checkRange('nominalReturnPercent', $nominalReturnPercent, -20.0, 30.0);
        $inf = $this->checkRange('inflationPercent', $inflationPercent, -5.0, 20.0);
        return round((((1.0 + $nom / 100.0) / (1.0 + $inf / 100.0)) - 1.0) * 100.0, 4);
    }

    public function fireNumber(float $annualSpend, float $withdrawalRatePercent = 4.0): float
    {
        $spend = $this->checkRange('annualSpend', $annualSpend, 0.0, self::MAX_MONEY);
        $swr = $this->checkRange('withdrawalRatePercent', $withdrawalRatePercent, 0.5, 20.0);
        return round($spend * (100.0 / $swr), 2);
    }

    public function fireTier(float $annualSpend): string
    {
        $spend = $this->checkRange('annualSpend', $annualSpend, 0.0, self::MAX_MONEY);
        if ($spend < 40000.0) {
            return 'Lean FIRE';
        }
        if ($spend < 60000.0) {
            return 'Regular FIRE';
        }
        if ($spend < 100000.0) {
            return 'Chubby FIRE';
        }
        if ($spend < 200000.0) {
            return 'Fat FIRE';
        }
        return 'Obese FIRE';
    }

    /**
     * @return array<string, mixed>
     */
    public function coastFire(
        float $currentAge = 30.0,
        float $retirementAge = 65.0,
        float $currentSavings = 100000.0,
        float $annualSpend = 50000.0,
        float $annualReturnPercent = 5.0,
        float $withdrawalRatePercent = 4.0,
        float $monthlyContribution = 500.0
    ): array {
        $cAge = $this->checkRange('currentAge', $currentAge, 0.0, 100.0);
        $rAge = $this->checkRange('retirementAge', $retirementAge, $cAge, 100.0);
        $years = $rAge - $cAge;
        if ($years > self::MAX_HORIZON_YEARS) {
            throw new InvalidArgumentException('Horizon must be <= 80 years.');
        }

        $savings = $this->checkRange('currentSavings', $currentSavings, 0.0, self::MAX_MONEY);
        $spend = $this->checkRange('annualSpend', $annualSpend, 0.0, self::MAX_MONEY);
        $ret = $this->checkRange('annualReturnPercent', $annualReturnPercent, -20.0, 30.0);
        $swr = $this->checkRange('withdrawalRatePercent', $withdrawalRatePercent, 0.5, 20.0);
        $monthly = $this->checkRange('monthlyContribution', $monthlyContribution, 0.0, self::MAX_MONEY);

        $fiTarget = $spend * (100.0 / $swr);
        $growthFactor = pow(1.0 + $ret / 100.0, $years);
        $coastTarget = $fiTarget / $growthFactor;
        $projectedCoast = $savings * $growthFactor;
        $isCoast = $projectedCoast >= ($fiTarget - 1e-9);
        $coastGap = max(0.0, $coastTarget - $savings);
        $shortfall = max(0.0, $fiTarget - $projectedCoast);

        $mRate = pow(1.0 + $ret / 100.0, 1.0 / 12.0) - 1.0;
        $totalMonths = $years * 12.0;

        if ($shortfall <= 0.0 || $years <= 0.0) {
            $reqMonthly = 0.0;
        } elseif (abs($mRate) < 1e-12) {
            $reqMonthly = $shortfall / $totalMonths;
        } else {
            $reqMonthly = ($shortfall * $mRate) / (pow(1.0 + $mRate, $totalMonths) - 1.0);
        }

        if ($years <= 0.0) {
            $projContrib = $savings;
        } elseif (abs($mRate) < 1e-12) {
            $projContrib = $savings + ($monthly * $totalMonths);
        } else {
            $mGrowth = pow(1.0 + $mRate, $totalMonths);
            $projContrib = ($savings * $mGrowth) + ($monthly * (($mGrowth - 1.0) / $mRate));
        }

        return [
            'currentAge' => $cAge,
            'retirementAge' => $rAge,
            'yearsToRetirement' => $years,
            'currentSavings' => round($savings, 2),
            'annualSpend' => round($spend, 2),
            'annualReturnPercent' => $ret,
            'withdrawalRatePercent' => $swr,
            'monthlyContribution' => round($monthly, 2),
            'fiNumber' => round($fiTarget, 2),
            'coastFireNumber' => round($coastTarget, 2),
            'projectedCoastValue' => round($projectedCoast, 2),
            'projectedWithContributions' => round($projContrib, 2),
            'isCoastFire' => $isCoast,
            'coastGapToday' => round($coastGap, 2),
            'shortfallAtRetirement' => round($shortfall, 2),
            'requiredMonthlyContribution' => round($reqMonthly, 2),
            'fireTier' => $this->fireTier($spend),
            'disclaimer' => self::DISCLAIMER,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function baristaFire(
        float $annualExpenses = 50000.0,
        float $partTimeIncome = 20000.0,
        float $annualHealthcareCost = 0.0,
        float $withdrawalRatePercent = 4.0
    ): array {
        $expenses = $this->checkRange('annualExpenses', $annualExpenses, 0.0, self::MAX_MONEY);
        $ptIncome = $this->checkRange('partTimeIncome', $partTimeIncome, 0.0, self::MAX_MONEY);
        $healthcare = $this->checkRange('annualHealthcareCost', $annualHealthcareCost, 0.0, self::MAX_MONEY);
        $swr = $this->checkRange('withdrawalRatePercent', $withdrawalRatePercent, 0.5, 20.0);

        $totalExpenses = $expenses + $healthcare;
        $gap = max(0.0, $totalExpenses - $ptIncome);
        $multiple = 100.0 / $swr;
        $baristaTarget = $gap * $multiple;
        $fullTarget = $totalExpenses * $multiple;
        $reduction = $fullTarget - $baristaTarget;

        return [
            'totalExpenses' => round($totalExpenses, 2),
            'annualGap' => round($gap, 2),
            'baristaFireNumber' => round($baristaTarget, 2),
            'fullFireNumber' => round($fullTarget, 2),
            'portfolioReduction' => round($reduction, 2),
            'percentReduction' => $fullTarget > 0.0 ? round(($reduction / $fullTarget) * 100.0, 2) : 0.0,
            'disclaimer' => self::DISCLAIMER,
        ];
    }

    /**
     * @param float[] $rates
     * @return array<int, array<string, mixed>>
     */
    public function swrStressTable(
        float $portfolioValue = 1000000.0,
        array $rates = [3.0, 3.5, 4.0, 4.5, 5.0],
        float $nominalReturnPercent = 8.0,
        float $inflationPercent = 3.0,
        int $years = 30
    ): array {
        $pv = $this->checkRange('portfolioValue', $portfolioValue, 0.0, self::MAX_MONEY);
        $nom = $this->checkRange('nominalReturnPercent', $nominalReturnPercent, -20.0, 30.0);
        $inf = $this->checkRange('inflationPercent', $inflationPercent, -5.0, 20.0);
        if ($years < 1 || $years > self::MAX_HORIZON_YEARS) {
            throw new InvalidArgumentException('years must be between 1 and 80.');
        }

        $rows = [];
        foreach (array_slice($rates, 0, 25) as $rate) {
            $swr = $this->checkRange('rate', (float)$rate, 0.5, 20.0);
            $base = $this->simulateSwr($pv, $swr, $nom, $inf, $years, null, 0);
            $shock = $this->simulateSwr($pv, $swr, $nom, $inf, $years, -15.0, 2);
            $rows[] = [
                'withdrawalRatePercent' => $swr,
                'initialAnnualWithdrawal' => round($pv * ($swr / 100.0), 2),
                'baselineYearsLasted' => $base['yearsLasted'],
                'baselineEndingBalance' => $base['endingBalance'],
                'baselineSurvived' => $base['survived'],
                'shockYearsLasted' => $shock['yearsLasted'],
                'shockEndingBalance' => $shock['endingBalance'],
                'shockSurvived' => $shock['survived'],
            ];
        }
        return $rows;
    }

    /**
     * @return array{yearsLasted: int, survived: bool, endingBalance: float}
     */
    private function simulateSwr(
        float $pv,
        float $swr,
        float $nom,
        float $inf,
        int $years,
        ?float $shockReturn,
        int $shockYears
    ): array {
        $balance = $pv;
        $withdrawal = $pv * ($swr / 100.0);
        $lasted = $years;
        $survived = true;

        for ($yr = 1; $yr <= $years; $yr++) {
            $wd = min($withdrawal, $balance);
            $balance -= $wd;
            $activeRate = ($shockReturn !== null && $yr <= $shockYears) ? $shockReturn : $nom;
            $balance += $balance * ($activeRate / 100.0);
            if ($balance <= 0.0) {
                $lasted = $yr;
                $survived = false;
                $balance = 0.0;
                break;
            }
            $withdrawal *= (1.0 + $inf / 100.0);
        }

        return [
            'yearsLasted' => $lasted,
            'survived' => $survived,
            'endingBalance' => round(max(0.0, $balance), 2),
        ];
    }

    /**
     * Render a self-contained, interactive, zero-credit-link HTML calculator widget.
     * Contains ZERO <a> tags and ZERO http:// or https:// URLs.
     *
     * @param array<string, mixed> $defaults
     */
    public function renderWidget(array $defaults = []): string
    {
        $age = (int)($defaults['currentAge'] ?? 30);
        $retire = (int)($defaults['retirementAge'] ?? 65);
        $savings = (float)($defaults['currentSavings'] ?? 100000);
        $spend = (float)($defaults['annualSpend'] ?? 50000);
        $ret = (float)($defaults['annualReturnPercent'] ?? 5.0);
        $swr = (float)($defaults['withdrawalRatePercent'] ?? 4.0);
        $ptIncome = (float)($defaults['partTimeIncome'] ?? 20000);

        $coast = $this->coastFire((float)$age, (float)$retire, $savings, $spend, $ret, $swr, 500.0);
        $barista = $this->baristaFire($spend, $ptIncome, 0.0, $swr);
        $swrRows = $this->swrStressTable(1000000.0, [3.0, 3.5, 4.0, 4.5, 5.0], 8.0, 3.0, 30);
        $uid = 'ufm-' . substr(md5(json_encode([$age, $retire, $savings, $spend]) ?: 'ufm'), 0, 8);

        $rowsHtml = '';
        foreach ($swrRows as $r) {
            $shockLabel = $r['shockSurvived']
                ? '$' . number_format((float)$r['shockEndingBalance'], 0)
                : 'Depleted Yr ' . (int)$r['shockYearsLasted'];
            $shockClass = $r['shockSurvived'] ? 'ufm-ok' : 'ufm-warn';
            $rowsHtml .= sprintf(
                '<tr><td>%.1f%%</td><td>$%s</td><td class="ufm-ok">$%s</td><td class="%s">%s</td></tr>',
                $r['withdrawalRatePercent'],
                number_format((float)$r['initialAnnualWithdrawal'], 0),
                number_format((float)$r['baselineEndingBalance'], 0),
                $shockClass,
                htmlspecialchars($shockLabel, ENT_QUOTES, 'UTF-8')
            );
        }

        $disclaimer = htmlspecialchars(self::DISCLAIMER, ENT_QUOTES, 'UTF-8');
        $statusText = $coast['isCoastFire'] ? 'Coast FIRE Reached' : 'Building Toward Coast FIRE';
        $coastFmt = '$' . number_format((float)$coast['coastFireNumber'], 2);
        $fiFmt = '$' . number_format((float)$coast['fiNumber'], 2);
        $projFmt = '$' . number_format((float)$coast['projectedCoastValue'], 2);
        $reqFmt = '$' . number_format((float)$coast['requiredMonthlyContribution'], 2);
        $baristaFmt = '$' . number_format((float)$barista['baristaFireNumber'], 2);

        return <<<HTML
<section class="ufm-widget" id="{$uid}" aria-label="Coast FIRE and SWR Calculator">
  <style>
    #{$uid}{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;background:#FBFAF7;color:#3A352B;border:1px solid #E5DFD2;border-radius:14px;padding:22px 24px;max-width:780px;box-sizing:border-box}
    #{$uid} *{box-sizing:border-box}
    #{$uid} .ufm-head{display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #E5DFD2;padding-bottom:12px;margin-bottom:16px}
    #{$uid} h2{margin:0;font-size:20px;color:#1C1A14}
    #{$uid} .ufm-badge{background:#E8F7F0;color:#0B5C46;border:1px solid #0B5C46;border-radius:999px;padding:4px 10px;font-size:12px;font-weight:700}
    #{$uid} .ufm-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-bottom:16px}
    #{$uid} label{display:flex;flex-direction:column;gap:4px;font-size:12px;font-weight:600;color:#6B6353}
    #{$uid} input{padding:7px 9px;border:1px solid #D4CCBA;border-radius:7px;background:#FFF;color:#1C1A14;font-size:14px;font-weight:600}
    #{$uid} .ufm-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:16px}
    #{$uid} .ufm-kpi{background:#FFF;border:1px solid #E5DFD2;border-radius:10px;padding:11px 12px}
    #{$uid} .ufm-kpi.ufm-primary{background:#0B5C46;border-color:#084333;color:#FFF}
    #{$uid} .ufm-kpi small{display:block;font-size:11px;text-transform:uppercase;color:#6B6353;font-weight:700}
    #{$uid} .ufm-kpi.ufm-primary small{color:#D1FAE5}
    #{$uid} .ufm-kpi strong{display:block;font-size:17px;margin-top:4px;color:#1C1A14;font-variant-numeric:tabular-nums}
    #{$uid} .ufm-kpi.ufm-primary strong{color:#FFF}
    #{$uid} .ufm-table{width:100%;border-collapse:collapse;background:#FFF;border:1px solid #E5DFD2;border-radius:8px;overflow:hidden;font-size:13px;font-variant-numeric:tabular-nums}
    #{$uid} .ufm-table th,#{$uid} .ufm-table td{padding:7px 10px;border-bottom:1px solid #F0ECE3;text-align:right}
    #{$uid} .ufm-table th:first-child,#{$uid} .ufm-table td:first-child{text-align:left}
    #{$uid} .ufm-table th{background:#F5F2EC;color:#1C1A14}
    #{$uid} .ufm-ok{color:#0B5C46;font-weight:700}
    #{$uid} .ufm-warn{color:#991B1B;font-weight:700}
    #{$uid} .ufm-note{margin:14px 0 0;font-size:11.5px;color:#6B6353}
  </style>
  <div class="ufm-head">
    <h2>Coast FIRE, Barista FIRE &amp; SWR Stress-Test Widget</h2>
    <span class="ufm-badge" data-ufm-status>{$statusText}</span>
  </div>
  <div class="ufm-grid">
    <label>Current Age<input type="number" data-ufm="age" value="{$age}" min="18" max="90"></label>
    <label>Retirement Age<input type="number" data-ufm="retire" value="{$retire}" min="19" max="100"></label>
    <label>Current Savings ($)<input type="number" data-ufm="savings" value="{$savings}" min="0" step="5000"></label>
    <label>Annual Spend ($)<input type="number" data-ufm="spend" value="{$spend}" min="1000" step="1000"></label>
    <label>Real Return (%)<input type="number" data-ufm="ret" value="{$ret}" min="-20" max="30" step="0.5"></label>
    <label>SWR (%)<input type="number" data-ufm="swr" value="{$swr}" min="0.5" max="20" step="0.25"></label>
  </div>
  <div class="ufm-kpis">
    <div class="ufm-kpi ufm-primary"><small>Coast FIRE Today</small><strong data-ufm-out="coast">{$coastFmt}</strong></div>
    <div class="ufm-kpi"><small>FI Target</small><strong data-ufm-out="fi">{$fiFmt}</strong></div>
    <div class="ufm-kpi"><small>Projected Coast</small><strong data-ufm-out="proj">{$projFmt}</strong></div>
    <div class="ufm-kpi"><small>Req. Monthly</small><strong data-ufm-out="monthly">{$reqFmt}</strong></div>
  </div>
  <p style="margin:0 0 8px;font-size:12.5px;color:#3A352B"><strong>Barista FIRE ($20k/yr part-time):</strong> <span data-ufm-out="barista">{$baristaFmt}</span> · <strong>30-Year SWR Stress Test ($1M, 8% nominal, 3% inflation, -15% Yrs 1-2 shock):</strong></p>
  <table class="ufm-table">
    <thead><tr><th>SWR</th><th>Year-1 Annual</th><th>Baseline Yr-30</th><th>Early -15% Shock</th></tr></thead>
    <tbody>{$rowsHtml}</tbody>
  </table>
  <p class="ufm-note">{$disclaimer}</p>
  <script>
  (function(){
    var root=document.getElementById("{$uid}");
    if(!root)return;
    function fmt(v){return "$"+Number(v).toLocaleString("en-US",{minimumFractionDigits:2,maximumFractionDigits:2});}
    function recalc(){
      var age=Math.min(90,Math.max(18,Number(root.querySelector('[data-ufm="age"]').value)||30));
      var retire=Math.min(100,Math.max(age,Number(root.querySelector('[data-ufm="retire"]').value)||65));
      var savings=Math.max(0,Number(root.querySelector('[data-ufm="savings"]').value)||0);
      var spend=Math.max(0,Number(root.querySelector('[data-ufm="spend"]').value)||50000);
      var ret=Math.min(30,Math.max(-20,Number(root.querySelector('[data-ufm="ret"]').value)||5));
      var swr=Math.min(20,Math.max(0.5,Number(root.querySelector('[data-ufm="swr"]').value)||4));
      var yrs=Math.min(80,Math.max(0,retire-age));
      var fi=spend*(100/swr);
      var gf=Math.pow(1+ret/100,yrs);
      var coast=fi/gf;
      var proj=savings*gf;
      var sf=Math.max(0,fi-proj);
      var mr=Math.pow(1+ret/100,1/12)-1;
      var req=(sf<=0||yrs<=0)?0:(Math.abs(mr)<1e-12?sf/(yrs*12):(sf*mr)/(Math.pow(1+mr,yrs*12)-1));
      var barista=Math.max(0,spend-20000)*(100/swr);
      root.querySelector('[data-ufm-out="coast"]').textContent=fmt(coast);
      root.querySelector('[data-ufm-out="fi"]').textContent=fmt(fi);
      root.querySelector('[data-ufm-out="proj"]').textContent=fmt(proj);
      root.querySelector('[data-ufm-out="monthly"]').textContent=fmt(req);
      root.querySelector('[data-ufm-out="barista"]').textContent=fmt(barista);
      root.querySelector('[data-ufm-status]').textContent=(proj>=fi-1e-9)?"Coast FIRE Reached":"Building Toward Coast FIRE";
    }
    root.querySelectorAll('input[data-ufm]').forEach(function(el){el.addEventListener('input',recalc);});
  })();
  </script>
</section>
HTML;
    }
}
