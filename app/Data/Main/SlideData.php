<?php

	namespace App\Data\Main;

	use Spatie\LaravelData\Data;
    use Spatie\LaravelData\Attributes\DataCollectionOf;
    use Spatie\TypeScriptTransformer\Attributes\TypeScript;

    #[TypeScript]
    class SlideData extends Data
	{
        public function __construct(
            public ?string $original,
            public ?string $webp,
            public ?array $resizes
        ) {}
	}
