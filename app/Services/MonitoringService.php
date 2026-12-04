<?php

namespace App\Services;

use App\Models\Monitor;
use App\Events\SiteWentDown;
use Illuminate\Support\Facades\DB;

class MonitoringService
{
    public function recordPing(Monitor $monitor, bool $isUp, ?int $statusCode, int $responseTime)
    {
        return DB::transaction(function () use ($monitor, $isUp, $statusCode, $responseTime){
            $monitor->pingChecks()->create([
                'is_up' => $isUp,
                'status_code' => $statusCode,
                'response_time_ms' => $responseTime
            ]);

            $monitor->update(['last_checked_at' => now()]);

            if(!$isUp)
            {

            $activeIncident = $monitor->incidents()->whereNull('resolved_at')->first();

            if(!$activeIncident)
                {
                    $incident = $monitor->incidents()->create([
                        'started_at'=>now(),
                        'reason'=>"Http status :".($statusCode ?? 'Connection Failed!')
                    ]);

                    SiteWentDown::dispatch($monitor, $incident);
                }

            }else{
                $monitor->incidents()->whereNull('resolved_at')->update(['resolved_at'=>now()]);
            }
         });
    }
}