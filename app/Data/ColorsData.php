<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ColorsData extends Data
{
    public function __construct(
        public ?string $common_site_accent,
        public ?string $slider_pagination_active,
        public ?string $slider_pagination_light_bg,
        public ?string $slider_pagination_dark_bg,
        public ?string $slider_nav_button_border,
        public ?string $slider_nav_button_bg,
        public ?string $slider_nav_button_icon,
        public ?string $button_background_color,
        public ?string $button_label_color,
        public ?string $button_border_color,
        public ?string $button_icon_fill_color,
        public ?string $button_icon_border_color,
        public ?string $button_background_hover_color,
        public ?string $button_label_hover_color,
        public ?string $button_border_hover_color,
        public ?string $button_icon_fill_hover_color,
        public ?string $button_icon_border_hover_color,
        public ?string $modal_submit_label_color,
        public ?string $modal_submit_background_color,
        public ?string $modal_submit_border_color,
        public ?string $modal_submit_icon_fill_color,
        public ?string $modal_submit_icon_border_color,
        public ?string $modal_submit_background_hover_color,
        public ?string $modal_submit_label_hover_color,
        public ?string $modal_submit_border_hover_color,
        public ?string $modal_submit_icon_fill_hover_color,
        public ?string $modal_submit_icon_border_hover_color,
        public ?string $scroll_thumb_bg,
        public ?string $input_bg,
        public ?string $link_active,
        public ?string $page_404_error,
    ) {}
}
