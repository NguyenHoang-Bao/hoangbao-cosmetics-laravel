{{-- Thông báo flash (success / error) nổi góc trên phải --}}
@if(session('success') || session('error'))
    <div class="hb-flash-wrap">
        @if(session('success'))
            <div data-flash class="hb-flash hb-flash-success">
                <i data-icon="BsCheckCircleFill" data-size="18"></i>
                <span>{{ session('success') }}</span>
                <button type="button" data-flash-close aria-label="Đóng"><i data-icon="X" data-size="16"></i></button>
            </div>
        @endif
        @if(session('error'))
            <div data-flash class="hb-flash hb-flash-error">
                <i data-icon="AlertCircle" data-size="18"></i>
                <span>{{ session('error') }}</span>
                <button type="button" data-flash-close aria-label="Đóng"><i data-icon="X" data-size="16"></i></button>
            </div>
        @endif
    </div>
@endif
