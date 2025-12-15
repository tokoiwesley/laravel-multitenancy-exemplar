<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Defines the Task model class
 */
class Task extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'tenant_id',
        'project_id',
        'title',
        'description',
        'priority',
        'status',
        'assigned_to',
        'assigned_at',
        'due_time',
        'completed_at',
        'created_by',
    ];

    /**
     * Fetches the tenant associated with a task
     * via an inverse one-to-many relationship with the Tenant model.
     * @return BelongsTo
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Fetches the project associated with a task
     * via an inverse one-to-many relationship with the Project model.
     * @return BelongsTo
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Fetches the user that created a task
     * via an inverse one-to-many relationship with the User model.
     * @return BelongsTo
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Fetches the user assigned a task
     * via an inverse one-to-many relationship with the User model.
     * @return BelongsTo
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Fetches all sub-tasks associated with a task
     * via a one-to-many relationship with the SubTask model.
     * @return HasMany
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
