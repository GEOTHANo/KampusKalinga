<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CategoryKeyword extends Model
{
    protected $table = 'category_keywords';
    protected $primaryKey = 'keyword_id';

    protected $fillable = [
        'tenant_id',
        'type_id',
        'keyword',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id', 'tenant_id');
    }

    public function incidentType(): BelongsTo
    {
        return $this->belongsTo(IncidentType::class, 'type_id', 'type_id');
    }
}
