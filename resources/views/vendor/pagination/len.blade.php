@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" style="display:flex;align-items:center;gap:4px;flex-wrap:wrap;">

        @if ($paginator->onFirstPage())
            <span class="lpb lpb-off">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="lpb" rel="prev">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            </a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="lpb lpb-off">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="lpb lpb-active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="lpb">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="lpb" rel="next">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        @else
            <span class="lpb lpb-off">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </span>
        @endif

    </nav>

    <style>
        .lpb {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 7px;
            border-radius: 7px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            color: #4A5068;
            border: 1px solid #E4E7EF;
            background: #FFFFFF;
            font-family: 'Barlow', sans-serif;
            transition: all 0.15s;
        }
        .lpb:hover { border-color: #C8282E; color: #C8282E; }
        .lpb-active { background: #C8282E; border-color: #C8282E; color: #fff !important; }
        .lpb-active:hover { background: #A8212B; border-color: #A8212B; }
        .lpb-off { opacity: 0.35; cursor: default; pointer-events: none; }
    </style>
@endif
