<?php

namespace App\Http\Controllers;

use App\Data\Main\SlideData;
use App\Data\Main\SliderData;
use App\Data\SeoData;
use App\Helpers\SeoHelper;
use App\Models\Field;
use App\Orchid\Screens\Pages\Main\SliderScreen;
use Inertia\Inertia;

class   MainController extends Controller
{
    public function __invoke(): \Inertia\Response
    {
        $seo_fields = Field::where('page', 'main_seo')->get();

        $page_data = [];
        $blocks = Field::where([
            'page' => 'main',
            'field_id' => null,
            'bool_value' => true,
        ])->orderBy('order')->get();
        foreach ($blocks as $block) {
            if ($block->string_value === 'slider') {
                $additionalFields = $slides = [];
                foreach ($block->fields()->where('name', 'slide_image')->get() as $slide) {
                    $resizes = [];

                    foreach ($slide->media()->where('parent_id', null)->where('extension', '!=', 'webp')->get() as $media) {
                        foreach ($slide->media()->where('parent_id', $media->id)->where('group', '!=', 'original')->get() as $children) {
                            if ($children->extension == 'webp') {
                                $resizes["{$children->group}"]['webp'] = $children?->url();
                            } else {
                                $resizes["{$children->group}"]['original'] = $children?->url();
                            }
                        }

                        $slides[] = SlideData::from([
                            'original' => $media?->url(),
                            'webp' => $slide->media()
                                ->where('extension', 'webp')
                                ->where('group', 'original')
                                ->where('parent_id', $media->id)
                                ->first()?->url(),
                            'resizes' => $resizes
                        ]);
                    }
                }
                foreach (SliderScreen::getAdditionalFields() as $name => $type) {
                    $additionalFields[$name] = $block->fields()->where('name', $name)->first()?->$type;
                }

                $page_data['slider'] = SliderData::from([
                    'slides' => $slides,
                    'order' => $block->order,
                    'fields' => $additionalFields
                ]);
            }
        }

        return Inertia::render('Main', [
            'seoData' => SeoData::from(SeoHelper::seoFields($seo_fields, 'controller')),
            'pageData' => $page_data,
        ]);
    }
}
