<nav class="breadcrumbs container" aria-label="Kruimelpad">
    <a href="{{ site_url() }}">Home</a>
    @foreach ($items as $item)
        <i class="ph ph-caret-right" aria-hidden="true"></i>
        @if (! $loop->last && ! empty($item['url']))
            <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
        @else
            <span aria-current="page">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
