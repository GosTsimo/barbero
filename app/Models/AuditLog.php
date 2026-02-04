<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AuditLog extends Model
{
    use SoftDeletes;

    protected $table = 'audit_logs';
    
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'table_name',
        'record_id',
        'action',
        'old_values',
        'new_values',
        'description',
        'ip_address',
        'user_agent',
        'change_reason',
        'additional_metadata',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'additional_metadata' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Relation: User who performed the action
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Scope: Filter by table name
     */
    public function scopeForTable($query, $tableName)
    {
        return $query->where('table_name', $tableName);
    }

    /**
     * Scope: Filter by action type
     */
    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    /**
     * Scope: Filter by user
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('id_user', $userId);
    }

    /**
     * Scope: Recent entries
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
}
