<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IncidentType extends Model
{
    protected $table = 'incident_types';
    protected $primaryKey = 'type_id';

    protected $fillable = [
        'tenant_id',
        'type_name',
        'description',
        'office_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id', 'tenant_id');
    }

    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class, 'office_id', 'office_id');
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class, 'type_id', 'type_id');
    }

    public function categoryKeywords(): HasMany
    {
        return $this->hasMany(CategoryKeyword::class, 'type_id', 'type_id');
    }
}
