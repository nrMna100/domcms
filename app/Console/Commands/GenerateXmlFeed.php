<?php

namespace App\Console\Commands;

use App\Models\Apartment;
use App\Models\CommandExecution;
use App\Models\Settings;
use Exception;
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
    protected $signature = 'app:generate-xml-feeds';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate XML feeds';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        try {
            if (self::isAlreadyRunning()) {
                $this->error('Feed generation is already running');
                return 1;
            }

            $this->setRunningStatus(true);

            $apartments = Apartment::where('type', 'apartment')->get();

            if ($apartments->isEmpty()) {
                $this->error('No apartments found');
                $this->setRunningStatus(false);
                return 1;
            }

            $this->createAvitoXml($apartments);

            $this->setRunningStatus(false);
            $this->info('Feed generated successfully');
            return 0;
        } catch (Exception $e) {
            $this->setRunningStatus(false);
            $this->error('Error: ' . $e->getMessage());
            Log::error('Feed generation failed', ['error' => $e->getMessage()]);
            return 1;
        }
    }

    private function createAvitoXml(Collection $apartments): bool
    {
        $feed_name = 'avito_feed';
        $new_development_id = Settings::where('name', 'avito_new_development_id')->first()?->int_value;

        if (is_null($new_development_id)) {
            $this->error('New development ID not found');
            return false;
        }

        $xw = xmlwriter_open_memory();
        xmlwriter_set_indent($xw, 1);
        xmlwriter_set_indent_string($xw, ' ');

        xmlwriter_start_document($xw, '1.0', 'UTF-8');

        xmlwriter_start_element($xw, 'Ads');
        xmlwriter_start_attribute($xw, 'formatVersion');
        xmlwriter_text($xw, '3');
        xmlwriter_end_attribute($xw);

        xmlwriter_start_attribute($xw, 'target');
        xmlwriter_text($xw, 'Avito.ru');
        xmlwriter_end_attribute($xw);

        $validApartments = 0;

        foreach ($apartments as $apartment) {
            if (!$this->isValidApartmentForAvito($apartment)) {
                continue;
            }

            $validApartments++;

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

        if ($validApartments === 0) {
            $this->error('No valid apartments for feed');
            return false;
        }

        Storage::disk('public')->put("feeds/{$feed_name}.xml", xmlwriter_output_memory($xw));

        $this->info("Generated {$validApartments} items");
        return true;
    }

    private function setRunningStatus(bool $isRunning): void
    {
        CommandExecution::updateOrCreate(
            ['name' => 'feed_generation_running'],
            ['is_running' => $isRunning]
        );
    }

    public static function isAlreadyRunning(): bool
    {
        return (bool)CommandExecution::where('name', 'feed_generation_running')->first()?->is_running;
    }

    private function isValidApartmentForAvito($apartment): bool
    {
        $required = [
            $apartment->id,
            $apartment->price,
            $apartment->floor,
            $apartment->room_count,
            $apartment->area,
            $apartment->feed?->avito_status,
            $apartment->feed?->avito_descr,
            $apartment->feed?->avito_decoration,
            $apartment->building?->feed?->avito_house_type,
            $apartment->building?->floors,
        ];

        foreach ($required as $field) {
            if (is_null($field)) {
                return false;
            }
        }

        return true;
    }
}
