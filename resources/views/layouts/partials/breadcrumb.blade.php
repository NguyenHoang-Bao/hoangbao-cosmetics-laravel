{{-- @include('layouts.partials.breadcrumb', ['items' => [['label' => 'Sản phẩm', 'url' => route('products.index')], ['label' => 'Tên SP']]]) --}}
@php $items = array_merge([['label' => 'Trang chủ', 'url' => route('home')]], $items ?? []); @endphp
<nav aria-label="Breadcrumb" class="hb-text-xs hb-text-gray-500 hb-mb-4 d-flex align-items-center hb-gap-1_5 flex-wrap {{ $class ?? '' }}">
    @foreach($items as $item)
        <div class="d-flex align-items-center hb-gap-1_5">
            @if(!empty($item['url']) && !$loop->last)
                <a href="{{ $item['url'] }}" class="hb-hover-text-rose-600 hb-transition-colors">{{ $item['label'] }}</a>
            @else
                <span class="hb-text-gray-800 fw-medium text-truncate hb-max-w-200px hb-sm-max-w-xs hb-md-max-w-md">{{ $item['label'] }}</span>
            @endif
            @unless($loop->last)
                <span class="hb-text-gray-300 user-select-none">/</span>
            @endunless
        </div>
    @endforeach
</nav>
