<?php

namespace App\Jobs;

use App\Models\Monitor;
use App\Services\MonitoringService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;

class CheckMonitorJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public Monitor $monitor)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(MonitoringService $service): void
    {
        $start = microtime(true);

        try {
            $response = Http::timeout(10)->get($this->monitor->url);

            $responseTime = (int) round((microtime(true) - $start) * 1000);
            $isUp = $response->successful();
            $statusCode = $response->status();
        } catch (\Exception $e) {
            $isUp = false;
            $responseTime = 0;
            $statusCode = null;
        }

        $service->recordPing($this->monitor, $isUp, $statusCode, $responseTime);
    }
}
