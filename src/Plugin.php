<?php

namespace ometra\craftometra;

use Craft;
use craft\base\Model;
use craft\base\Plugin as BasePlugin;
use craft\events\TemplateEvent;
use craft\web\View;
use ometra\craftometra\models\Settings;
use yii\base\Event;

/**
 * Adds the Ometra script to public pages.
 *
 * @method Settings getSettings()
 */
class Plugin extends BasePlugin
{
    public string $schemaVersion = '1.0.0';
    public bool $hasCpSettings = true;

    public function init(): void
    {
        parent::init();

        if (!Craft::$app->getRequest()->getIsSiteRequest()) {
            return;
        }

        Event::on(
            View::class,
            View::EVENT_BEFORE_RENDER_PAGE_TEMPLATE,
            function(TemplateEvent $event) {
                if ($event->templateMode === View::TEMPLATE_MODE_SITE) {
                    $this->addScript();
                }
            }
        );
    }

    protected function createSettingsModel(): ?Model
    {
        return new Settings();
    }

    protected function settingsHtml(): ?string
    {
        return Craft::$app->getView()->renderTemplate('ometra/settings.twig', [
            'settings' => $this->getSettings(),
            'overrides' => array_keys(Craft::$app->getConfig()->getConfigFromFile('ometra')),
        ]);
    }

    private function addScript(): void
    {
        $token = $this->getSettings()->getParsedToken();

        if ($token === '' || !$this->shouldCount()) {
            return;
        }

        Craft::$app->getView()->registerJsFile("https://ometra.io/js/$token.js", [
            'position' => View::POS_HEAD,
            'defer' => true,
        ], 'ometra');
    }

    private function shouldCount(): bool
    {
        $request = Craft::$app->getRequest();
        $settings = $this->getSettings();

        if ($request->getIsPreview() || $request->getHadToken()) {
            return false;
        }

        $user = Craft::$app->getUser()->getIdentity();
        if ($user && ($settings->skipAllUsers || ($settings->skipCpUsers && $user->can('accessCp')))) {
            return false;
        }

        return !$settings->isExcludedPath($request->getPathInfo());
    }
}
