{{-- Widget chatbot tư vấn (góc phải dưới). API: GET/POST /chat — xem Customer\ChatController --}}
@php($chatHotline = preg_replace('/\D+/', '', (string) config('shop.hotline')))
<div id="hb-chat"
     class="hb-chat"
     data-index-url="{{ route('chat.index') }}"
     data-send-url="{{ route('chat.send') }}">

    <section id="hb-chat-panel" class="hb-chat-panel" role="dialog" aria-modal="false"
             aria-labelledby="hb-chat-title" aria-hidden="true">
        <header class="hb-chat-head">
            <span class="hb-chat-avatar" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 16 16" fill="currentColor">
                    <path d="M7.657 6.247c.11-.33.576-.33.686 0l.645 1.937a2.89 2.89 0 0 0 1.829 1.828l1.936.645c.33.11.33.576 0 .686l-1.937.645a2.89 2.89 0 0 0-1.828 1.829l-.645 1.936a.361.361 0 0 1-.686 0l-.645-1.937a2.89 2.89 0 0 0-1.828-1.828l-1.937-.645a.361.361 0 0 1 0-.686l1.937-.645a2.89 2.89 0 0 0 1.828-1.828zM3.794 1.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387A1.73 1.73 0 0 0 4.593 5.69l-.387 1.162a.217.217 0 0 1-.412 0L3.407 5.69A1.73 1.73 0 0 0 2.31 4.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387A1.73 1.73 0 0 0 3.407 2.31zM10.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.16 1.16 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.16 1.16 0 0 0-.732-.732L9.1 2.137a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732z"/>
                </svg>
            </span>
            <div class="hb-chat-head-text">
                <h2 id="hb-chat-title">Trợ lý Shop Cosmetics</h2>
                <p><span class="hb-chat-online" aria-hidden="true"></span> Tư vấn mỹ phẩm · Trả lời tự động</p>
            </div>
            <button type="button" id="hb-chat-close" class="hb-chat-icon-btn" aria-label="Đóng cửa sổ chat">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                    <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                </svg>
            </button>
        </header>

        <div id="hb-chat-messages" class="hb-chat-body" role="log" aria-live="polite" aria-relevant="additions"></div>

        <div id="hb-chat-typing" class="hb-chat-typing" hidden aria-label="Trợ lý đang trả lời">
            <span></span><span></span><span></span>
        </div>

        <div id="hb-chat-chips" class="hb-chat-chips">
            <button type="button" class="hb-chat-chip" data-chat-chip>Da dầu mụn dưới 300k</button>
            <button type="button" class="hb-chat-chip" data-chat-chip>Kem dưỡng cho da khô</button>
            <button type="button" class="hb-chat-chip" data-chat-chip>Son dưới 300k</button>
            <button type="button" class="hb-chat-chip" data-chat-chip>Chống nắng da nhạy cảm</button>
        </div>

        <form id="hb-chat-form" class="hb-chat-form" autocomplete="off">
            <textarea id="hb-chat-input" class="hb-chat-input" rows="1" maxlength="1000"
                      placeholder="Hỏi về sản phẩm, loại da, ngân sách..." aria-label="Nhập câu hỏi"></textarea>
            <button type="submit" id="hb-chat-send" class="hb-chat-send" aria-label="Gửi tin nhắn">
                <svg width="18" height="18" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                    <path d="M15.964.686a.5.5 0 0 0-.65-.65L.767 5.855H.766l-.452.18a.5.5 0 0 0-.082.887l.41.26.001.002 4.995 3.178 3.178 4.995.002.002.26.41a.5.5 0 0 0 .886-.083zm-1.833 1.89L6.637 10.07l-.215-.338a.5.5 0 0 0-.154-.154l-.338-.215 7.494-7.494 1.178-.471z"/>
                </svg>
            </button>
        </form>

        <p class="hb-chat-note">
            Trợ lý AI có thể sai sót. Cần hỗ trợ gấp:
            <a href="tel:{{ $chatHotline }}">{{ config('shop.hotline') }}</a>
        </p>
    </section>

    <button type="button" id="hb-chat-toggle" class="hb-chat-toggle"
            aria-controls="hb-chat-panel" aria-expanded="false" aria-label="Mở trợ lý tư vấn">
        <svg width="26" height="26" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
            <path d="M16 8c0 3.866-3.582 7-8 7a9 9 0 0 1-2.347-.306c-.584.296-1.925.864-4.181 1.234-.2.032-.352-.176-.273-.362.354-.836.674-1.95.77-2.966C.744 11.37 0 9.76 0 8c0-3.866 3.582-7 8-7s8 3.134 8 7M5 8a1 1 0 1 0-2 0 1 1 0 0 0 2 0m4 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0m3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2"/>
        </svg>
        <span class="hb-chat-toggle-dot" aria-hidden="true"></span>
    </button>
</div>
