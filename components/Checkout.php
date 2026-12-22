<?php

namespace Plandalf\Checkout\Components;

use Plandalf\Checkout\Classes\Element;

class Checkout extends Element
{
    protected const TYPE = 'embed';

    public function componentDetails()
    {
        return ['name' => 'Checkout', 'description' => 'Display a Plandalf Checkout directly in the page.'];
    }

    public function defineProperties()
    {
        return ['slug' => ['title' => 'Checkout slug or link'], 'mode' => $this->modeProperty()];
    }
}
