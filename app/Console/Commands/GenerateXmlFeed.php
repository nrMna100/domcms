<?php

namespace App\Console\Commands;

use App\Models\Apartment;
use App\Models\Feed;
use App\Models\Settings;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class GenerateXmlFeed extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-xml-feeds {feed?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate XML feeds';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $apartments = Apartment::where('type', 'apartment')->get();

        if (empty($apartments)) return;

        switch ($this->argument('feed')) {
            case 'avito':
                $this->createAvitoXml($apartments);
                break;
            default:
                $this->createAvitoXml($apartments);
        }
    }

    private function createAvitoXml(Collection $apartments):void
    {
        $new_development_id = Settings::where('name', 'avito_new_development_id')->first()?->int_value;
        if (is_null($new_development_id)) {
           return;
        }

        $feed = Feed::where('name', 'avito');
        if($feed->exists() && !$feed->first()->status_is_active) {
            return;
        }

        $xw = xmlwriter_open_memory();
        xmlwriter_set_indent($xw, 1);
        xmlwriter_set_indent_string($xw, ' ');

        xmlwriter_start_document($xw, '1.0', 'UTF-8');

        // Root element with required attributes
        xmlwriter_start_element($xw, 'Ads');
        xmlwriter_start_attribute($xw, 'formatVersion');
        xmlwriter_text($xw, '3');
        xmlwriter_end_attribute($xw);

        xmlwriter_start_attribute($xw, 'target');
        xmlwriter_text($xw, 'Avito.ru');
        xmlwriter_end_attribute($xw);

        foreach ($apartments as $apartment) {
            if (is_null($apartment->id)) continue;
            if (is_null($apartment->price)) continue;
            if (is_null($apartment->floor)) continue;
            if (is_null($apartment->room_count)) continue;
            if (is_null($apartment->area)) continue;

            if (is_null($apartment->feed?->avito_status)) continue;
            if (is_null($apartment->feed?->avito_descr)) continue;
            if (is_null($apartment->feed?->avito_decoration)) continue;

            if (is_null($apartment->building?->feed?->avito_house_type)) continue;
            if (is_null($apartment->building?->floors)) continue;


            xmlwriter_start_element($xw, 'Ad');

            /* */

            xmlwriter_start_element($xw, 'Id');
            xmlwriter_text($xw, $apartment->id);
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'Price');
            xmlwriter_text($xw, $apartment->price);
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'Floor');
            xmlwriter_text($xw, $apartment->floor);
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'Rooms');
            xmlwriter_text($xw, $apartment->room_count === 0 ? 'Студия' : $apartment->room_count);
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'Square');
            xmlwriter_text($xw, $apartment->area);
            xmlwriter_end_element($xw);

            /* */

            xmlwriter_start_element($xw, 'Status');
            xmlwriter_text($xw, $apartment->feed->avito_status);
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'Description');
            xmlwriter_start_cdata($xw);
            xmlwriter_text($xw, $apartment->feed->avito_descr);
            xmlwriter_end_cdata($xw);
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'Decoration');
            xmlwriter_text($xw, $apartment->feed->avito_decoration);
            xmlwriter_end_element($xw);

            /* */

            xmlwriter_start_element($xw, 'HouseType');
            xmlwriter_text($xw, $apartment->building->feed->avito_house_type);
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'Floors');
            xmlwriter_text($xw, $apartment->building->floors);
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'NewDevelopmentId');
            xmlwriter_text($xw, $new_development_id);
            xmlwriter_end_element($xw);

            /**/

            xmlwriter_start_element($xw, 'Category');
            xmlwriter_text($xw, 'Квартиры');
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'OperationType');
            xmlwriter_text($xw, 'Продам');
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'MarketType');
            xmlwriter_text($xw, 'Новостройка');
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'PropertyRights');
            xmlwriter_text($xw, 'Застройщик');
            xmlwriter_end_element($xw);

            /**/

            xmlwriter_end_element($xw);
        }

        xmlwriter_end_element($xw);
        xmlwriter_end_document($xw);

        $file_path = 'feeds/avito_feed.xml';
        Storage::disk('public')->put($file_path, xmlwriter_output_memory($xw));

        $this->createOrUpdateFeedRecord($file_path);
    }


    private function createOrUpdateFeedRecord(string $filePath): void
    {

        // Check if file exists
        if (!Storage::disk('public')->exists($filePath)) {
            Log::error('Feed file not found at: ' . $filePath);
            return;
        }

        // Get file info
        $fileSize = Storage::disk('public')->size($filePath);
//        $lastModified = Storage::disk('public')->lastModified($filePath);

        $feed = Feed::firstOrCreate(
            ['name' => 'avito'],
            [
                'name' => 'avito',
                'path' => $filePath,
                'status_is_active' => true,
            ]
        );

// Always update file_size (whether new or existing)
        $feed->file_size = $fileSize;
        $feed->save();
    }
}
