<?php

namespace App\Http\Controllers;

use App\Data\Main\SlideData;
use App\Data\Main\SliderData;
use App\Data\SeoData;
use App\Helpers\SeoHelper;
use App\Models\Field;
use App\Models\Media;
use App\Orchid\Screens\Pages\Main\AboutDeveloperScreen;
use App\Orchid\Screens\Pages\Main\AboutProjectScreen;
use App\Orchid\Screens\Pages\Main\ApartmentsScreen;
use App\Orchid\Screens\Pages\Main\BanksScreen;
use App\Orchid\Screens\Pages\Main\BuildingStepsScreen;
use App\Orchid\Screens\Pages\Main\ContactsScreen;
use App\Orchid\Screens\Pages\Main\FormScreen;
use App\Orchid\Screens\Pages\Main\GalleryScreen;
use App\Orchid\Screens\Pages\Main\InfrastructureScreen;
use App\Orchid\Screens\Pages\Main\NonResidentialScreen;
use App\Orchid\Screens\Pages\Main\PaymentTypesScreen;
use App\Orchid\Screens\Pages\Main\SliderScreen;
use App\Orchid\Screens\Pages\Main\VideoScreen;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class   MainController extends Controller
{
    public function __invoke(): Response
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
                $additionalFields = $slides = $widget_cards = [];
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
                foreach ($block->fields()->where('name', 'widget_card')->get() as $widget_card) {
                    $widget_cards[] = [
                        'title' => $widget_card->string_value,
                        'subtitle' => $widget_card->text_value,
                    ];
                }
                foreach (SliderScreen::getAdditionalFields() as $name => $type) {
                    if ($type === 'attachment') {
                        $additionalFields[$name] = $block->fields()->where('name', $name)
                            ->first()?->attachments()->first()?->url();
                    } else {
                        $additionalFields[$name] = $block->fields()->where('name', $name)->first()?->$type;
                    }
                }

                $page_data['slider'] = SliderData::from([
                    'fields' => $additionalFields,
                    'order' => $block->order,
                    'slides' => $slides,
                    'widget_cards' => $widget_cards
                ]);
            }
            if ($block->string_value === 'about_project') {
                $additionalFields = $slides = $widget_cards = [];
                foreach (AboutProjectScreen::getAdditionalFields() as $name => $type) {
                    if ($type === 'attachment') {
                        $additionalFields[$name] = $block->fields()->where('name', $name)
                            ->first()?->attachments()->first()?->url();
                    } else {
                        $additionalFields[$name] = $block->fields()->where('name', $name)->first()?->$type;
                    }
                }
                foreach ($block->fields()->where('name', 'slide')->orderBy('order')->get() as $slide) {
                    $slides[] = [
                        'image' => $slide->media()->first()?->url() ?? $slide->attachments()->first()?->url(),
                        'title' => $slide->string_value,
                        'text' => $slide->text_value,
                    ];
                }
                foreach ($block->fields()->where('name', 'widget_card')->get() as $widget_card) {
                    $widget_cards[] = [
                        'icon' => $widget_card->attachments()->first()?->url(),
                        'title' => $widget_card->string_value,
                        'subtitle' => $widget_card->text_value,
                    ];
                }
                $page_data['about_project'] = [
                    'fields' => $additionalFields,
                    'order' => $block->order,
                    'slides' => $slides,
                    'widget_cards' => $widget_cards
                ];
            }
            if ($block->string_value === 'apartments') {
                $additionalFields = [];
                foreach (ApartmentsScreen::getAdditionalFields() as $name => $type) {
                    $additionalFields[$name] = $block->fields()->where('name', $name)->first()?->$type;
                }
                $page_data['apartments'] = [
                    'fields' => $additionalFields,
                    'order' => $block->order,
                ];
            }
            if ($block->string_value === 'gallery') {
                $additionalFields = $groups = [];

                foreach (GalleryScreen::getAdditionalFields() as $name => $type) {
                    if ($type === 'attachment') {
                        $additionalFields[$name] = $block->fields()->where('name', $name)
                            ->first()?->attachments()->first()?->url();
                    } else {
                        $additionalFields[$name] = $block->fields()->where('name', $name)->first()?->$type;
                    }
                }

                foreach ($block->fields()->where('name', 'group_name')->orderBy('int_value')->get() as $group) {
                    $media = $group->fields()->where('name', 'group_media')->orderBy('order')->get();
                    $gallery = [];

                    foreach ($media as $img) {
                        $gallery[] = [
                            'id' => $img->id,
                            'url' => $img->media()->first()?->url() ?? $img->attachments()->first()?->url()
                        ];
                    }

                    $groups[] = [
                        'label_bg_color' => $group->fields()->where('name', 'group_label_background_color')->first()?->string_value,
                        'label_bg_hover_color' => $group->fields()->where('name', 'group_label_background_hover_color')->first()?->string_value,
                        'label' => $group->string_value,
                        'order' => $group->int_value ?? 1,
                        'gallery' => $gallery
                    ];
                }

                $page_data['gallery'] = [
                    'fields' => $additionalFields,
                    'groups' => $groups,
                    'order' => $block->order,
                ];
            }
            if ($block->string_value === 'infrastructure') {
                $additionalFields = $groups = [];

                foreach (InfrastructureScreen::getAdditionalFields() as $name => $type) {
                    if ($type === 'attachment') {
                        $additionalFields[$name] = $block->fields()->where('name', $name)
                            ->first()?->attachments()->first()?->url();
                    } else {
                        $additionalFields[$name] = $block->fields()->where('name', $name)->first()?->$type;
                    }
                }

                foreach ($block->fields()->where('name', 'group_name')->orderBy('int_value')->get() as $group) {
                    $geotags = [];
                    foreach ($group->fields()->where('name', 'geotag_name')->orderBy('order')->get() as $geotag) {
                        $geotags[] = [
                            'id' => $geotag->id,
                            'name' => $geotag->string_value,
                            'latitude' => $geotag->fields()->where('name', 'geotag_latitude')->first()?->float_value,
                            'longitude' => $geotag->fields()->where('name', 'geotag_longitude')->first()?->float_value,
                        ];
                    }

                    if (count($geotags) > 0) {
                        $groups[] = [
                            'name' => $group->string_value,
                            'label_bg_color' => $group->fields()->where('name', 'group_label_background_color')->first()?->string_value,
                            'label_bg_hover_color' => $group->fields()->where('name', 'group_label_background_hover_color')->first()?->string_value,
                            'label_icon' => $group->fields()->where('name', 'group_label_icon')->first()?->attachments()->first()?->url(),
                            'label_geotag_icon' => $group->fields()->where('name', 'group_geotag_icon')->first()?->attachments()->first()?->url(),
                            'geotags' => $geotags,
                            'order' => $group->int_value ?? 1,
                        ];
                    }
                }

                $page_data['infrastructure'] = [
                    'fields' => $additionalFields,
                    'groups' => $groups,
                    'order' => $block->order,
                ];
            }
            if ($block->string_value === 'payment_types') {
                $additionalFields = $cards = $label_cards = [];

                foreach (PaymentTypesScreen::getAdditionalFields() as $name => $type) {
                    if ($type === 'attachment') {
                        $additionalFields[$name] = $block->fields()->where('name', $name)
                            ->first()?->attachments()->first()?->url();
                    } else {
                        $additionalFields[$name] = $block->fields()->where('name', $name)->first()?->$type;
                    }
                }

                foreach ($block->fields()->where('name', 'card_title')->orderBy('order')->get() as $card) {
                    $cards[] = [
                        'title' => $card->string_value,
                        'form_title' => $card->fields()->where('name', 'card_form_title')->first()?->string_value,
                        'form_subtitle' => $card->fields()->where('name', 'card_form_subtitle')->first()?->string_value,
                        'form_submit_label' => $card->fields()->where('name', 'card_form_submit_label')->first()?->string_value,
                        'form_yandex_goal' => $card->fields()->where('name', 'card_form_yandex_goal')->first()?->string_value,
                        'order' => $card->order ?? 1,
                    ];
                }
                foreach ($block->fields()->where('name', 'label_card')->get() as $label_card) {
                    $label_cards[] = [
                        'title' => $label_card->string_value,
                        'subtitle' => $label_card->text_value,
                    ];
                }

                $page_data['payment_types'] = [
                    'fields' => $additionalFields,
                    'cards' => $cards,
                    'label_cards' => $label_cards,
                    'order' => $block->order,
                ];
            }
            if ($block->string_value === 'banks') {
                $additionalFields = $banks = [];

                foreach (BanksScreen::getAdditionalFields() as $name => $type) {
                    if ($type === 'attachment') {
                        $additionalFields[$name] = $block->fields()->where('name', $name)
                            ->first()?->attachments()->first()?->url();
                    } else {
                        $additionalFields[$name] = $block->fields()->where('name', $name)->first()?->$type;
                    }
                }

                foreach ($block->fields()->where('name', 'bank_logo')->orderBy('order')->get() as $card) {
                    $banks[] = [
                        'logo' => $card->attachments()->first()?->url(),
                        'description' => $card->fields()->where('name', 'bank_description')->first()?->text_value,
                        'order' => $card->order ?? 1,
                    ];
                }

                $page_data['banks'] = [
                    'fields' => $additionalFields,
                    'banks' => $banks,
                    'order' => $block->order,
                ];
            }
            if ($block->string_value === 'non_residential') {
                $additionalFields = $cards = [];

                foreach (NonResidentialScreen::getAdditionalFields() as $name => $type) {
                    if ($type === 'attachment') {
                        $additionalFields[$name] = $block->fields()->where('name', $name)
                            ->first()?->attachments()->first()?->url();
                    } else {
                        $additionalFields[$name] = $block->fields()->where('name', $name)->first()?->$type;
                    }
                }

                foreach ($block->fields()->where('name', 'card_title')->orderBy('order')->get() as $card) {
                    $cards[] = [
                        'title' => $card->string_value,
                        'form_title' => $card->fields()->where('name', 'card_form_title')->first()?->string_value,
                        'price' => $card->fields()->where('name', 'card_price')->first()?->string_value,
                        'description' => $card->fields()->where('name', 'card_description')->first()?->text_value,
                        'button_label' => $card->fields()->where('name', 'card_button_label')->first()?->string_value,
                        'form_subtitle' => $card->fields()->where('name', 'card_form_subtitle')->first()?->string_value,
                        'form_submit_label' => $card->fields()->where('name', 'card_form_submit_label')->first()?->string_value,
                        'form_yandex_goal' => $card->fields()->where('name', 'card_form_yandex_goal')->first()?->string_value,
                        'order' => $card->order ?? 1,
                    ];
                }

                $page_data['non_residential'] = [
                    'fields' => $additionalFields,
                    'cards' => $cards,
                    'order' => $block->order,
                ];
            }
            if ($block->string_value === 'building_steps') {
                $additionalFields = $groups = [];

                foreach (BuildingStepsScreen::getAdditionalFields() as $name => $type) {
                    if ($type === 'attachment') {
                        $additionalFields[$name] = $block->fields()->where('name', $name)
                            ->first()?->attachments()->first()?->url();
                    } else {
                        $additionalFields[$name] = $block->fields()->where('name', $name)->first()?->$type;
                    }
                }

                foreach ($block->fields()->where('name', 'group_year')->orderByDesc('int_value')->get() as $group) {
                    $months = [];

                    Carbon::setLocale('ru');
                    foreach ($group->fields()->where('name', 'group_month')->orderByDesc('int_value')->get() as $month) {
                        $photos = [];

                        foreach ($month->fields()->where('name', 'group_month_photo')->orderBy('order')->get() as $group_month_photo) {
                            foreach ($group_month_photo->media()->where('parent_id', null)->get() as $media) {
                                $photos[] = [
                                    'original' => $media->url(),
                                    'resizes' => [
                                        '5120' => $media->children()->where('group', '5120')->first()?->url(),
                                        '1920' => $media->children()->where('group', '1920')->first()?->url(),
                                        '1320' => $media->children()->where('group', '1320')->first()?->url(),
                                        '991' => $media->children()->where('group', '991')->first()?->url(),
                                        '430' => $media->children()->where('group', '430')->first()?->url()
                                    ]
                                ];
                            }
                        }

                        $date = Carbon::createFromDate(2024, $month->int_value, 1);
                        $months[] = [
                            'month' => Str::ucfirst($date->translatedFormat('F')),
                            'photos' => $photos,
                        ];
                    }

                    $groups[] = [
                        'year' => $group->int_value,
                        'months' => $months,
                        'order' => $group->int_value ?? 1,
                    ];
                }

                $page_data['building_steps'] = [
                    'fields' => $additionalFields,
                    'groups' => $groups,
                    'order' => $block->order,
                ];
            }
            if ($block->string_value === 'about_developer') {
                $additionalFields = $cards = [];

                foreach (AboutDeveloperScreen::getAdditionalFields() as $name => $type) {
                    if ($type === 'attachment') {
                        $additionalFields[$name] = $block->fields()->where('name', $name)
                            ->first()?->attachments()->first()?->url();
                    } else {
                        $additionalFields[$name] = $block->fields()->where('name', $name)->first()?->$type;
                    }
                }

                foreach ($block->fields()->where('name', 'card_title')->get() as $card) {
                    $cards[] = [
                        'title' => $card->string_value,
                        'subtitle' => $card->fields()->where('name', 'card_subtitle')->first()?->string_value,
                        'description' => $card->fields()->where('name', 'card_text')->first()?->text_value
                    ];
                }

                $page_data['about_developer'] = [
                    'cards' => $cards,
                    'fields' => $additionalFields,
                    'order' => $block->order,
                ];

            }
            if ($block->string_value === 'contacts') {
                $additionalFields = [];

                foreach (ContactsScreen::getAdditionalFields() as $name => $type) {
                    if ($type === 'attachment') {
                        $additionalFields[$name] = $block->fields()->where('name', $name)
                            ->first()?->attachments()->first()?->url();
                    } else {
                        $additionalFields[$name] = $block->fields()->where('name', $name)->first()?->$type;
                    }
                }

                $page_data['contacts'] = [
                    'fields' => $additionalFields,
                    'order' => $block->order,
                ];
            }
            if ($block->string_value === 'form') {
                $additionalFields = [];

                foreach (FormScreen::getAdditionalFields() as $name => $type) {
                    if ($type === 'attachment') {
                        $additionalFields[$name] = $block->fields()->where('name', $name)
                            ->first()?->attachments()->first()?->url();
                    } else {
                        $additionalFields[$name] = $block->fields()->where('name', $name)->first()?->$type;
                    }
                }

                $page_data['form'] = [
                    'fields' => $additionalFields,
                    'order' => $block->order,
                ];
            }
            if ($block->string_value === 'video') {
                $additionalFields = [];

                foreach (VideoScreen::getAdditionalFields() as $name => $type) {
                    if ($type === 'attachment') {
                        $additionalFields[$name] = $block->fields()->where('name', $name)
                            ->first()?->attachments()->first()?->url();
                    } else {
                        $additionalFields[$name] = $block->fields()->where('name', $name)->first()?->$type;
                    }
                }

                $page_data['video'] = [
                    'fields' => $additionalFields,
                    'order' => $block->order,
                ];
            }
        }

        return Inertia::render('Main', [
            'seoData' => SeoData::from(SeoHelper::seoFields($seo_fields, 'controller')),
            'pageData' => $page_data,
        ]);
    }
}
