<?php

namespace App\Listeners;

use App\Events\SiteWentDown;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendDownAlert implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(SiteWentDown $event): void
    {
        Log::info("Monitor #{$event->monitor->name} ({$event->monitor->url}) went down: #{$event->incident->reason}");
    }
}
