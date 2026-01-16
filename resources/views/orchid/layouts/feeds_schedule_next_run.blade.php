@php
use Illuminate\Support\Carbon;

Carbon::setLocale('ru');
@endphp

@if($nextRunDate)
    <div class="alert alert-secondary">
        <div class="d-flex justify-content-between align-items-center">
            <span>
                Расписание обновления: <strong>{{ $nextRunDate->format('d.m.Y H:i:s') }}</strong>
            </span>

            <span>
                Следующий запуск: <strong>{{ $nextRunDate->diffForHumans() }}</strong>
            </span>
        </div>
    </div>
@endif
