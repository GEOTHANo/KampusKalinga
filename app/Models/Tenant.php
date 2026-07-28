<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    protected $table = 'tenants';
    protected $primaryKey = 'tenant_id';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'subscription_status',
        'subscription_end_at',
    ];

    protected $casts = [
        'subscription_end_at' => 'datetime',
    ];

    public function offices(): HasMany
    {
        return $this->hasMany(Office::class, 'tenant_id', 'tenant_id');
    }

    public function incidentTypes(): HasMany
    {
        return $this->hasMany(IncidentType::class, 'tenant_id', 'tenant_id');
    }

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class, 'tenant_id', 'tenant_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'tenant_id', 'tenant_id');
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class, 'tenant_id', 'tenant_id');
    }

    public function incidentUpdates(): HasMany
    {
        return $this->hasMany(IncidentUpdate::class, 'tenant_id', 'tenant_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class, 'tenant_id', 'tenant_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'tenant_id', 'tenant_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'tenant_id', 'tenant_id');
    }

    public function categoryKeywords(): HasMany
    {
        return $this->hasMany(CategoryKeyword::class, 'tenant_id', 'tenant_id');
    }
}
