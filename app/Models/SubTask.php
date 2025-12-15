<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Defines the SubTask model class
 */
class SubTask extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'tenant_id',
        'task_id',
        'title',
        'is_completed',
    ];

    /**
     * Fetches the tenant associated with a sub-task
     * via an inverse one-to-many relationship with the Tenant model.
     *
     * @return BelongsTo
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Fetches the task associated with a sub-task
     * via an inverse one-to-many relationship with the Task model.
     *
     * @return BelongsTo
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }
}
