<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Defines the Tenant model class
 */
class Tenant extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'contact_email',
        'status',
    ];

    /**
     * Fetches all the users associated with a tenant
     * via a one-to-many relationship with the User model.
     *
     * @return HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Fetches all the projects associated with a tenant
     * via a one-to-many relationship with the Project model.
     *
     * @return HasMany
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /**
     * Fetches all tasks of the projects associated with a tenant
     * via a one-to-many relationship with the Task model.
     *
     * @return HasMany
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Fetches all sub-tasks of the tasks associated with a tenant
     * via a one-to-many relationship with the SubTask model.
     *
     * @return HasMany
     */
    public function subTasks(): HasMany
    {
        return $this->hasMany(SubTask::class);
    }
}
