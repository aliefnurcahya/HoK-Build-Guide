<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Build;

class EnsureBuildOwner
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $slug = $request->route('slug') ?? $request->route('build');

        if ($slug) {
            // Find the build, check if it's an object (Route Model Binding) or string
            $build = $slug instanceof Build ? $slug : Build::where('slug', $slug)->firstOrFail();

            if (auth()->check()) {
                $user = auth()->user();
                
                // Allow owner, admin, or editor
                if ($build->user_id === $user->id || $user->hasRole(['admin', 'editor'])) {
                    return $next($request);
                }
            }

            abort(403, 'Unauthorized action. You do not own this build.');
        }

        return $next($request);
    }
}
