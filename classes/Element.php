<?php

namespace Plandalf\Checkout\Classes;

use Backend\Facades\BackendAuth;
use Cms\Classes\ComponentBase;
use Plandalf\Checkout\Models\Settings;

abstract class Element extends ComponentBase
{
    protected function modeProperty(): array
    {
        return [
            'title' => 'Checkout mode', 'type' => 'dropdown', 'default' => 'inherit',
            'options' => ['inherit' => 'Site default', 'live' => 'Live', 'test' => 'Test'],
        ];
    }

    public function onRender()
    {
        $properties = $this->getProperties();
        $error = null;
        if (!Markup::validHost(Settings::get('host', Markup::HOST))) {
            $error = Markup::HOST_ERROR;
        } elseif (Markup::slug($properties['slug'] ?? '') === '') {
            $error = static::TYPE === 'timer' ? 'Enter a valid Deadline timer slug.' : 'Enter a valid Checkout slug or link.';
        } elseif (($properties['timer'] ?? '') !== '' && Markup::slug($properties['timer']) === '') {
            $error = 'Enter a valid Deadline timer slug or clear the optional field.';
        }

        if ($error) {
            return BackendAuth::check() ? '<p role="alert">'.e($error).'</p>' : '';
        }

        return Markup::render(static::TYPE, $properties, Settings::get('mode', 'live'));
    }
}
