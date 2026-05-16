<?php

namespace App\Http\Middleware;

use App\Models\Organization;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resolve current tenant from:
 *  - subdomain (e.g. acme.koishow.local)
 *  - X-Organization header (for API)
 *  - session selection (org_id) for web users
 *  - pivot membership when only one
 *
 * If resolved, the Organization is bound as 'current.organization'
 * so any model using BelongsToOrganization is auto-scoped.
 */
class ResolveOrganization
{
    public function handle(Request $request, Closure $next): Response
    {
        $org = $this->resolve($request);

        if ($org) {
            app()->instance('current.organization', $org);
            view()->share('currentOrganization', $org);
        }

        return $next($request);
    }

    protected function resolve(Request $request): ?Organization
    {
        $host  = $request->getHost();
        $parts = explode('.', $host);
        if (count($parts) >= 3) {
            $sub = $parts[0];
            if (! in_array($sub, ['www', 'api', 'admin'], true)) {
                $org = Organization::where('slug', $sub)->where('is_active', true)->first();
                if ($org) {
                    return $org;
                }
            }
        }

        if ($header = $request->header('X-Organization')) {
            $org = Organization::where('slug', $header)
                ->orWhere('id', is_numeric($header) ? (int) $header : 0)
                ->where('is_active', true)
                ->first();
            if ($org) {
                return $org;
            }
        }

        if ($user = $request->user()) {
            $orgId = $request->session()->get('org_id');
            if ($orgId) {
                $org = Organization::find($orgId);
                if ($org && $user->organizations()->whereKey($org->id)->exists()) {
                    return $org;
                }
            }
            if ($user->organizations()->count() === 1) {
                return $user->organizations()->first();
            }
        }

        return null;
    }
}
