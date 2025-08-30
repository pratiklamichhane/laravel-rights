<?php

namespace CodeKoKura\LaravelOwnable\Services;

use Illuminate\Support\Facades\Auth;

class OwnableService
{
    /**
     * Check if current user can access the given model.
     */
    public function canAccess($model, $user = null): bool
    {
        $user = $user ?? Auth::user();
        
        if (!$user || !method_exists($model, 'canAccess')) {
            return false;
        }

        return $model->canAccess($user);
    }

    /**
     * Check if current user is admin.
     */
    public function isAdmin($user = null): bool
    {
        $user = $user ?? Auth::user();
        
        if (!$user) {
            return false;
        }

        $config = config('ownable.admin_bypass');
        $column = $config['column'] ?? 'role';
        
        if ($column === 'role_id' && isset($config['admin_ids'])) {
            return in_array($user->{$column}, $config['admin_ids']);
        }

        if (isset($config['admin_values'])) {
            return in_array($user->{$column}, $config['admin_values']);
        }

        return false;
    }
}