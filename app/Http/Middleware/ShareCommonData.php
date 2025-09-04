<?php

namespace App\Http\Middleware;

use App\Data\FooterData;
use App\Data\HeaderData;
use App\Models\Field;
use App\Models\Settings;
use Closure;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class ShareCommonData
{
    /**
     * Handle an incoming request.
     *
     * @param $request
     * @param Closure $next
     * @return Response
     */
    public function handle($request, Closure $next): Response
    {
        $fields = Field::where('parent_id', 'page_settings')->get();
        $settings = Settings::query();
        $headerData = $footerData = [];

        $headerData['siteName'] = config('app.name');
        $headerData['favicons'] = [];
        foreach ($settings->whereIn('name', ['favicon_512', 'favicon_192', 'favicon_180', 'favicon_32'])->get() as $s) {
            $headerData['favicons'][] = $s->attachments()->first()->url();
        }

        Inertia::share([
            'headerData' => HeaderData::from($headerData),
            'footerData' => FooterData::from($footerData),
        ]);

        return $next($request);
    }
}
