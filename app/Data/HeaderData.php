<?php

namespace App\Data;

use App\Data\Header\HeaderContactsData;
use App\Data\Header\HeaderSettingsData;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class HeaderData extends Data
{
    public function __construct(
        public ?string $logo,
        public ?array $menu,
        /** @var HeaderContactsData[] */
        public ?object $contacts,
        /** @var HeaderSettingsData[] */
        public ?object $settings
    ) {}
}
