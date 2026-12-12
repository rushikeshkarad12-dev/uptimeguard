<?php

namespace App\Console\Commands;

use App\Jobs\CheckMonitorJob;
use App\Models\Monitor;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:check-monitors')]
#[Description('Command description')]
class CheckMonitors extends Command
{
    public function handle(): void
    {
        $this->info('Starting monitor checks...');

        $monitors = Monitor::where('is_active', true)->get();

        foreach ($monitors as $monitor) {
            CheckMonitorJob::dispatch($monitor);
        }

        $this->info('All checks have been queued!');
    }
}
