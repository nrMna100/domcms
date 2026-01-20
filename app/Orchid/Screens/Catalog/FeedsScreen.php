<?php

namespace App\Orchid\Screens\Catalog;

use App\Console\Commands\GenerateXmlFeed;
use App\Models\Settings;
use Exception;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Storage;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Illuminate\Support\Number;

class FeedsScreen extends Screen
{
    public $feedFiles;
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        $files = Storage::disk('public')->files('feeds');
        $this->feedFiles = collect($files)->map(function ($filePath) {
            return [
                'path' => $filePath,
                'name' => pathinfo($filePath, PATHINFO_FILENAME),
                'size' => Storage::disk('public')->size($filePath),
                'last_modified' => Storage::disk('public')->lastModified($filePath),
                'url' => Storage::disk('public')->url($filePath),
            ];
        });

        return ['feed_files' => $this->feedFiles];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Список фидов';
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make('Обновить')
                ->icon('arrow-repeat')
                ->method('updateFeeds')
                ->id('updateFeedsButton')
                ->canSee($this->feedFiles->count() > 0)
        ];
    }
    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        $feedGenerationSchedule = Settings::where('name', 'feed_generation_schedule')->first()?->string_value;
        $nextRunDate = $feedGenerationSchedule ? Schedule::command('app:generate-xml-feeds')->{$feedGenerationSchedule}()->nextRunDate() : null;

        return [
            Layout::view('orchid.screens.feeds'),

            Layout::view('orchid.layouts.feeds_schedule_next_run', [
                'nextRunDate' => $nextRunDate
            ])
              ->canSee(!is_null($feedGenerationSchedule)),
            Layout::view('orchid.layouts.feeds_generation_status')
                ->canSee(!is_null($feedGenerationSchedule)),

            Layout::table('feed_files', [
                TD::make('name', 'Название')
                    ->render(function ($file) {
                        return Link::make($file['name'])
                            ->href($file['url'])
                            ->target('_blank');
                    }),

                TD::make('url', 'Ссылка')
                    ->render(function ($file) {
                        return $file['url'];
                    })
                    ->alignRight(),

                TD::make('size', 'Размер')
                    ->render(function ($file) {
                        return Number::fileSize($file['size']);
                    })
                    ->defaultHidden()
                    ->width(10)
                    ->alignRight(),

                TD::make('modified', 'Изменен')
                    ->render(function ($file) {
                        return date('d.m.Y H:i', $file['last_modified']);
                    })
                    ->defaultHidden()
                    ->width(150)
                    ->alignRight(),
            ])
        ];
    }

    public function updateFeeds()
    {
        if (GenerateXmlFeed::isAlreadyRunning()) {
            Toast::warning('Генерация фида уже выполняется. Пожалуйста, подождите.');
            return;
        }

        try {
            $exitCode = Artisan::call('app:generate-xml-feeds');

            if ($exitCode === 0) {
                Toast::success('Все фиды обновлены успешно');
            } else {
                Toast::error('Ошибка при обновлении фидов');
            }

        } catch (Exception $e) {
            Toast::error("Ошибка: " . $e->getMessage());
        }
    }
}
