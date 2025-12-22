<?php

namespace App\Http\Controllers;

use App\Data\SeoData;
use App\Helpers\SeoHelper;
use App\Models\Field;
use Inertia\Inertia;
use Inertia\Response;

class PolicyController extends Controller
{
    public function __invoke(): Response
    {
        $seo_fields = Field::where('page', 'policy_seo')->get();
        $fields = Field::where('page', 'policy')->get();

        return Inertia::render('Policy', [
            'seoData' => SeoData::from(SeoHelper::seoFields($seo_fields, 'controller')),
            'pageData' => [
                'title' => $fields->where( 'name', 'title')->first()?->string_value,
                'content' => $fields->where( 'name', 'content')->first()?->text_value,
            ],
        ]);
    }
}
