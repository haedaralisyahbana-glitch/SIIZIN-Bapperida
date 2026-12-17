<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MustChangePassword
{
    /**
     * Redirect the user to the change-password page until the flag is cleared.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->must_change_password) {
            $name = $request->route()?->getName();

            if (! in_array($name, ['password.edit', 'logout'], true)) {
                return redirect()->route('password.edit');
            }
        }

        return $next($request);
    }
}
