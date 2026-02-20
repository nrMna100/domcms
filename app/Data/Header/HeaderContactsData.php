<?php

namespace App\Data\Header;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class HeaderContactsData extends Data
{
    public function __construct(
        public ?string $phone = null,
        public ?string $label = null,
        public ?string $icon = null,
        public ?string $icon_bg = null,
        public ?string $whatsapp_url = null,
        public ?string $whatsapp_icon = null,
        public ?string $whatsapp_icon_bg = null,
        public ?string $telegram_url = null,
        public ?string $telegram_icon = null,
        public ?string $telegram_icon_bg = null,
        public ?string $max_url = null,
        public ?string $max_icon = null,
        public ?string $max_icon_bg = null,
    ) {}
}
