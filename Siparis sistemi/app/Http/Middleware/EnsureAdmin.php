<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Yönetim sayfalarına yalnızca is_admin = true olan kullanıcılar girebilir. */
class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user()?->is_admin) {
            return redirect('/login')->withErrors('Bu sayfa için yönetici girişi gerekir.');
        }
        return $next($request);
    }
}
