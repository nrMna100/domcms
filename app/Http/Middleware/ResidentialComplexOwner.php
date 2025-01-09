<?php

	namespace App\Http\Middleware;

    use App\Models\User;
    use App\Models\UserResidentialComplex;
    use Closure;
    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Request;
    use Illuminate\Http\Response;
    use Illuminate\Support\Facades\Auth;

    class ResidentialComplexOwner
	{
        /**
         * Handle an incoming request.
         *
         * @param Request $request
         * @param Closure(Request): (Response|RedirectResponse)  $next
         * @return RedirectResponse|Response
         */
        public function handle(Request $request, Closure $next): RedirectResponse|Response
        {
            $user = User::find(Auth::id());
            $admin_access = $user && ($user->hasAccess('platform.access.admin'));
            $user_access = $user && UserResidentialComplex::where('user_id', $user->id)
                ->where('residential_complex_id', $request->route('residential_complex'))
                ->exists();

            if ( $admin_access || $user_access ) {
                return $next($request);
            } else {
                return redirect()->route('platform.residential_complex.list');
            }
        }
	}
