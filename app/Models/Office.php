<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Office extends Model
{
    protected $table = 'offices';
    protected $primaryKey = 'office_id';

    protected $fillable = [
        'tenant_id',
        'office_name',
        'office_head',
        'email',
        'status',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id', 'tenant_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'office_id', 'office_id');
    }

    public function incidentTypes(): HasMany
    {
        return $this->hasMany(IncidentType::class, 'office_id', 'office_id');
    }
}
