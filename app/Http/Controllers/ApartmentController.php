<?php

namespace App\Http\Controllers;

use App\Models\Apartment;
use App\Models\Field;
use App\Orchid\Screens\Pages\Main\ApartmentsScreen;
use App\Orchid\Screens\Pages\Main\FormScreen;
use App\Orchid\Screens\Pages\Main\PaymentTypesScreen;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ApartmentController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $found_apartment = Apartment::where('id', $request->apartment)->firstOrFail();

        return Inertia::render('Apartment', [
            'apartment' => $this->get_apartment_data($found_apartment),
            'paymentTypes' => $this->get_payment_types(),
            'form' => $this->get_form(),
            'similarApartments' => $this->get_similar_apartments($found_apartment),
            'apartments' => $this->get_apartments(),
        ]);
    }

    private function get_payment_types(): array
    {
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

        return [
            'fields' => $additionalFields,
            'cards' => $cards,
            'label_cards' => $label_cards,
        ];
    }

    private function get_form(): array
    {
        $block = Field::where([
            'page' => 'main',
            'string_value' => 'form',
        ])->first();

        $additionalFields = [];

        foreach (FormScreen::getAdditionalFields() as $name => $type) {
            if ($type === 'attachment') {
                $additionalFields[$name] = $block->fields()->where('name', $name)
                    ->first()?->attachments()->first()?->url();
            } else {
                $additionalFields[$name] = $block->fields()->where('name', $name)->first()?->$type;
            }
        }

        return ['fields' => $additionalFields];
    }

    private function get_apartments(): array
    {
        $block = Field::where([
            'page' => 'main',
            'string_value' => 'apartments',
        ])->first();

        $additionalFields = [];

        foreach (ApartmentsScreen::getAdditionalFields() as $name => $type) {
            $additionalFields[$name] = $block->fields()->where('name', $name)->first()?->$type;
        }

        return $additionalFields;
    }

    private function get_similar_apartments($apartment): array
    {
        $found_apartments = Apartment::where('is_active', true)
            ->where('type', 'apartment')
            ->where('room_count', $apartment->room_count)
            ->where('building_id', $apartment->building_id)
            ->where('id', '!=', $apartment->id)
            ->get();

        $apartments = [];

        foreach ($found_apartments as $apartment) {
            $apartments[] = $this->get_apartment_data($apartment);
        }

        return $apartments;
    }

    private function get_apartment_data(Apartment $apartment)
    {
        $labels = [];
        $media_arr = [];
        $tags = [];

        foreach ($apartment->labels()->get() as $label) {
            $labels[] = [
                'name' => $label->name,
                'text_color' => $label->text_color,
                'bg_color' => $label->bg_color,
                'order' => $label->order,
            ];
        }

        foreach ($apartment->media()->where('parent_id', null)->where('extension', '!=', 'webp')->orderBy('order')->get() as $media) {
            $resizes = [];

            foreach ($apartment->media()->where('parent_id', $media->id)->where('group', '!=', 'original')->get() as $children) {
                if ($children->extension == 'webp') {
                    $resizes["{$children->group}"]['webp'] = $children?->url();
                } else {
                    $resizes["{$children->group}"]['original'] = $children?->url();
                }
            }

            $media_arr[] = [
                'original' => $media?->url(),
                'webp' => $apartment->media()
                    ->where('extension', 'webp')
                    ->where('group', 'original')
                    ->where('parent_id', $media->id)
                    ->first()?->url(),
                'resizes' => $resizes
            ];
        }

        foreach ($apartment->tags()->get() as $tag) {
            $tags[] = [
                'name' => $tag->name,
                'text_color' => $tag->text_color,
                'bg_color' => $tag->bg_color,
                'order' => $tag->order,
            ];
        }

        return [
            'id' => $apartment->id,
            'area' => $apartment->area,
            'building' => $apartment->building()->first()?->number,
            'building_floors' => $apartment->building()->first()?->floors,
            'commerce_type' => $apartment->commerce_type,
            'deadline' => $apartment->deadline,
            'description' => $apartment->description,
            'discount' => $apartment->discount,
            'entrance' => $apartment->entrance,
            'external_id' => $apartment->external_id,
            'finishing_type' => $apartment->finishing_type,
            'floor' => $apartment->floor,
            'floors' => $apartment->floors(),
            'is_promotional' => $apartment->is_promotional,
            'labels' => $labels,
            'media' => $media_arr,
            'name' => $apartment->name,
            'number' => $apartment->number,
            'parking_type' => $apartment->parking_type,
            'room_count' => $apartment->room_count,
            'plan_type' => $apartment->plan_type,
            'price' => $apartment->price,
            'price_per_meter' => $apartment->price_per_meter,
            'sector' => $apartment->sector,
            'status' => $apartment->status,
            'tags' => $tags,
            'type' => $apartment->type,
        ];
    }
}
