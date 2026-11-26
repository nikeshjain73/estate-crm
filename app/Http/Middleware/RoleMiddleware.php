<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Check if the authenticated user has one of the required roles.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        foreach ($roles as $role) {
            if ($user->hasRole($role)) {
                return $next($request);
            }
        }

        // Allow custom roles based on their assigned granular permissions
        if ($user->isCustomRole()) {
            if ($this->customRoleHasRouteAccess($request, $user)) {
                return $next($request);
            }
        }

        abort(403, 'Unauthorized action.');
    }

    protected function customRoleHasRouteAccess(Request $request, $user): bool
    {
        $path = $request->path();

        if (str_starts_with($path, 'leads') || str_starts_with($path, 'tasks') || str_starts_with($path, 'activities')) {
            return $user->canManageLeads();
        }
        if (str_starts_with($path, 'properties') || str_starts_with($path, 'listings') || str_starts_with($path, 'showings') || str_starts_with($path, 'open-houses') || str_starts_with($path, 'comps')) {
            return $user->hasPermission('properties.view') || $user->hasPermission('properties.create') || $user->hasPermission('properties.edit');
        }
        if (str_starts_with($path, 'pipeline') || str_starts_with($path, 'checklist') || str_starts_with($path, 'offers') || str_starts_with($path, 'documents')) {
            return $user->hasPermission('deals.view') || $user->hasPermission('deals.create') || $user->hasPermission('deals.edit');
        }
        if (str_starts_with($path, 'buyers')) {
            return $user->canManageBuyers();
        }
        if (str_starts_with($path, 'calendar')) {
            return $user->hasPermission('calendar.view');
        }
        if (str_starts_with($path, 'reports')) {
            return $user->hasPermission('reports.view');
        }
        if (str_starts_with($path, 'sequences')) {
            return $user->hasPermission('sequences.view') || $user->hasPermission('sequences.manage');
        }
        if (str_starts_with($path, 'lists')) {
            return $user->hasPermission('lists.view') || $user->hasPermission('lists.manage');
        }
        if (str_starts_with($path, 'tags')) {
            return $user->hasPermission('tags.manage');
        }
        if (str_starts_with($path, 'settings/roles')) {
            return $user->hasPermission('settings.roles');
        }
        if (str_starts_with($path, 'settings')) {
            return $user->hasPermission('settings.manage') || $user->hasPermission('settings.team');
        }
        if (str_starts_with($path, 'audit-log')) {
            return $user->hasPermission('audit_log.view');
        }
        if (str_starts_with($path, 'api/dashboard-data')) {
            return true;
        }

        return false;
    }
}
