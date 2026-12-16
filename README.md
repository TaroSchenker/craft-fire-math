# UngrindFi Coast FIRE & SWR Calculator for Craft CMS

Offline, zero-network **Coast FIRE**, **Barista FIRE**, **Fisher real return**, and **30-year Safe Withdrawal Rate (SWR)** Twig variable and interactive widget plugin for Craft CMS 4 & 5.

Published by [UngrindFi](https://ungrindfi.com/) ([methodology](https://ungrindfi.com/methodology)).

> **Disclaimer:** Educational mathematical modelling only — not personalized financial, investment, or tax advice. Zero live stock/ETF/CPI feeds, zero external CDNs, and zero unsolicited frontend credit links (`0 <a>` tags / `0 http(s)://` in rendered frontend widgets).

## Requirements

- Craft CMS `^4.0 || ^5.0`
- PHP `>= 8.0.2`

## Installation

```bash
composer require ungrindfi/craft-fire-math
php craft plugin/install ungrindfi-fire-math
```

## Twig Usage

```twig
{# Render the interactive zero-credit-link calculator widget #}
{{ craft.fireMath.renderWidget({
  currentAge: 30,
  retirementAge: 65,
  currentSavings: 100000,
  annualSpend: 50000,
  annualReturnPercent: 5,
  withdrawalRatePercent: 4
}) }}

{# Or compute values directly in Twig templates #}
{% set coast = craft.fireMath.coast(30, 65, 100000, 50000, 5, 4, 500) %}
<p>Coast FIRE Number Today: ${{ coast.coastFireNumber|number_format(2) }}</p>
<p>Required Monthly Contribution: ${{ coast.requiredMonthlyContribution|number_format(2) }}</p>
```

## License

MIT — see [LICENSE](LICENSE).
