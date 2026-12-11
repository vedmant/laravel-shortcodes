<?php

namespace Vedmant\LaravelShortcodes\Tests\Resources;

use Vedmant\LaravelShortcodes\Shortcode;

class AppShortcode extends Shortcode
{
    public function render($content)
    {
        return spl_object_hash($this->app);
    }
}
