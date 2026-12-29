@php
    $starRating = max(0, min(5, (float) ($rating ?? 0)));
    $starPath = 'M12 2.6l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.4l-5.8 3.1 1.1-6.5L2.6 9.4l6.5-.9L12 2.6Z';
@endphp
<span class="stars {{ isset($size) ? 'stars-'.$size : '' }}" role="img" aria-label="Note de {{ number_format($starRating, 1, ',', ' ') }} sur 5">
    @for($i = 1; $i <= 5; $i++)
        @php $fill = max(0, min(1, $starRating - ($i - 1))) * 100; @endphp
        <span class="star" aria-hidden="true">
            <svg viewBox="0 0 24 24" focusable="false"><path d="{{ $starPath }}"/></svg>
            @if($fill > 0)
                <span class="star-fill" style="width: {{ round($fill, 1) }}%">
                    <svg viewBox="0 0 24 24" focusable="false"><path d="{{ $starPath }}"/></svg>
                </span>
            @endif
        </span>
    @endfor
</span>
