<?php

namespace App\Providers;

use App\Core\Application\ProjectManagement\UseCases\ProjectService;
use App\Core\Application\ProjectManagement\UseCases\ProjectUseCaseInterface;
use App\Core\Application\ProjectManagement\UseCases\SubTaskService;
use App\Core\Application\ProjectManagement\UseCases\SubTaskUseCaseInterface;
use App\Core\Application\ProjectManagement\UseCases\TaskService;
use App\Core\Application\ProjectManagement\UseCases\TaskUseCaseInterface;
use App\Core\Application\Tenancy\UseCases\PermissionService;
use App\Core\Application\Tenancy\UseCases\PermissionUseCaseInterface;
use App\Core\Application\Tenancy\UseCases\RoleService;
use App\Core\Application\Tenancy\UseCases\RoleUseCaseInterface;
use App\Core\Application\Tenancy\UseCases\TenantService;
use App\Core\Application\Tenancy\UseCases\TenantUseCaseInterface;
use App\Core\Application\Tenancy\UseCases\UserService;
use App\Core\Application\Tenancy\UseCases\UserUseCaseInterface;
use App\Core\Domain\ProjectManagement\Repositories\ProjectRepository;
use App\Core\Domain\ProjectManagement\Repositories\ProjectRepositoryInterface;
use App\Core\Domain\ProjectManagement\Repositories\SubTaskRepository;
use App\Core\Domain\ProjectManagement\Repositories\SubTaskRepositoryInterface;
use App\Core\Domain\ProjectManagement\Repositories\TaskRepository;
use App\Core\Domain\ProjectManagement\Repositories\TaskRepositoryInterface;
use App\Core\Domain\Tenancy\Entities\User;
use App\Core\Domain\Tenancy\Repositories\PermissionRepository;
use App\Core\Domain\Tenancy\Repositories\PermissionRepositoryInterface;
use App\Core\Domain\Tenancy\Repositories\RoleRepository;
use App\Core\Domain\Tenancy\Repositories\RoleRepositoryInterface;
use App\Core\Domain\Tenancy\Repositories\TenantRepository;
use App\Core\Domain\Tenancy\Repositories\TenantRepositoryInterface;
use App\Core\Domain\Tenancy\Repositories\UserRepository;
use App\Core\Domain\Tenancy\Repositories\UserRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class CoreServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Tenancy
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(UserUseCaseInterface::class, UserService::class);
        $this->app->bind(TenantRepositoryInterface::class, TenantRepository::class);
        $this->app->bind(TenantUseCaseInterface::class, TenantService::class);
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        $this->app->bind(RoleUseCaseInterface::class, RoleService::class);
        $this->app->bind(PermissionRepositoryInterface::class, PermissionRepository::class);
        $this->app->bind(PermissionUseCaseInterface::class, PermissionService::class);

        // Project Management
        $this->app->bind(ProjectRepositoryInterface::class, ProjectRepository::class);
        $this->app->bind(ProjectUseCaseInterface::class, ProjectService::class);
        $this->app->bind(TaskRepositoryInterface::class, TaskRepository::class);
        $this->app->bind(TaskUseCaseInterface::class, TaskService::class);
        $this->app->bind(SubTaskRepositoryInterface::class, SubTaskRepository::class);
        $this->app->bind(SubTaskUseCaseInterface::class, SubTaskService::class);
    }
}
