<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SeoData extends Data
{
    public function __construct(
        public ?string $title,
        public ?string $description,
        public ?string $keywords,
        public ?string $ogTitle,
        public ?string $ogDescription,
        public ?string $ogImage,
    ) {}
}
