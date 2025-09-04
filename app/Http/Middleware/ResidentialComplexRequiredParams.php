<?php

	namespace App\Http\Middleware;

	use Closure;
    use Illuminate\Http\JsonResponse;
    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Request;
    use Illuminate\Http\Response;

    class ResidentialComplexRequiredParams
	{
        /**
         * Handle an incoming request.
         *
         * @param Request $request
         * @param Closure(Request): (Response|RedirectResponse) $next
         * @return Response|RedirectResponse|JsonResponse
         */
        public function handle(Request $request, Closure $next): Response|RedirectResponse|JsonResponse
        {
            if ( $request->get('id') ) {
                return $next($request);
            } else {
                return response()->json([
                    'message' => 'Residential Complex ID is required'
                ], 400);
            }
        }
	}
