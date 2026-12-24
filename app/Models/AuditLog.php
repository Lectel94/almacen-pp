<?php
// app/Models/AuditLog.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $table = 'audit_logs';

    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'old_values',
        'new_values',
        'description',
        'ip_address',
        'user_agent',
        'url',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function model()
    {
        return $this->morphTo();
    }

    // Scope para filtrar por acción
    public function scopeAction($query, $action)
    {
        return $query->where('action', $action);
    }

    // Scope para filtrar por usuario
    public function scopeUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Scope para filtrar por modelo
    public function scopeModel($query, $modelType, $modelId = null)
    {
        $query = $query->where('model_type', $modelType);

        if ($modelId) {
            $query = $query->where('model_id', $modelId);
        }

        return $query;
    }

    // Scope para filtrar por fecha
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    // Scope para buscar en descripción y valores
    public function scopeSearch($query, $searchTerm)
    {
        return $query->where(function ($q) use ($searchTerm) {
            $q->where('description', 'like', "%{$searchTerm}%")
              ->orWhere('model_type', 'like', "%{$searchTerm}%")
              ->orWhere('ip_address', 'like', "%{$searchTerm}%");
        });
    }
}
