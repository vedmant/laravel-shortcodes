<?php

namespace Vedmant\LaravelShortcodes\Octane;

class PrepareShortcodesForNextOperation
{
    /**
     * Octane events after which shortcodes state should be reset.
     *
     * @var array
     */
    public static $events = [
        'Laravel\Octane\Events\RequestReceived',
        'Laravel\Octane\Events\TaskReceived',
        'Laravel\Octane\Events\TickReceived',
    ];

    /**
     * Handle the event.
     *
     * @param  mixed  $event
     * @return void
     */
    public function handle($event)
    {
        if (! $event->sandbox->resolved('shortcodes')) {
            return;
        }

        $event->sandbox->make('shortcodes')
            ->setApplication($event->sandbox)
            ->flushRequestState();
    }
}
