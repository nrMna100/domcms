<?php

namespace App\Http\Controllers;

use App\Data\SeoData;
use App\Helpers\SeoHelper;
use App\Models\Field;
use Inertia\Inertia;

class MainController extends Controller
{
    public function __invoke(): \Inertia\Response
    {
        $seo_fields = Field::where('page', 'main_seo')->get();

        return Inertia::render('Main', [
            'seoData' => SeoData::from(SeoHelper::seoFields($seo_fields, 'controller')),
        ]);
    }
}
