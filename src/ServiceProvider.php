<?php

namespace Acme\CustomBlocks;

use BagistoPlus\Visual\Facades\Visual;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider as LaravelServiceProvider;
use Webkul\Theme\ViewRenderEventManager;

class ServiceProvider extends LaravelServiceProvider
{
    public function register()
    {
        return parent::register();
    }

    public function boot()
    {
        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'customblocks');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'customblocks');

        Event::listen('bagisto.shop.layout.head.after', function (ViewRenderEventManager $viewRenderEventManager): void {
            $viewRenderEventManager->addTemplate('customblocks::style');
        });

        $this->app->booted(function (): void {
            Visual::discoverBlocksIn(__DIR__ . '/Blocks', 'Acme\\CustomBlocks\\Blocks');
            Visual::discoverSectionsIn(__DIR__ . '/Sections', 'Acme\\CustomBlocks\\Sections');
            Visual::discoverPresetsIn(__DIR__ . '/Presets', 'Acme\\CustomBlocks\\Presets');
        });
    }
}
