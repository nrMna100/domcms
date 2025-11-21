<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FooterData extends Data
{
    public function __construct(
        public ?string $copyright_text,
        public ?string $policy_link_text,
        public ?string $info_text,
        public ?string $bg_color,
    ) {}
}
