<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Sends unapproved users to the pending-approval page instead of any panel dashboard.
 */
class RedirectPendingUsers
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->approval_status !== 'Approved') {
            return redirect()->route('pending-approval');
        }

        return $next($request);
    }
}