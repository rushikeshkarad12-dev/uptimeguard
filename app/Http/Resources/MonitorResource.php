<?php

namespace App\Http\Resources;

use App\Models\Monitor;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property Monitor $resource
 */
class MonitorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'name' => $this->name,
            'url' => $this->url,
            'frequency_minutes' => $this->frequency_minutes,
            'is_active' => $this->is_active,
            'last_checked_at' => $this->last_checked_at?->format('M d, Y H:i'),
            'created_at' => $this->created_at?->format('M d, Y H:i'),

            'ping_checks' => $this->whenLoaded('pingChecks'),
            'incidents' => $this->whenLoaded('incidents'),
        ];
    }
}
