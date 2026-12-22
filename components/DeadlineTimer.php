<?php

namespace Plandalf\Checkout\Components;

use Plandalf\Checkout\Classes\Element;

class DeadlineTimer extends Element
{
    protected const TYPE = 'timer';

    public function componentDetails()
    {
        return ['name' => 'Deadline timer', 'description' => 'Show a Plandalf Deadline timer inline or as a bar or banner.'];
    }

    public function defineProperties()
    {
        return [
            'slug' => ['title' => 'Deadline timer slug', 'description' => 'Set your shop’s own host in Plandalf settings.'],
            'frame' => [
                'title' => 'Shows as', 'type' => 'dropdown', 'default' => 'inline',
                'options' => ['inline' => 'In the page', 'bar' => 'Floating bar', 'banner' => 'Strip at the top of the page'],
            ],
        ];
    }
}
