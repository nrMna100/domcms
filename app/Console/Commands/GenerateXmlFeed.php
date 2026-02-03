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
            $this->createCianFeed($apartments);
            $this->createYandexFeed($apartments);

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

    public static function isAlreadyRunning(): bool
    {
        return (bool)CommandExecution::where('name', 'feed_generation_running')->first()?->is_running;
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

            /* */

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

            /* */

            xmlwriter_end_element($xw);
        }

        xmlwriter_end_element($xw);
        xmlwriter_end_document($xw);

        if ($validApartments === 0) {
            $this->error('No valid apartments for Avito feed');
            return false;
        }

        Storage::disk('public')->put("feeds/{$feed_name}.xml", xmlwriter_output_memory($xw));

        $this->info("Generated {$validApartments} items");
        return true;
    }

    private function createYandexFeed(Collection $apartments): bool
    {
        $feed_name = 'yandex_feed';

        $xw = xmlwriter_open_memory();
        xmlwriter_set_indent($xw, true);
        xmlwriter_set_indent_string($xw, '  ');

        xmlwriter_start_document($xw, '1.0', 'UTF-8');

        // Корневой элемент с namespace
        xmlwriter_start_element($xw, 'realty-feed');
        xmlwriter_start_attribute($xw, 'xmlns');
        xmlwriter_text($xw, 'http://webmaster.yandex.ru/schemas/feed/realty/2010-06');
        xmlwriter_end_attribute($xw);

        // Дата генерации фида
        xmlwriter_start_element($xw, 'generation-date');
        xmlwriter_text($xw, date('Y-m-d\TH:i:s') . '+03:00'); // Москва GMT+3
        xmlwriter_end_element($xw);

        $validApartments = 0;

        foreach ($apartments as $apartment) {
            if (!$this->isValidApartmentForYandex($apartment)) {
                continue;
            }

            $validApartments++;

            xmlwriter_start_element($xw, 'offer');

//            xmlwriter_start_attribute($xw, 'internal-id');
//            xmlwriter_text($xw, (string)$apartment->id);
//            xmlwriter_end_attribute($xw);

            xmlwriter_start_element($xw, 'type');
            xmlwriter_text($xw, 'продажа');
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'property-type');
            xmlwriter_text($xw, 'жилая');
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'category');
            xmlwriter_text($xw, 'квартира');
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'country');
            xmlwriter_text($xw, 'Россия');
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'creation-date');
            xmlwriter_text($xw, date('Y-m-d\TH:i:s') . '+03:00');
            xmlwriter_end_element($xw);

            // Location start
            xmlwriter_start_element($xw, 'location');

            xmlwriter_start_element($xw, 'address');
            xmlwriter_text($xw, $apartment->building->feed->cian_address);
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'latitude');
            xmlwriter_text($xw, $apartment->building->feed->cian_lat_coord);
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'longitude');
            xmlwriter_text($xw, $apartment->building->feed->cian_lng_coord);
            xmlwriter_end_element($xw);

            // Location end


            xmlwriter_end_element($xw);
        }


        xmlwriter_end_element($xw);
        xmlwriter_end_document($xw);

        if ($validApartments === 0) {
            $this->error('No valid apartments for Yandex feed');
            return false;
        }

        Storage::disk('public')->put("feeds/{$feed_name}.xml", xmlwriter_output_memory($xw));

        $this->info("Yandex: Generated {$validApartments} items");
        return true;
    }
    private function createCianFeed(Collection $apartments): bool
    {
        $feed_name = 'cian_feed';

        $cian_development_name = Settings::where('name', 'cian_development_name')->first()?->string_value;
        $cian_development_id = Settings::where('name', 'cian_development_id')->first()?->int_value;

        if (is_null($cian_development_name)) {
            $this->error('Cian development name not found');
            return false;
        }

        if (is_null($cian_development_id)) {
            $this->error('Cian development ID not found');
            return false;
        }

        $xw = xmlwriter_open_memory();
        xmlwriter_set_indent($xw, true);
        xmlwriter_set_indent_string($xw, '  ');

        xmlwriter_start_document($xw, '1.0', 'UTF-8');

        xmlwriter_start_element($xw, 'Feed');

        xmlwriter_start_element($xw, 'Feed_Version');
        xmlwriter_text($xw, '2');
        xmlwriter_end_element($xw);

        $validApartments = 0;

        foreach ($apartments as $apartment) {
            if (!$this->isValidApartmentForCian($apartment)) {
                continue;
            }

            $validApartments++;

            xmlwriter_start_element($xw, 'Object');

            xmlwriter_start_element($xw, 'Category');
            xmlwriter_text($xw, 'newBuildingFlatSale');
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'ExternalId');
            xmlwriter_text($xw, $apartment->feed->cian_external_id);
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'Address');
            xmlwriter_text($xw, $apartment->building->feed->cian_address);
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'FlatRoomsCount');
            xmlwriter_text($xw, $apartment->feed->cian_flat_rooms_count);
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'TotalArea');
            xmlwriter_text($xw, $apartment->area);
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'FloorNumber');
            xmlwriter_text($xw, $apartment->feed->cian_floor_number);
            xmlwriter_end_element($xw);

            // Coordinates start
            xmlwriter_start_element($xw, 'Coordinates');

            xmlwriter_start_element($xw, 'Lat');
            xmlwriter_text($xw, $apartment->building->feed->cian_lat_coord);
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'Lng');
            xmlwriter_text($xw, $apartment->building->feed->cian_lng_coord);
            xmlwriter_end_element($xw);

            xmlwriter_end_element($xw);
            // Coordinates end

            // Phones start
            xmlwriter_start_element($xw, 'Phones');
            xmlwriter_start_element($xw, 'PhoneSchema');

            xmlwriter_start_element($xw, 'CountryCode');
            xmlwriter_text($xw, $apartment->building->feed->cian_phone_country_code);
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'Number');
            xmlwriter_text($xw, $apartment->building->feed->cian_phone_number);
            xmlwriter_end_element($xw);

            xmlwriter_end_element($xw);
            xmlwriter_end_element($xw);
            // Phones end

            // BargainTerms start
            xmlwriter_start_element($xw, 'BargainTerms');

            xmlwriter_start_element($xw, 'Price');
            xmlwriter_text($xw, $apartment->price);
            xmlwriter_end_element($xw);

            xmlwriter_end_element($xw);
            // BargainTerms end

            // Building start
            xmlwriter_start_element($xw, 'Building');

            xmlwriter_start_element($xw, 'Name');
            xmlwriter_text($xw, "Дом {$apartment->building->number}");
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'FloorsCount');
            xmlwriter_text($xw, $apartment->building->floors);
            xmlwriter_end_element($xw);

            xmlwriter_end_element($xw);
            // Building end

            // Booking start
            xmlwriter_start_element($xw, 'Booking');

            xmlwriter_start_element($xw, 'Status');
            xmlwriter_text($xw, $apartment->feed->cian_booking_status);
            xmlwriter_end_element($xw);

            xmlwriter_end_element($xw);
            // Booking end

            // JKSchema start
            xmlwriter_start_element($xw, 'JKSchema');

            xmlwriter_start_element($xw, 'Name');
            xmlwriter_text($xw, $cian_development_name);
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'Id');
            xmlwriter_text($xw, $cian_development_id);
            xmlwriter_end_element($xw);

            // House start
            xmlwriter_start_element($xw, 'House');

            xmlwriter_start_element($xw, 'Id');
            xmlwriter_text($xw, $apartment->building->feed->cian_building_id);
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'Name');
            xmlwriter_text($xw, $apartment->building->feed->cian_building_name);
            xmlwriter_end_element($xw);

            xmlwriter_end_element($xw);
            // House end

            xmlwriter_end_element($xw);
            // JKSchema end

            xmlwriter_end_element($xw);
        }

        xmlwriter_end_element($xw);
        xmlwriter_end_document($xw);

        if ($validApartments === 0) {
            $this->error('No valid apartments for Cian feed');
            return false;
        }

        Storage::disk('public')->put("feeds/{$feed_name}.xml", xmlwriter_output_memory($xw));

        $this->info("Cian: Generated {$validApartments} items");
        return true;
    }

    private function setRunningStatus(bool $isRunning): void
    {
        CommandExecution::updateOrCreate(
            ['name' => 'feed_generation_running'],
            ['is_running' => $isRunning]
        );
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
            if (is_null($field)) return false;
        }

        return true;
    }

    private function isValidApartmentForCian($apartment): bool
    {
        $required = [
            $apartment->price,
            $apartment->area,
            $apartment->building?->floors,
            $apartment->building?->number,
            $apartment->feed?->cian_flat_rooms_count,
            $apartment->feed?->cian_floor_number,
            $apartment->feed?->cian_booking_status,
            $apartment->building?->feed?->cian_address,
            $apartment->building?->feed?->cian_lat_coord,
            $apartment->building?->feed?->cian_lng_coord,
            $apartment->feed?->cian_external_id,
            $apartment->building?->feed?->cian_phone_number,
            $apartment->building?->feed?->cian_phone_country_code,
            $apartment->building?->feed?->cian_building_id,
            $apartment->building?->feed?->cian_building_name,
        ];

        foreach ($required as $field) {
            if (is_null($field)) return false;
        }

        return true;
    }

    private function isValidApartmentForYandex($apartment): bool
    {
        $required = [
            $apartment->created_at,
        ];

        foreach ($required as $field) {
            if (is_null($field)) return false;
        }

        return true;
    }
}
