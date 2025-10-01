<?php

	namespace App\Jobs;

	use App\Models\Media;
    use Illuminate\Contracts\Queue\ShouldQueue;
    use Illuminate\Foundation\Queue\Queueable;
    use Illuminate\Support\Facades\Storage;
    use Intervention\Image\ImageManager;
    use WebPConvert\WebPConvert;

    class ConvertSlideImages implements ShouldQueue
	{
        use Queueable;

        protected Media $media;

        /**
         * Create a new job instance.
         */
        public function __construct(int|string $media_id)
        {
            $this->media = Media::find((int)$media_id);
        }

        public function handle(): void
        {
            $path = Storage::path($this->media->physicalPath('original'));
            WebPConvert::convert($path, Storage::path($this->media->path . $this->media->name . '.webp'));
            Media::create([
                'name' => $this->media->name,
                'original_name' => $this->media->original_name,
                'mime' => 'image/webp',
                'extension' => 'webp',
                'size' => Storage::size($this->media->path . $this->media->name . '.webp'),
                'path' => $this->media->path,
                'user_id' => $this->media->user_id,
                'hash' => md5_file(Storage::path($this->media->path . $this->media->name . '.webp')),
                'field_id' => $this->media->field_id,
                'group' => $this->media->group,
                'parent_id' => $this->media->id,
            ]);

            foreach ([5120, 1920, 1320, 991, 430] as $size) {
                Storage::disk('public')->makeDirectory(str_replace('original', $size, $this->media->path));

                // Создание ресайза
                $image = ImageManager::imagick()->read($path);
                $image->scaleDown($size);
                $image->save(str_replace('original', $size, $path));

                Media::create([
                    'name' => $this->media->name,
                    'original_name' => $this->media->original_name,
                    'mime' => $this->media->mime,
                    'extension' => $this->media->extension,
                    'size' => Storage::size(str_replace('original', $size, $this->media->path) . $this->media->name . '.' . $this->media->extension),
                    'path' => str_replace('original', $size, $this->media->path),
                    'user_id' => $this->media->user_id,
                    'hash' => md5_file(str_replace('original', $size, $path)),
                    'field_id' => $this->media->field_id,
                    'group' => $size,
                    'parent_id' => $this->media->id
                ]);

                // Конвертация в webp
                WebPConvert::convert(str_replace('original', $size, $path), Storage::path(str_replace('original', $size, $this->media->path) . $this->media->name . '.webp'));
                Media::create([
                    'name' => $this->media->name,
                    'original_name' => $this->media->original_name,
                    'mime' => 'image/webp',
                    'extension' => 'webp',
                    'size' => Storage::size(str_replace('original', $size, $this->media->path) . $this->media->name . '.webp'),
                    'path' => str_replace('original', $size, $this->media->path),
                    'user_id' => $this->media->user_id,
                    'hash' => md5_file(Storage::path(str_replace('original', $size, $this->media->path) . $this->media->name . '.webp')),
                    'field_id' => $this->media->field_id,
                    'group' => $size,
                    'parent_id' => $this->media->id
                ]);
            }
        }
	}
