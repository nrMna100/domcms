<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class GenerateXmlFeed extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-xml-feed';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        // Получаем все необходимые данные из базы и формируем XML
        $offers = [];

        if (!empty($offers)) {
            $this->createOzonXml($offers);
        }
    }

    private function createOzonXml(array $offers):void
    {
        $xw = xmlwriter_open_memory();
        xmlwriter_set_indent($xw, 1);
        xmlwriter_set_indent_string($xw, ' ');

        xmlwriter_start_document($xw, '1.0', 'UTF-8');
        xmlwriter_start_element($xw, 'yml_catalog');
        xmlwriter_start_element($xw, 'shop');

        // Offers
        xmlwriter_start_element($xw, 'offers');

        foreach ($offers as $offer) {
            xmlwriter_start_element($xw, 'offer');
            xmlwriter_start_attribute($xw, 'id');
            xmlwriter_text($xw, $offer->sku);
            xmlwriter_end_attribute($xw);

            xmlwriter_start_element($xw, 'price');
            xmlwriter_text($xw, $offer->price);
            xmlwriter_end_element($xw);

            xmlwriter_start_element($xw, 'outlets');
            foreach ($offer->locations as $location) {
                xmlwriter_start_element($xw, 'outlet');
                xmlwriter_start_attribute($xw, 'warehouse_name');
                xmlwriter_text($xw, $location->code);
                xmlwriter_end_attribute($xw);
                xmlwriter_start_attribute($xw, 'instock');
                xmlwriter_text($xw, $location->count);
                xmlwriter_end_attribute($xw);
                xmlwriter_end_element($xw);
            }
            xmlwriter_end_element($xw);
            xmlwriter_end_element($xw);
        }

        // End offers
        xmlwriter_end_element($xw);

        xmlwriter_end_element($xw);
        xmlwriter_end_element($xw);
        xmlwriter_end_document($xw);

        Storage::disk('public')->put('feeds/ozon_feed.xml', xmlwriter_output_memory($xw));
    }
}
