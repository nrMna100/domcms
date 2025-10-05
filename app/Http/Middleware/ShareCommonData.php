<?php

namespace App\Http\Middleware;

use App\Data\FooterData;
use App\Data\HeadData;
use App\Data\Header\HeaderContactsData;
use App\Data\Header\HeaderSettingsData;
use App\Data\HeaderData;
use App\Models\Field;
use App\Models\Settings;
use Closure;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class ShareCommonData
{
    // Ключи для кэширования
    private const CACHE_KEY = 'common_data';
    private const CACHE_TTL = 86400; // 24 часа
    private const FAVICON_SIZES = [
        'favicon_32',
        'favicon_180',
        'favicon_192',
        'favicon_512',
    ];
    private const CONTACT_TYPES = [
        'phone' => [
            'value' => 'phone',
            'icon_color' => 'phone_icon_color',
            'icon' => 'phone_icon'
        ],
        'whatsapp' => [
            'value' => 'whatsapp_link',
            'icon_color' => 'whatsapp_icon_color',
            'icon' => 'whatsapp_icon'
        ],
        'telegram' => [
            'value' => 'telegram_link',
            'icon_color' => 'telegram_icon_color',
            'icon' => 'telegram_icon'
        ]
    ];

    /**
     * Handle an incoming request.
     *
     * @param $request
     * @param Closure $next
     * @return Response
     */
    public function handle($request, Closure $next): Response
    {
        $data = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return $this->getCommonData();
        });

        Inertia::share([
            'headData' => HeadData::from($data['headData']),
            'headerData' => HeaderData::from($data['headerData']),
            'footerData' => FooterData::from($data['footerData']),
        ]);

        return $next($request);
    }

    private function getCommonData(): array
    {
        $settings = Settings::all()->keyBy('name');
        $fields = Field::where('page', 'main')
            ->where('int_value', 1)
            ->orderBy('order')
            ->get();

        return [
            'headData' => $this->prepareHeadData($settings),
            'headerData' => $this->prepareHeaderData($settings, $fields),
            'footerData' => $this->prepareFooterData($settings),
        ];
    }

    private function prepareHeadData($settings): array
    {
        $headData = [
            'siteName' => config('app.name'),
            'favicons' => []
        ];

        foreach (self::FAVICON_SIZES as $settingName) {
            if ($settings->has($settingName)) {
                $size = filter_var($settingName, FILTER_SANITIZE_NUMBER_INT);
                $headData['favicons'][$size] = $settings[$settingName]?->attachments()->first()?->url();
            }
        }

        return $headData;
    }

    private function prepareHeaderData($settings, $fields): array
    {
        return [
            'logo' => $settings->where('name', 'header_logo')->first()?->attachments()->first()?->url(),
            'menu' => $this->prepareMenu($fields),
            'contacts' => HeaderContactsData::from($this->prepareContacts($settings)),
            'settings' => HeaderSettingsData::from([
                'header_height' => $settings->where('name', 'header_height')->first()?->int_value,
                'header_logo_max_width' => $settings->where('name', 'header_logo_max_width')->first()?->int_value,
                'header_logo_max_height' => $settings->where('name', 'header_logo_max_height')->first()?->int_value,
            ])
        ];
    }

    private function prepareMenu($fields): array
    {
        return $fields->map(function ($field) {
            return [
                'label' => $field->name,
                'url' => $field->string_value,
            ];
        })->toArray();
    }

    private function prepareContacts($settings): array
    {
        $contacts = [];

        foreach (self::CONTACT_TYPES as $type => $keys) {
            $contacts[$type] = [
                'value' => $settings->has($keys['value']) ? $settings[$keys['value']]->string_value : null,
                'background_color' => $settings->has($keys['icon_color']) ? $settings[$keys['icon_color']]->string_value : null,
                'icon' => $settings->where('name', $keys['icon'])->first()?->attachments()->first()?->url()
            ];
        }

        return $contacts;
    }

    private function prepareFooterData($settings): array
    {
        return [
            'description' => $settings->where('name', 'footer_description')->first()?->string_value,
            'background_color' => $settings->where('name', 'footer_bg_color')->first()?->string_value,
            'copyright_text' => $settings->where('name', 'copyright_text')->first()?->string_value,
            'policy_link_text' => $settings->where('name', 'policy_link_text')->first()?->string_value,
            'agreement_text' => $settings->where('name', 'agreement_text')->first()?->string_value,
            'agreement_link_text' => $settings->where('name', 'agreement_link_text')->first()?->string_value,
        ];
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
