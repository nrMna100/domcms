<?php

	namespace App\Helpers;

	use App\Models\Field;
    use Orchid\Attachment\Models\Attachment;

    class FieldsHelper
	{
        public static function save(string $parent, array $strings, array $files, string $model = null):void {
            foreach ($strings as $key => $value) {
                Field::updateOrCreate([
                    'page' => $parent,
                    'name' => $key,
                    'model' => $model
                ], [
                    'page' => $parent,
                    'name' => $key,
                    'string_value' => $value,
                    'type' => 'string',
                    'model' => $model
                ]);
            }
            foreach ($files as $key => $value) {
                $custom_field = Field::where([
                    'page' => $parent,
                    'name' => $key,
                    'model' => $model
                ])->first();

                if ($custom_field) {
                    if ($custom_field->value) {
                        if ($custom_field->value !== $value) {
                            $file = Attachment::find($custom_field->value);
                            $file?->delete();

                            $custom_field->fill([
                                'string_value' => $value,
                                'type' => 'attachment',
                                'model' => $model
                            ])->save();
                        }
                    } else {
                        $custom_field->fill([
                            'string_value' => $value,
                            'type' => 'attachment',
                            'model' => $model
                        ])->save();
                    }
                } else {
                    Field::create([
                        'page' => $parent,
                        'name' => $key,
                        'string_value' => $value,
                        'type' => 'attachment',
                        'model' => $model
                    ]);
                }
            }
        }
	}
