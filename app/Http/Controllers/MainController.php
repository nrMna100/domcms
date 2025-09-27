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

        $page_data = [];
        $blocks = Field::where([
            'page' => 'main',
            'field_id' => null,
            'bool_value' => true
        ])->orderBy('order')->get();
        foreach ($blocks as $block) {
            if ($block->page == 'main') {
                $slides = [];
                foreach ($block->fields()->where('name', 'slide_image')->get() as $slide) {
                    $slides[] = $slide->attachments()->first()?->url();
                }
                $page_data['main'] = [
                    'slides' => $slides,
                    'add_bottom_margin' => $block->where('name', 'add_bottom_margin')->first()?->bool_value,
                ];
            }
        }

        return Inertia::render('Main', [
            'seoData' => SeoData::from(SeoHelper::seoFields($seo_fields, 'controller')),
            'pageData' => $page_data,
        ]);
    }
}
