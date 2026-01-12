<?php

namespace App\Helpers;

use App\Models\Apartment;

class BuildingGrid
{
    public static function getCellColorByStatus(?string $status): string {
        $map = [
            'available' => 'success',
            'booked' => 'warning',
            'sold' => 'secondary',
        ];

        return $map[$status] ?? '';
    }

    public static function getCellName(Apartment $cell, bool $isFullName = false): string {
        $map = [
            'commerce' => $isFullName ? 'Коммерция' : 'К',
            'parking' =>  $isFullName ? 'Парковка' : 'П',
            'storeroom' => $isFullName ? 'Кладовая' : 'Кл',
            'apartment' => $isFullName ? 'Квартира' : $cell->room_count
        ];

        return $map[$cell->type] ?? '';
    }

    public static function format_price(string|int|null $number): string {
        if (is_null($number)) {
            return '';
        }

        return number_format($number, 0, '', ' ') . " ₽";
    }
}
