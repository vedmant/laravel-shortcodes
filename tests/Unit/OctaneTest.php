<?php

namespace Vedmant\LaravelShortcodes\Tests\Unit;

use Illuminate\Container\Container;
use Illuminate\Http\Request;
use Vedmant\LaravelShortcodes\Octane\PrepareShortcodesForNextOperation;
use Vedmant\LaravelShortcodes\Shortcode;
use Vedmant\LaravelShortcodes\Tests\Resources\BShortcode;
use Vedmant\LaravelShortcodes\Tests\TestCase;

class OctaneTest extends TestCase
{
    public function testRequestStateIsFlushedBetweenRequests()
    {
        $this->manager->add('b', BShortcode::class);
        $this->manager->share('global', 'boot');

        $this->nextRequest();
        $this->manager->share('user', 'first');
        $this->manager->share('global', 'changed');
        $this->manager->render('[b]Content[/b]');
        $this->assertSame(['b'], $this->manager->rendered());

        $this->nextRequest();
        $this->assertNull($this->manager->shared('user'));
        $this->assertSame('boot', $this->manager->shared('global'));
        $this->assertSame([], $this->manager->rendered());
        $this->assertArrayHasKey('b', $this->manager->registered());
    }

    public function testShortcodesReceiveSandboxApplication()
    {
        $sandbox = $this->nextRequest();

        $this->manager->add('app', AppShortcode::class);

        $this->assertSame(spl_object_hash($sandbox), (string) $this->manager->render('[app]'));
    }

    public function testUnresolvedManagerIsIgnored()
    {
        $sandbox = new Container();

        (new PrepareShortcodesForNextOperation())->handle((object) ['sandbox' => $sandbox]);

        $this->assertFalse($sandbox->resolved('shortcodes'));
    }

    public function testListensToOctaneEvents()
    {
        if (! class_exists('Laravel\Octane\Events\RequestReceived')) {
            $this->markTestSkipped('Laravel Octane is not installed.');
        }

        $this->manager->share('user', 'first');
        $this->manager->flushRequestState();
        $this->manager->share('user', 'second');

        $sandbox = clone $this->app;
        $this->app['events']->dispatch(new \Laravel\Octane\Events\RequestReceived($this->app, $sandbox, Request::create('/')));

        $this->assertSame('first', $this->manager->shared('user'));
    }

    private function nextRequest()
    {
        $sandbox = clone $this->app;

        (new PrepareShortcodesForNextOperation())->handle((object) ['sandbox' => $sandbox]);

        return $sandbox;
    }
}

class AppShortcode extends Shortcode
{
    public function render($content)
    {
        return spl_object_hash($this->app);
    }
}
