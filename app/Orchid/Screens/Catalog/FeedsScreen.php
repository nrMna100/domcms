<?php

namespace App\Orchid\Screens\Catalog;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Illuminate\Support\Number;

class FeedsScreen extends Screen
{
    public $files;
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        $this->files = Storage::disk('public')->files('feeds');
        $feedFiles = collect($this->files)->map(function ($filePath) {
            return [
                'path' => $filePath,
                'name' => pathinfo($filePath, PATHINFO_FILENAME),
                'size' => Storage::disk('public')->size($filePath),
                'last_modified' => Storage::disk('public')->lastModified($filePath),
                'url' => Storage::disk('public')->url($filePath),
            ];
        });

        return ['feed_files' => $feedFiles];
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
        $allFeedNames = [
            [
                'name' => 'avito_feed',
                'title' => 'Авито'
            ]
        ];

        $existingFeeds = $this->getExistingFeeds($allFeedNames);
        $allFeedsAdded = count($existingFeeds) === count($allFeedNames);

        $addButtons = [];

        foreach ($allFeedNames as $feed) {
            $feedExists = in_array($feed['name'], $existingFeeds);

            $addButtons[] = Button::make($feed['title'])
                ->method('addFeed')
                ->parameters(['name' => $feed['name']])
                ->canSee(!$feedExists);
        }

        return [
            DropDown::make('Добавить')
                ->icon('plus-square')
                ->list($addButtons)
                ->canSee(!$allFeedsAdded),
            Button::make('Обновить')
                ->icon('arrow-repeat')
                ->method('updateFeeds')
                ->canSee(count($existingFeeds) > 0)
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::table('feed_files', [
                TD::make('name', 'Название')
                    ->render(function ($file) {
                        return Link::make($file['name'])
                            ->href($file['url'])
                            ->target('_blank')
                            ->icon('eye-fill');
                    }),

                TD::make('actions', 'Действия')
                    ->render(function ($file) {
                        return Group::make([
                            Button::make('Обновить')
                                ->icon('arrow-repeat')
                                ->method('updateFeed', [
                                    'name' => $file['name'],
                                ]),

                            Button::make('Удалить')
                                ->icon('trash')
                                ->confirm("Вы уверены, что хотите удалить фид «{$file['name']}»?")
                                ->method('deleteFeed', [
                                    'name' => $file['name'],
                                    'path' => $file['path'],
                                ])
                        ]);
                    })
                    ->width(10)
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

    private function getExistingFeeds(array $allFeedNames): array
    {
        $existingFeeds = [];

        foreach ($allFeedNames as $feed) {
            $feedName = $feed['name'];

            if ($this->checkFeedInStorage($feedName)) {
                $existingFeeds[] = $feedName;
            }
        }

        return $existingFeeds;
    }

    private function checkFeedInStorage(string $feedName): bool
    {
        foreach ($this->files as $filePath) {
            if (pathinfo($filePath, PATHINFO_FILENAME) === $feedName) {
                return true;
            }
        }

        return false;
    }

    public function deleteFeed($path, $name)
    {
        $disk = Storage::disk('public');
        if (!$disk->exists($path)) {
            Alert::warning("Фид «{$name}» не найден");
            return;
        }

        $deleted = $disk->delete($path);

        if ($deleted) {
            Alert::success("Фид «{$name}» был успешно удален");
        } else {
            Alert::error("Не удалось удалить фид «{$name}»");
        }
    }

    public function addFeed(Request $request)
    {
        $feedName = $request->get('name');

        try {
            $exitCode = Artisan::call('app:generate-xml-feeds', [
                'feed' => $feedName
            ]);

            if ($exitCode === 0) {
                Toast::success("Фид «{$feedName}» создан успешно");
            } else {
                Toast::error("Ошибка при создании фида «{$feedName}»");
            }

        } catch (Exception $e) {
            Toast::error("Ошибка: " . $e->getMessage());
        }
    }

    public function updateFeed(string $name)
    {
        try {
            $exitCode = Artisan::call('app:generate-xml-feeds', [
                'feed' => $name
            ]);

            if ($exitCode === 0) {
                Toast::success("Фид «{$name}» обновлен успешно");
            } else {
                Toast::error("Ошибка при обновлении фида «{$name}»");
            }

        } catch (Exception $e) {
            Toast::error("Ошибка: " . $e->getMessage());
        }
    }

    public function updateFeeds()
    {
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
