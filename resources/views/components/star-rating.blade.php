@if ($rating)
    @for ($i=1; $i<=5; $i = $i + 1)
        {{ $i <= round($rating) ? '★' : '☆' }}
    @endfor
@else
    No rating yet
@endif