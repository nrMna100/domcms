@php
    use App\Helpers\BuildingGrid;
@endphp

<div class="d-flex gap-3 mb-5">
    <span class="legend d-flex gap-1 align-items-center legend--status--available">Свободно</span>

    <span class="legend d-flex gap-1 align-items-center legend--status--booked">Бронь</span>

    <span class="legend d-flex gap-1 align-items-center legend--status--sold">Продано</span>
</div>

<div class="d-flex gap-5 overflow-x-auto">
    @foreach($apartments_by_entrances as $entrance => $floors)
        <div class="">
            <p class="fs-6 fw-medium text-center">
                {{ "Подъезд $entrance"  }}
            </p>

            <div class="d-flex flex-column gap-2">
                @foreach($floors as $floor => $cells)
                    <div class="d-flex gap-4 align-items-center">
                        <span class="floor-number text-end">
                           {{ $floor }}
                        </span>

                        <div class="d-flex gap-2">
                            @foreach($cells as $cell)
                                <a
                                    class="apartment-cell btn btn-{{BuildingGrid::getCellColorByStatus($cell->status)}}"
                                    href="{{ route('catalog.apartment.edit', [$building_id, $cell->id]) }}"
                                    data-bs-toggle="tooltip"
                                    data-bs-html="true"
                                    data-bs-custom-class="cell-tooltip"
                                    data-bs-title="
                                    <div class='cell-tooltip d-flex flex-column gap-1 align-items-start'>
                                        <div class='d-flex gap-2 justify-content-between w-100'>
                                            <span>
                                                {{ BuildingGrid::getCellName($cell, true) }}
                                            </span>

                                            <span class='fw-medium'>
                                               {{ '№' . $cell->number }}
                                            </span>
                                        </div>

                                        @if($cell->discount > 0)
                                            <div class='d-flex flex-column align-items-start'>
                                                <span class='fs-6 fw-bolder'>
                                                    {{ BuildingGrid::format_price($cell->price * (1 - $cell->discount / 100)) }}
                                                </span>

                                                <del class='text-body-secondary'>
                                                    {{ BuildingGrid::format_price($cell->price) }}
                                                </del>
                                            </div>
                                        @else
                                            <span class='fs-6 fw-bolder'>
                                                {{ BuildingGrid::format_price($cell->price) }}
                                            </span>
                                        @endif

                                        @if($cell->area > 0)
                                            <span>
                                                {{ 'Площадь — ' . $cell->area . ' м²' }}
                                            </span>
                                        @endif
                                    </div>"
                                >
                                    {{ BuildingGrid::getCellName($cell) }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    @endforeach
</div>

<style>
    .cell-tooltip {
        --bs-tooltip-bg:  var(--bs-white, #fff);
        --bs-tooltip-color: var(--bs-black, #000);
        --bs-tooltip-opacity: 1;
    }

    .cell-tooltip  .tooltip-inner {
        width: 12rem;
    }

    .apartment-cell {
        width: 2.5rem;
        height: 2.5rem;
        justify-content: center;
    }

    .floor-number {
        width: 1.5rem;
    }

    .legend::before {
        content: '';
        width: 1rem;
        height: 1rem;
        border-radius: 2px;
    }

    .legend--status--available::before {
        background-color: var(--bs-success, #28a745);
    }

    .legend--status--booked::before {
        background-color: var(--bs-warning, #ffc107);
    }

    .legend--status--sold::before {
        background-color: var(--bs-secondary, #6c757d);
    }
</style>
