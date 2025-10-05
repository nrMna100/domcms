<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FooterData extends Data
{
    public function __construct(
        public ?string $description,
        public ?string $background_color,
        public ?string $copyright_text,
        public ?string $policy_link_text,
        public ?string $agreement_text,
        public ?string $agreement_link_text,
    ) {}
}
