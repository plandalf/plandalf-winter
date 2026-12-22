<?php

namespace Plandalf\Checkout\Components;

use Plandalf\Checkout\Classes\Element;

class BuyButton extends Element
{
    protected const TYPE = 'checkout';

    public function componentDetails()
    {
        return ['name' => 'Buy button', 'description' => 'Open a Plandalf Checkout when a buyer clicks a button.'];
    }

    public function defineProperties()
    {
        return [
            'slug' => ['title' => 'Checkout slug or link'],
            'label' => ['title' => 'Button text', 'default' => 'Buy now'],
            'mode' => $this->modeProperty(),
            'frame' => [
                'title' => 'Opens as', 'type' => 'dropdown', 'default' => 'modal',
                'options' => ['modal' => 'Centred box', 'slideout' => 'Panel from the side', 'bottom' => 'Sheet from the bottom', 'fullscreen' => 'Full screen'],
            ],
            'class' => ['title' => 'Button CSS classes', 'default' => 'btn btn-primary'],
            'size' => ['title' => 'Checkout size'],
            'timer' => ['title' => 'Deadline timer slug', 'description' => 'Optional. Charges this deadline timer’s current price. Needs your shop’s own host.'],
        ];
    }
}
