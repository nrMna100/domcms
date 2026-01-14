<?php

namespace App\Orchid\Screens\Catalog;

use App\Http\Middleware\ShareCommonData;
use App\Models\Feed;
use App\Models\Field;
use App\Models\ProductStockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\Boolean;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Color;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class FeedsScreen extends Screen
{
    public $feeds;
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        $storageFiles = Storage::disk('public')->files('feeds');

        return [
            'feeds' => Feed::all(),
            'storage_files' => $storageFiles,
        ];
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
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        $allFeedNames = ['avito'];
        $allFeedsAdded = Feed::whereIn('name', $allFeedNames)->count() === count($allFeedNames);

        return [
            DropDown::make('Добавить')
                ->icon('plus-square')
                ->list([
                    Button::make('Авито')
                        ->method('addAvitoFeed')
                        ->canSee(!Feed::where('name', 'avito')->exists()),
                ])
                ->canSee(!$allFeedsAdded),
            Button::make('Обновить')
                ->icon('arrow-repeat')
                ->method('updateFeeds')
            ->canSee($this->feeds->isNotEmpty())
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
//            Layout::table('feeds', [
//                TD::make('status_is_active', 'Статус')
//                    ->usingComponent(Boolean::class)
//                    ->width(10),
//                TD::make('name', 'Название'),
//                TD::make('file_size', 'Размер'),
//                TD::make('actions', 'Действия')
//                    ->render(function ($feed) {
//                        $label = $feed->status_is_active ? 'Включен' : 'Выключен';
//                        $icon = $feed->status_is_active ? 'toggle-on' : 'toggle-off';
//
//                        return Group::make([
//                            Link::make('Просмотреть')
//                                ->icon('eye-fill')
//                                ->href($feed->path),
//                            Button::make($label)
//                                ->icon($icon)
//                                ->method('toggleFeedStatus')
//                                ->parameters([
//                                    'id' => $feed->id,
//                                ]),
//                            Button::make('Удалить')
//                                ->icon('trash')
//                                ->confirm("Вы уверены, что хотите удалить фид «{$feed->name}»?")
//                                ->method('deleteFeed', [
//                                    'id' => $feed->id,
//                                ])
//                        ]);
//                    })
//                    ->width(10)
//                    ->alignRight()
//            ])
            Layout::table('storage_files', [
                TD::make('name', 'Имя файла')
                    ->render(function ($filePath) {
                        $fileName = basename($filePath);
                        $fileUrl = Storage::disk('public')->url($filePath);

                        return Link::make($fileName)
                            ->href($fileUrl)
                            ->target('_blank');
                    }),

                TD::make('size', 'Размер')
                    ->render(function ($filePath) {
                        return $this->formatBytes(
                            Storage::disk('public')->size($filePath)
                        );
                    }),

                TD::make('modified', 'Изменен')
                    ->render(function ($filePath) {
                        $timestamp = Storage::disk('public')->lastModified($filePath);
                        return date('d.m.Y H:i', $timestamp);
                    }),

                TD::make('actions', 'Действия')
                    ->render(function ($filePath) {
                        return Group::make([
                            Link::make('Просмотреть')
                                ->href(Storage::disk('public')->url($filePath))
                                ->target('_blank')
                                ->icon('eye-fill'),
                        ]);
                    })
                    ->width(10)
                    ->alignRight()
            ])
        ];
    }

    public function deleteFeed($id)
    {
        $feed = Feed::find($id);
        $feed->delete();

        Alert::success("Фид «{$feed->name}» был успешно удален");
    }

    public function addAvitoFeed()
    {
        Log::info('2332');
        Artisan::call('app:generate-xml-feeds');
    }

    public function updateFeeds()
    {
//        $active_feeds = Feed::where('status_is_active', 1)->get();
//
//        if ($active_feeds->isNotEmpty()) {
            Log::info('2332');
            Artisan::call('app:generate-xml-feeds');
//        }

    }

    public function toggleFeedStatus(Request $request):void
    {
        $feed = Feed::find($request->get('id'));

        $feed->update(['status_is_active' => !$feed->status_is_active]);

        Toast::success('Статус изменен успешно');
    }

    private function formatBytes($bytes, $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
