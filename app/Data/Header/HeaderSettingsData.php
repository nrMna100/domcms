<?php

namespace App\Data\Header;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class HeaderSettingsData extends Data
{
    public function __construct(
        public ?int $header_height,
        public ?int $header_logo_max_width,
        public ?int $header_logo_max_height,
        public ?bool $header_full_screen
    ) {}
}
