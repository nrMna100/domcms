<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FooterData extends Data
{
    public function __construct(
        public ?string $footer_copyright_text,
        public ?string $footer_policy_link_text,
        public ?string $footer_info_text,
        public ?string $footer_bg_color,
    ) {}
}
