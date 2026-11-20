{{-- Phân trang theo giao diện html-bootstrap (nút vuông bo góc, trang hiện tại nền đen) --}}
@if ($paginator->hasPages())
    @php
        $base = 'd-flex align-items-center justify-content-center hb-w-10 hb-h-10 hb-rounded-lg hb-text-sm hb-transition-all hb-duration-200';
        $idle = 'hb-font-bold hb-text-gray-600 hb-hover-bg-gray-200 hb-hover-text-gray-900';
    @endphp
    <nav class="d-flex justify-content-center align-items-center hb-mt-10 hb-mb-6" role="navigation" aria-label="Phân trang">
        <ul class="d-flex align-items-center hb-gap-1_5 list-unstyled mb-0">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="{{ $base }} hb-font-medium hb-text-gray-300 hb-cursor-not-allowed" aria-label="Trang trước"><i data-icon="BsChevronLeft" data-size="14"></i></span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $base }} hb-font-medium hb-text-gray-600 hb-hover-bg-gray-200 hb-hover-text-gray-900" aria-label="Trang trước"><i data-icon="BsChevronLeft" data-size="14"></i></a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="d-flex align-items-center justify-content-center hb-w-10 hb-h-10 hb-text-gray-400 hb-text-sm">...</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="{{ $base }} hb-font-bold hb-bg-gray-900 hb-text-white hb-shadow-md">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="{{ $base }} {{ $idle }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $base }} hb-font-medium hb-text-gray-600 hb-hover-bg-gray-200 hb-hover-text-gray-900" aria-label="Trang sau"><i data-icon="BsChevronRight" data-size="14"></i></a>
                @else
                    <span class="{{ $base }} hb-font-medium hb-text-gray-300 hb-cursor-not-allowed" aria-label="Trang sau"><i data-icon="BsChevronRight" data-size="14"></i></span>
                @endif
            </li>
        </ul>
    </nav>
@endif
