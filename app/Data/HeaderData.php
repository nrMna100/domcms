<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class HeaderData extends Data
{
    public function __construct(
        public string $siteName,
        public array $favicons,
    ) {}
}
