<?php

	namespace App\Helpers;

	use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Http\Request;
    use Orchid\Attachment\Models\Attachment;

    class SeoHelper
	{
        public static function save(Request $request, string $parent, string $model = null):void {
            $strings = $files = [];
            foreach ($request->get('seo_fields') as $field => $value) {
                if (in_array($field, ['title', 'description', 'keywords', 'og_title', 'og_description', 'og_image'])) {
                    $strings[$field] = $value;
                }
            }

            FieldsHelper::save($parent, $strings, $files, $model);
        }

        public static function seoFields(Collection $seo_fields, string $target = 'database'): array
        {
            if ($target === 'database') {
                return [
                    'title' => $seo_fields->where('name', 'title')->first()?->string_value,
                    'description' => $seo_fields->where('name', 'description')->first()?->string_value,
                    'keywords' => $seo_fields->where('name', 'keywords')->first()?->string_value,
                    'og_title' => $seo_fields->where('name', 'og_title')->first()?->string_value,
                    'og_description' => $seo_fields->where('name', 'og_description')->first()?->string_value,
                    'og_image' => $seo_fields->where('name', 'og_image')->first()?->string_value,
                ];
            } else if ($target === 'controller') {
                $og_image_id = $seo_fields->where('name', 'og_image')->first()?->value;
                $og_image = $og_image_id ? Attachment::find($og_image_id)?->url : null;

                return [
                    'title' => $seo_fields->where('name', 'title')->first()?->string_value,
                    'description' => $seo_fields->where('name', 'description')->first()?->string_value,
                    'keywords' => $seo_fields->where('name', 'keywords')->first()?->string_value,
                    'ogTitle' => $seo_fields->where('name', 'og_title')->first()?->string_value,
                    'ogDescription' => $seo_fields->where('name', 'og_description')->first()?->string_value,
                    'ogImage' => $og_image,
                ];
            }

            return [];
        }

	}
