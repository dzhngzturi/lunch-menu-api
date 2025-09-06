<?php
// app/Http/Middleware/EnsureActive.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $u = $request->user();
        if ($u && !$u->is_active) {
            return response()->json(['message' => 'Account deactivated'], 403);
        }
        return $next($request);
    }
}
