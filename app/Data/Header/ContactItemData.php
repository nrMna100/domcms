<?php

	namespace App\Data\Header;

	use Spatie\LaravelData\Data;
    use Spatie\TypeScriptTransformer\Attributes\TypeScript;

    #[TypeScript]
    class ContactItemData extends Data
    {
        public function __construct(
            public ?string $value,
            public ?string $background_color,
            public ?string $icon
        ) {}
    }
