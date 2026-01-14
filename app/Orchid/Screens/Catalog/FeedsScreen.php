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
                        ->method('addFeed')
                        ->parameters([
                            'name' => 'avito'
                        ])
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
            Layout::table('feeds', [
                TD::make('status_is_active', 'Статус')
                    ->usingComponent(Boolean::class)
                    ->width(10),

                TD::make('name', 'Название'),

                TD::make('updated_at', 'Изменен'),

                TD::make('file_size', 'Размер')
                    ->render(function ($feed) {
                        return $this->formatBytes(
                            $feed->file_size
                        );
                    }),

                TD::make('actions', 'Действия')
                    ->render(function ($feed) {
                        $label = $feed->status_is_active ? 'Включен' : 'Выключен';
                        $icon = $feed->status_is_active ? 'toggle-on' : 'toggle-off';

                        return Group::make([
                            Link::make('Просмотреть')
                                ->icon('eye-fill')
                                ->href(Storage::disk('public')->url($feed->path))
                                ->target('_blank'),

                            Button::make($label)
                                ->icon($icon)
                                ->method('toggleFeedStatus')
                                ->parameters([
                                    'id' => $feed->id,
                                ]),

                            Button::make('Обновить')
                                ->icon('arrow-repeat')
                                ->method('updateFeed', [
                                    'id' => $feed->id,
                                ]),

                            Button::make('Удалить')
                                ->icon('trash')
                                ->confirm("Вы уверены, что хотите удалить фид «{$feed->name}»?")
                                ->method('deleteFeed', [
                                    'id' => $feed->id,
                                ])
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

        Storage::disk('public')->delete($feed->path);
        $feed->delete();

        Alert::success("Фид «{$feed->name}» был успешно удален");
    }

    public function addFeed(Request $request)
    {
        Artisan::call('app:generate-xml-feeds', ['feed' => $request->get('name')]);
    }

    public function updateFeed($id)
    {
        $feed = Feed::find($id);

        Artisan::call('app:generate-xml-feeds', ['feed' => $feed->name]);
    }

    public function updateFeeds()
    {
        Artisan::call('app:generate-xml-feeds');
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
