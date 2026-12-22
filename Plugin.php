<?php

namespace Plandalf\Checkout;

use Illuminate\Support\Facades\Event;
use Plandalf\Checkout\Classes\Markup;
use Plandalf\Checkout\Models\Settings;
use Symfony\Component\HttpFoundation\Response;
use System\Classes\PluginBase;

class Plugin extends PluginBase
{
    public function pluginDetails()
    {
        return [
            'name' => 'Plandalf',
            'description' => 'Add Buy buttons, Checkouts and Deadline timers.',
            'author' => 'Plandalf',
            'icon' => 'icon-shopping-cart',
        ];
    }

    public function registerComponents()
    {
        return [
            Components\BuyButton::class => 'plandalfBuy',
            Components\Checkout::class => 'plandalfCheckout',
            Components\DeadlineTimer::class => 'plandalfTimer',
        ];
    }

    public function registerPageSnippets()
    {
        return $this->registerComponents();
    }

    public function registerPermissions()
    {
        return ['plandalf.checkout.settings' => ['tab' => 'Plandalf', 'label' => 'Manage Plandalf settings']];
    }

    public function registerSettings()
    {
        return ['settings' => [
            'label' => 'Plandalf',
            'description' => 'Set the shop host and default Checkout mode.',
            'category' => 'Plandalf',
            'icon' => 'icon-shopping-cart',
            'class' => Settings::class,
            'permissions' => ['plandalf.checkout.settings'],
        ]];
    }

    public function boot()
    {
        // Inspect the completed page so cached fragments and repeated snippets share one script.
        Event::listen('cms.page.display', function ($controller, $url, $page, $result) {
            $html = $result instanceof Response ? $result->getContent() : $result;
            if (!is_string($html) || stripos($html, 'data-plandalf-') === false) {
                return;
            }
            $updated = Markup::inject($html, Settings::get('host', Markup::HOST));
            if ($html !== $updated) {
                if ($result instanceof Response) {
                    $result->setContent($updated);
                } else {
                    return $updated;
                }
            }
        });
    }
}
