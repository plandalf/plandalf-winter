<?php

namespace Plandalf\Checkout\Models;

use Plandalf\Checkout\Classes\Markup;
use ValidationException;

class Settings extends \Model
{
    public $implement = ['System.Behaviors.SettingsModel'];
    public $settingsCode = 'plandalf_checkout_settings';
    public $settingsFields = 'fields.yaml';

    public function initSettingsData()
    {
        $this->host = Markup::HOST;
        $this->mode = 'live';
    }

    public function beforeSave()
    {
        if (!Markup::validHost($this->getSettingsValue('host'))) {
            throw new ValidationException(['host' => Markup::HOST_ERROR]);
        }
        if (!in_array($this->getSettingsValue('mode'), ['live', 'test'], true)) {
            throw new ValidationException(['mode' => 'Choose Test or Live.']);
        }
    }
}
