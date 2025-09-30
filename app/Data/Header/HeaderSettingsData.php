<?php

namespace App\Data\Header;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class HeaderSettingsData extends Data
{
    public function __construct(
        public ?string $header_height,
        public ?string $header_logo_max_width,
        public ?string $header_logo_max_height
    ) {}
}
