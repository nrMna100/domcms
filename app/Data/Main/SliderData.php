<?php

	namespace App\Data\Main;

    use Spatie\LaravelData\Data;
    use Spatie\TypeScriptTransformer\Attributes\TypeScript;

    #[TypeScript]
    class SliderData extends Data
	{
        public function __construct(
            public int $order,
            /** @var SlideData[] */
            public ?array $slides,
            public array $fields,
            public array $widget_cards
        ) {}

	}
