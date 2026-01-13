<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class GenerateAvitoXmlFeed extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-avito-xml-feed';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate Avito XML feed';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $listings = [
            (object)[
                'id' => 'unique_id_123',
                'description' => 'Новая, просторная, светлая и уютная квартира с ремонтом...',
                'price' => 5000000,
                'house_type' => 'Кирпичный',
                'floor' => 5,
                'floors_total' => 16,
                'rooms' => '2',
                'square' => 65.5,
                'status' => 'Квартира',
                'new_development_id' => '23597',
                'property_rights' => 'Собственник',
                'decoration' => 'Чистовая',
                'has_html_description' => false,

                // Optional fields
                'address' => 'Москва, ул. Ленина, 1',
                'latitude' => '55.7558',
                'longitude' => '37.6173',
                'images' => [
                    (object)['url' => 'https://example.com/image1.jpg'],
                    (object)['url' => 'https://example.com/image2.jpg']
                ]
            ]
        ];

        if (!empty($listings)) {
            $this->createXml($listings);
        }
    }

    private function createXml(array $listings):void
    {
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

        foreach ($listings as $listing) {
            xmlwriter_start_element($xw, 'Ad');

            // Required: Unique ID
            xmlwriter_start_element($xw, 'Id');
            xmlwriter_text($xw, $listing->id);
            xmlwriter_end_element($xw);

            // Required: Description (can be wrapped in CDATA)
            xmlwriter_start_element($xw, 'Description');

            // If description contains HTML, wrap in CDATA
            if ($listing->has_html_description ?? false) {
                xmlwriter_start_cdata($xw);
                xmlwriter_text($xw, $listing->description);
                xmlwriter_end_cdata($xw);
            } else {
                xmlwriter_text($xw, $listing->description);
            }

            xmlwriter_end_element($xw);

            // Required: Category (Квартиры)
            xmlwriter_start_element($xw, 'Category');
            xmlwriter_text($xw, 'Квартиры');
            xmlwriter_end_element($xw);

            // Required: Operation Type (Продам)
            xmlwriter_start_element($xw, 'OperationType');
            xmlwriter_text($xw, 'Продам');
            xmlwriter_end_element($xw);

            // Required: Price (integer)
            xmlwriter_start_element($xw, 'Price');
            xmlwriter_text($xw, (int)$listing->price);
            xmlwriter_end_element($xw);

            // Required: Market Type (Новостройка)
            xmlwriter_start_element($xw, 'MarketType');
            xmlwriter_text($xw, 'Новостройка');
            xmlwriter_end_element($xw);

            // Required: House Type (one of 6 options)
            xmlwriter_start_element($xw, 'HouseType');
            xmlwriter_text($xw, $listing->house_type); // e.g., 'Кирпичный'
            xmlwriter_end_element($xw);

            // Required: Floor (integer)
            xmlwriter_start_element($xw, 'Floor');
            xmlwriter_text($xw, (int)$listing->floor);
            xmlwriter_end_element($xw);

            // Required: Floors in building (integer)
            xmlwriter_start_element($xw, 'Floors');
            xmlwriter_text($xw, (int)$listing->floors_total);
            xmlwriter_end_element($xw);

            // Required: Rooms (one of 12 options)
            xmlwriter_start_element($xw, 'Rooms');
            xmlwriter_text($xw, $listing->rooms); // e.g., '1', 'Студия'
            xmlwriter_end_element($xw);

            // Required: Square (10-5000, decimal)
            xmlwriter_start_element($xw, 'Square');
            xmlwriter_text($xw, $listing->square);
            xmlwriter_end_element($xw);

            // Required: Status (Квартира or Апартаменты)
            xmlwriter_start_element($xw, 'Status');
            xmlwriter_text($xw, $listing->status); // 'Квартира' or 'Апартаменты'
            xmlwriter_end_element($xw);

            // Required for new developments: NewDevelopmentId
            xmlwriter_start_element($xw, 'NewDevelopmentId');
            xmlwriter_text($xw, $listing->new_development_id);
            xmlwriter_end_element($xw);

            // Required: Property Rights
            xmlwriter_start_element($xw, 'PropertyRights');
            xmlwriter_text($xw, $listing->property_rights); // 'Собственник', 'Посредник', 'Застройщик'
            xmlwriter_end_element($xw);

            // Required: Decoration
            xmlwriter_start_element($xw, 'Decoration');
            xmlwriter_text($xw, $listing->decoration); // 'Без отделки', 'Предчистовая', 'Чистовая'
            xmlwriter_end_element($xw);

            xmlwriter_end_element($xw); // End Ad
        }

        xmlwriter_end_element($xw); // End Ads
        xmlwriter_end_document($xw);

        Storage::disk('public')->put('feeds/avito_feed.xml', xmlwriter_output_memory($xw));
    }
}
