<?php

declare(strict_types=1);

namespace ungrindfi\firemath\variables;

use ungrindfi\firemath\Plugin;
use Twig\Markup;

class FireMathVariable
{
    public function coast(
        float $currentAge = 30.0,
        float $retirementAge = 65.0,
        float $currentSavings = 100000.0,
        float $annualSpend = 50000.0,
        float $annualReturnPercent = 5.0,
        float $withdrawalRatePercent = 4.0,
        float $monthlyContribution = 500.0
    ): array {
        return Plugin::getInstance()->getFireMath()->coastFire(
            $currentAge,
            $retirementAge,
            $currentSavings,
            $annualSpend,
            $annualReturnPercent,
            $withdrawalRatePercent,
            $monthlyContribution
        );
    }

    public function barista(
        float $annualExpenses = 50000.0,
        float $partTimeIncome = 20000.0,
        float $annualHealthcareCost = 0.0,
        float $withdrawalRatePercent = 4.0
    ): array {
        return Plugin::getInstance()->getFireMath()->baristaFire(
            $annualExpenses,
            $partTimeIncome,
            $annualHealthcareCost,
            $withdrawalRatePercent
        );
    }

    public function realReturn(float $nominalReturnPercent, float $inflationPercent = 3.0): float
    {
        return Plugin::getInstance()->getFireMath()->realReturnRate($nominalReturnPercent, $inflationPercent);
    }

    public function swrTable(
        float $portfolioValue = 1000000.0,
        array $rates = [3.0, 3.5, 4.0, 4.5, 5.0],
        float $nominalReturnPercent = 8.0,
        float $inflationPercent = 3.0,
        int $years = 30
    ): array {
        return Plugin::getInstance()->getFireMath()->swrStressTable(
            $portfolioValue,
            $rates,
            $nominalReturnPercent,
            $inflationPercent,
            $years
        );
    }

    public function renderWidget(array $defaults = []): Markup
    {
        return new Markup(
            Plugin::getInstance()->getFireMath()->renderWidget($defaults),
            'UTF-8'
        );
    }
}
