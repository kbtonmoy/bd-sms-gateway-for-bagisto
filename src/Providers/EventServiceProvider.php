<?php

namespace Webkul\Textify\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        /**
         * Inject the config-card icon styles into the admin <head> so the SMS
         * Gateway cards on the "Configure" screen show a 60x60 icon that matches
         * the native settings icons.
         */
        Event::listen('bagisto.admin.layout.head.after', function ($viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('textify::admin.config-icon');
        });
    }
}
