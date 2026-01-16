<?php

namespace App\Http\Controllers;

use App\Models\Apartment;
use App\Models\Field;
use App\Orchid\Screens\Pages\Main\PaymentTypesScreen;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ApartmentController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $apartment = Apartment::find($request->apartment)->firstOrFail();

        $page_data = [];
        $block = Field::where([
            'page' => 'main',
            'string_value' => 'payment_types',
        ])->first();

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

        return Inertia::render('Apartment', [
            'apartment' => $apartment,
            'pageData' => $page_data,
        ]);
    }
}
