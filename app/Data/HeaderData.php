<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class HeaderData extends Data
{
    public function __construct(
        public ?string $logo,
        public ?array $menu,
        public ?array $contacts,
        public ?array $settings
    ) {}
}
