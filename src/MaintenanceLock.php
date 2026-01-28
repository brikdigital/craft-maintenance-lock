<?php

namespace brikdigital\maintenancelock;

use Craft;
use craft\base\Event;
use craft\base\Plugin;
use craft\events\TemplateEvent;
use craft\web\View;

class MaintenanceLock extends Plugin
{
    public function init()
    {
        parent::init();

        if (Craft::$app->request->isCpRequest) {
            $this->attachEventHandlers();
        }
    }

    private function attachEventHandlers(): void
    {
        Event::on(
            View::class,
            $this->_isCraft59() ? View::EVENT_BEFORE_RENDER_PAGE_TEMPLATE : View::EVENT_AFTER_RENDER_PAGE_TEMPLATE,
            $this->_preventRender(...)
        );
    }

    private function _preventRender(TemplateEvent $event)
    {
        if (
            $event->templateMode === 'cp' &&
            empty($event->variables['maintenanceMode']) &&
            $this->_isLockedDown() &&
            Craft::$app->getRequest()->getIsCpRequest()
        ) {
            if ($this->_isCraft59()) {
                $event->template = 'maintenance-lock/lockdown-message.twig';
            } else {
                $event->output = (new View())->renderPageTemplate('maintenance-lock/lockdown-message.twig', [
                    'maintenanceMode' => true
                ], 'cp');
            }
        }
    }

    private function _isCraft59(): bool
    {
        return version_compare(Craft::$app->getVersion(), '5.9', '>=');
    }

    private function _isLockedDown(): bool
    {
        $path = Craft::$app->path->getStoragePath();
        return file_exists($path . DIRECTORY_SEPARATOR . '.SYSTEM_LOCKDOWN');
    }
}
