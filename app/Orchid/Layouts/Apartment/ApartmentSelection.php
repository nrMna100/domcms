<?php

	namespace App\Orchid\Layouts\Apartment;

    use App\Orchid\Filters\Apartment\ApartmentActiveFilter;
    use App\Orchid\Filters\Apartment\ApartmentAreaFilter;
    use App\Orchid\Filters\Apartment\ApartmentDeadlineFilter;
    use App\Orchid\Filters\Apartment\ApartmentDiscountFilter;
    use App\Orchid\Filters\Apartment\ApartmentEntranceFilter;
    use App\Orchid\Filters\Apartment\ApartmentFinishingTypeFilter;
    use App\Orchid\Filters\Apartment\ApartmentFloorFilter;
    use App\Orchid\Filters\Apartment\ApartmentGroupIdFilter;
    use App\Orchid\Filters\Apartment\ApartmentNumberFilter;
    use App\Orchid\Filters\Apartment\ApartmentPriceFilter;
    use App\Orchid\Filters\Apartment\ApartmentPricePerMeterFilter;
    use App\Orchid\Filters\Apartment\ApartmentPromotionalFilter;
    use App\Orchid\Filters\Apartment\ApartmentRoomCountFilter;
    use App\Orchid\Filters\Apartment\ApartmentStatusFilter;
    use Orchid\Filters\Filter;
    use Orchid\Screen\Layouts\Selection;

    class ApartmentSelection extends Selection
	{
        public $template = self::TEMPLATE_LINE;

        /**
         * @return Filter[]
         */
        public function filters(): iterable
        {
            return [
                ApartmentActiveFilter::class,
                ApartmentAreaFilter::class,
                ApartmentDeadlineFilter::class,
                ApartmentDiscountFilter::class,
                ApartmentEntranceFilter::class,
                ApartmentFinishingTypeFilter::class,
                ApartmentFloorFilter::class,
                ApartmentGroupIdFilter::class,
                ApartmentNumberFilter::class,
                ApartmentPriceFilter::class,
                ApartmentPricePerMeterFilter::class,
                ApartmentPromotionalFilter::class,
                ApartmentRoomCountFilter::class,
                ApartmentStatusFilter::class
            ];
        }
	}
