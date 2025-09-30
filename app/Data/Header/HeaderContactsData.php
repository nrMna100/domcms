<?php

namespace App\Data\Header;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\LiteralTypeScriptType;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class HeaderContactsData extends Data
{
    public function __construct(
        public ?ContactItemData $phone = null,
        public ?ContactItemData $whatsapp = null,
        public ?ContactItemData $telegram = null
    ) {}

    public static function fromArray(array $contacts): self
    {
        return new self(
            phone: isset($contacts['phone']) ? ContactItemData::from($contacts['phone']) : null,
            whatsapp: isset($contacts['whatsapp']) ? ContactItemData::from($contacts['whatsapp']) : null,
            telegram: isset($contacts['telegram']) ? ContactItemData::from($contacts['telegram']) : null
        );
    }
}
