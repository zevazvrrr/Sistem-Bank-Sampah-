@if ($paginator->hasPages())
    <nav class="bs-pagination-wrap" role="navigation" aria-label="Navigasi Halaman">
        <div class="bs-pagination-info">
            Menampilkan <strong>{{ $paginator->firstItem() ?? 0 }}</strong>–<strong>{{ $paginator->lastItem() ?? 0 }}</strong> dari <strong>{{ $paginator->total() }}</strong> data
        </div>

        <ul class="bs-pagination">
            {{-- Tombol Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <li class="disabled" aria-disabled="true">
                    <span class="bs-page-link">&lsaquo; Sebelumnya</span>
                </li>
            @else
                <li>
                    <a class="bs-page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">&lsaquo; Sebelumnya</a>
                </li>
            @endif

            {{-- Nomor Halaman --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="disabled" aria-disabled="true">
                        <span class="bs-page-link">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="active" aria-current="page">
                                <span class="bs-page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li>
                                <a class="bs-page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Tombol Berikutnya --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a class="bs-page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya &rsaquo;</a>
                </li>
            @else
                <li class="disabled" aria-disabled="true">
                    <span class="bs-page-link">Berikutnya &rsaquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
