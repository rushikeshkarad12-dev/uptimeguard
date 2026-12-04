<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Incident extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'monitor_id',
        'started_at',
        'resolved_at',
        'reason'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function monitor():BelongsTo
    {
        return $this->belongsTo(Monitor::class);
    }
}
