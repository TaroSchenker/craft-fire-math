<?php

declare(strict_types=1);

namespace ungrindfi\firemath;

use Craft;
use craft\base\Plugin as BasePlugin;
use craft\web\twig\variables\CraftVariable;
use ungrindfi\firemath\services\FireMathService;
use ungrindfi\firemath\twig\FireMathTwigExtension;
use ungrindfi\firemath\variables\FireMathVariable;
use yii\base\Event;

/**
 * Offline Coast FIRE, Barista FIRE, and Safe Withdrawal Rate (SWR) Twig plugin
 * for Craft CMS 4 & 5.
 *
 * Educational mathematical modelling only — not personalized financial,
 * investment, or tax advice.
 */
class Plugin extends BasePlugin
{
    public string $schemaVersion = '1.0.0';
    public bool $hasCpSettings = false;
    public bool $hasCpSection = false;

    public static function config(): array
    {
        return [
            'components' => [
                'fireMath' => FireMathService::class,
            ],
        ];
    }

    public function init(): void
    {
        parent::init();

        Event::on(
            CraftVariable::class,
            CraftVariable::EVENT_INIT,
            static function (Event $event): void {
                /** @var CraftVariable $variable */
                $variable = $event->sender;
                $variable->set('fireMath', FireMathVariable::class);
            }
        );

        if (Craft::$app->getRequest()->getIsSiteRequest()) {
            Craft::$app->getView()->registerTwigExtension(new FireMathTwigExtension());
        }
    }

    public function getFireMath(): FireMathService
    {
        /** @var FireMathService $service */
        $service = $this->get('fireMath');
        return $service;
    }
}
