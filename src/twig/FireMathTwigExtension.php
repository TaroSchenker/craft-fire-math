<?php

declare(strict_types=1);

namespace ungrindfi\firemath\twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;
use ungrindfi\firemath\Plugin;

class FireMathTwigExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('fire_coast', static function (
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
            }),
            new TwigFunction('fire_barista', static function (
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
            }),
            new TwigFunction('fire_real_return', static function (
                float $nominalReturnPercent,
                float $inflationPercent = 3.0
            ): float {
                return Plugin::getInstance()->getFireMath()->realReturnRate($nominalReturnPercent, $inflationPercent);
            }),
            new TwigFunction('fire_swr_table', static function (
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
            }),
            new TwigFunction('fire_widget', static function (array $defaults = []): string {
                return Plugin::getInstance()->getFireMath()->renderWidget($defaults);
            }, ['is_safe' => ['html']]),
        ];
    }
}
