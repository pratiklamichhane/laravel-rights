<?php

namespace CodeKoKura\LaravelOwnable\Traits;

use Illuminate\Database\Eloquent\Model;
use CodeKoKura\LaravelOwnable\Exceptions\UnauthorizedException;

trait Ownable
{
    /**
     * Define owner columns for this model.
     * Override in your model to specify custom columns.
     */
    protected function getOwnableColumns(): array
    {
        return $this->ownableColumns ?? [config('ownable.default_owner_column', 'user_id')];
    }

    /**
     * Check if the given user or user ID owns this model.
     */
    public function isOwner($userOrId): bool
    {
        $userId = $this->extractUserId($userOrId);
        
        if ($userId === null) {
            return false;
        }

        $columns = $this->getOwnableColumns();
        
        foreach ($columns as $column) {
            if ($this->{$column} == $userId) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if the given user has admin privileges.
     */
    public function isAdmin($userOrId): bool
    {
        if (!config('ownable.admin_bypass.enabled', true)) {
            return false;
        }

        $user = $this->getUserObject($userOrId);
        
        if (!$user) {
            return false;
        }

        // Check for model-specific admin configuration
        if (method_exists($this, 'getAdminConfig')) {
            return $this->checkAdminWithConfig($user, $this->getAdminConfig());
        }

        // Use global admin configuration
        return $this->checkAdminWithConfig($user, config('ownable.admin_bypass'));
    }

    /**
     * Authorize access - throws exception if unauthorized.
     */
    public function authorize($userOrId): void
    {
        if ($this->isOwner($userOrId) || $this->isAdmin($userOrId)) {
            return;
        }

        if (config('ownable.throw_exceptions', true)) {
            throw new UnauthorizedException(
                config('ownable.exception_message', 'You are not authorized to access this resource.')
            );
        }

        abort(403, config('ownable.exception_message', 'You are not authorized to access this resource.'));
    }

    /**
     * Check if user can access (is owner or admin).
     */
    public function canAccess($userOrId): bool
    {
        return $this->isOwner($userOrId) || $this->isAdmin($userOrId);
    }

    /**
     * Extract user ID from user object or ID.
     */
    protected function extractUserId($userOrId): ?int
    {
        if (is_numeric($userOrId)) {
            return (int) $userOrId;
        }

        if (is_object($userOrId) && isset($userOrId->id)) {
            return $userOrId->id;
        }

        return null;
    }

    /**
     * Get user object from user or user ID.
     */
    protected function getUserObject($userOrId)
    {
        if (is_object($userOrId)) {
            return $userOrId;
        }

        if (is_numeric($userOrId)) {
            $userModel = config('ownable.user_model', \App\Models\User::class);
            return $userModel::find($userOrId);
        }

        return null;
    }

    /**
     * Check admin status with given configuration.
     */
    protected function checkAdminWithConfig($user, array $config): bool
    {
        $column = $config['column'] ?? 'role';
        
        if ($column === 'role_id' && isset($config['admin_ids'])) {
            return in_array($user->{$column}, $config['admin_ids']);
        }

        if (isset($config['admin_values'])) {
            return in_array($user->{$column}, $config['admin_values']);
        }

        return false;
    }

    /**
     * Scope query to only records owned by the given user.
     */
    public function scopeOwnedBy($query, $userOrId)
    {
        $userId = $this->extractUserId($userOrId);
        $columns = $this->getOwnableColumns();
        
        return $query->where(function ($q) use ($columns, $userId) {
            foreach ($columns as $column) {
                $q->orWhere($column, $userId);
            }
        });
    }

    /**
     * Scope query to include admin accessible records.
     */
    public function scopeAccessibleBy($query, $userOrId)
    {
        if ($this->isAdmin($userOrId)) {
            return $query; // Admin can access all records
        }

        return $this->scopeOwnedBy($query, $userOrId);
    }
}