<?php

namespace CodeKoKura\LaravelOwnable\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use CodeKoKura\LaravelOwnable\Traits\Ownable;

class AuthorizeOwnable
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $parameter = 'id', string $model = null)
    {
        $user = $request->user();
        
        if (!$user) {
            abort(401, 'Authentication required.');
        }

        // Get the model instance from route parameters
        $modelInstance = $this->getModelFromRoute($request, $parameter, $model);
        
        if (!$modelInstance) {
            abort(404, 'Resource not found.');
        }

        // Check if model uses Ownable trait
        if (!$this->usesOwnableTrait($modelInstance)) {
            abort(500, 'Model does not use Ownable trait.');
        }

        // Authorize access
        try {
            $modelInstance->authorize($user);
        } catch (\Exception $e) {
            abort(403, $e->getMessage());
        }

        return $next($request);
    }

    /**
     * Get model instance from route parameters.
     */
    protected function getModelFromRoute(Request $request, string $parameter, ?string $model)
    {
        $id = $request->route($parameter);
        
        if (!$id) {
            return null;
        }

        // If model class is provided, use it directly
        if ($model && class_exists($model)) {
            try {
                return $model::findOrFail($id);
            } catch (ModelNotFoundException $e) {
                return null;
            }
        }

        // Try to determine model from route binding
        $routeParameters = $request->route()->parameters();
        
        foreach ($routeParameters as $key => $value) {
            if ($key === $parameter && is_object($value)) {
                return $value;
            }
        }

        return null;
    }

    /**
     * Check if model uses Ownable trait.
     */
    protected function usesOwnableTrait($model): bool
    {
        return in_array(Ownable::class, class_uses_recursive($model));
    }
}