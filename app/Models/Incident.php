<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Incident extends Model
{
    protected $table = 'incidents';
    protected $primaryKey = 'incident_id';

    protected $fillable = [
        'tenant_id',
        'incident_code',
        'reporter_id',
        'type_id',
        'location_id',
        'location_details',
        'title',
        'description',
        'incident_datetime',
        'priority',
        'ai_probability_high',
        'ai_probability_medium',
        'ai_probability_low',
        'is_manually_overridden',
        'manual_override_reason',
        'status',
        'is_confidential',
        'reported_at',
        'resolved_at',
    ];

    protected $casts = [
        'incident_datetime' => 'datetime',
        'reported_at' => 'datetime',
        'resolved_at' => 'datetime',
        'is_manually_overridden' => 'boolean',
        'is_confidential' => 'boolean',
        'ai_probability_high' => 'decimal:2',
        'ai_probability_medium' => 'decimal:2',
        'ai_probability_low' => 'decimal:2',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id', 'tenant_id');
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id', 'user_id');
    }

    public function incidentType(): BelongsTo
    {
        return $this->belongsTo(IncidentType::class, 'type_id', 'type_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id', 'location_id');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(IncidentUpdate::class, 'incident_id', 'incident_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class, 'incident_id', 'incident_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'incident_id', 'incident_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'related_incident_id', 'incident_id');
    }
}
