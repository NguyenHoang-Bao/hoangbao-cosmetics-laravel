/* ==========================================================================
   HB-CHAT.JS — widget chatbot tư vấn
   Gọi GET /chat (lịch sử / polling) và POST /chat (gửi tin).
   Nội dung tin nhắn do LLM sinh ra nên phải escape trước khi render.
   ========================================================================== */
(function () {
  'use strict';

  const root = document.getElementById('hb-chat');
  if (!root) return;

  const toggle   = document.getElementById('hb-chat-toggle');
  const panel    = document.getElementById('hb-chat-panel');
  const closeBtn = document.getElementById('hb-chat-close');
  const list     = document.getElementById('hb-chat-messages');
  const typing   = document.getElementById('hb-chat-typing');
  const chips    = document.getElementById('hb-chat-chips');
  const form     = document.getElementById('hb-chat-form');
  const input    = document.getElementById('hb-chat-input');
  const sendBtn  = document.getElementById('hb-chat-send');

  const indexUrl = root.dataset.indexUrl;
  const sendUrl  = root.dataset.sendUrl;
  const csrf     = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

  const rendered = new Set();
  let lastId = 0;
  let open = false;
  let loaded = false;
  let sending = false;
  let pollTimer = null;

  const escapeHtml = (value) => String(value == null ? '' : value).replace(/[&<>"']/g, (ch) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
  }[ch]));

  const formatText = (text) => {
    const lines = escapeHtml(text).split('\n');
    let html = '';
    let inList = false;

    const inline = (value) => value.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');

    lines.forEach((raw) => {
      const line = raw.trim();
      const bullet = line.match(/^[-*•]\s+(.+)$/);

      if (bullet) {
        if (!inList) { html += '<ul class="hb-chat-ul">'; inList = true; }
        html += '<li>' + inline(bullet[1]) + '</li>';
        return;
      }

      if (inList) { html += '</ul>'; inList = false; }
      if (line === '') return;
      html += '<p>' + inline(line) + '</p>';
    });

    if (inList) html += '</ul>';

    return html || '<p></p>';
  };

  const productCard = (p) => {
    const image = p && p.image
      ? '<img src="' + escapeHtml(p.image) + '" alt="' + escapeHtml(p.name) + '" loading="lazy" onerror="this.style.display=\'none\'">'
      : '';

    return (
      '<a class="hb-chat-prod" href="' + escapeHtml(p.url) + '">' +
        image +
        '<span class="hb-chat-prod-info">' +
          (p.brand ? '<span class="hb-chat-prod-brand">' + escapeHtml(p.brand) + '</span>' : '') +
          '<span class="hb-chat-prod-name">' + escapeHtml(p.name) + '</span>' +
          '<span class="hb-chat-prod-price">' + escapeHtml(p.price_text || '') + '</span>' +
        '</span>' +
      '</a>'
    );
  };

  const scrollBottom = () => { list.scrollTop = list.scrollHeight; };

  const nearBottom = () => (list.scrollHeight - list.scrollTop - list.clientHeight) < 80;

  const removeGreeting = () => {
    const greeting = list.querySelector('[data-greeting]');
    if (greeting) greeting.remove();
  };

  const renderGreeting = () => {
    if (list.children.length) return;

    const wrap = document.createElement('div');
    wrap.className = 'hb-chat-msg is-bot';
    wrap.dataset.greeting = '1';
    wrap.innerHTML = '<div class="hb-chat-bubble">' + formatText(
      'Chào bạn 👋 Mình là trợ lý tư vấn của Shop Cosmetics.\n' +
      'Bạn đang tìm sản phẩm cho loại da nào và ngân sách khoảng bao nhiêu?'
    ) + '</div>';
    list.appendChild(wrap);
  };

  const renderMessage = (message) => {
    if (!message || !message.id || rendered.has(message.id)) return;

    rendered.add(message.id);
    lastId = Math.max(lastId, message.id);

    if (message.sender === 'system') {
      const notice = document.createElement('div');
      notice.className = 'hb-chat-notice';
      notice.textContent = message.content;
      list.appendChild(notice);
      return;
    }

    const stick = nearBottom();
    removeGreeting();

    const isCustomer = message.sender === 'customer';
    const products = message.meta && Array.isArray(message.meta.products) ? message.meta.products : [];
    const cards = products.map(productCard).join('');

    const wrap = document.createElement('div');
    wrap.className = 'hb-chat-msg ' + (isCustomer ? 'is-customer' : 'is-bot');
    wrap.innerHTML =
      '<div class="hb-chat-bubble">' +
        formatText(message.content) +
        (cards ? '<div class="hb-chat-products">' + cards + '</div>' : '') +
        (message.time ? '<span class="hb-chat-time">' + escapeHtml(message.time) + '</span>' : '') +
      '</div>';

    list.appendChild(wrap);

    if (isCustomer) chips.hidden = true;
    if (stick) scrollBottom();
  };

  const appendLocal = (text) => {
    removeGreeting();

    const wrap = document.createElement('div');
    wrap.className = 'hb-chat-msg is-customer';
    wrap.dataset.local = '1';
    wrap.innerHTML = '<div class="hb-chat-bubble">' + formatText(text) + '</div>';
    list.appendChild(wrap);
    scrollBottom();
  };

  const removeLocal = () => {
    list.querySelectorAll('[data-local]').forEach((el) => el.remove());
  };

  const showError = (text) => {
    const wrap = document.createElement('div');
    wrap.className = 'hb-chat-msg is-bot';
    wrap.innerHTML = '<div class="hb-chat-bubble is-error">' + formatText(text) + '</div>';
    list.appendChild(wrap);
    scrollBottom();
  };

  const showTyping = (on) => {
    typing.hidden = !on;
    if (on) scrollBottom();
  };

  const autoGrow = () => {
    input.style.height = 'auto';
    input.style.height = Math.min(input.scrollHeight, 96) + 'px';
  };

  const load = async (reset) => {
    if (reset) {
      list.innerHTML = '';
      rendered.clear();
      lastId = 0;
    }

    const response = await fetch(indexUrl + '?after_id=' + encodeURIComponent(lastId), {
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      credentials: 'same-origin',
    });

    if (!response.ok) throw new Error('load_failed');

    const data = await response.json();
    (data.messages || []).forEach(renderMessage);
    if (!list.children.length) renderGreeting();
  };

  const startPolling = () => {
    stopPolling();
    pollTimer = setInterval(() => {
      if (!open || sending) return;
      load(false).catch(() => {});
    }, 5000);
  };

  const stopPolling = () => {
    if (pollTimer) {
      clearInterval(pollTimer);
      pollTimer = null;
    }
  };

  const setOpen = (next) => {
    open = next;

    panel.classList.toggle('is-open', open);
    panel.setAttribute('aria-hidden', open ? 'false' : 'true');
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.classList.toggle('hb-chat-open', open);

    if (open) {
      if (!loaded) {
        loaded = true;
        load(true)
          .catch(() => {
            loaded = false;
            showError('Không tải được cuộc trò chuyện. Bạn thử lại nhé.');
          })
          .finally(() => input.focus());
      } else {
        input.focus();
      }
      startPolling();
    } else {
      stopPolling();
    }
  };

  const send = async () => {
    const text = input.value.trim();
    if (text === '' || sending) return;

    sending = true;
    sendBtn.disabled = true;
    input.value = '';
    autoGrow();
    chips.hidden = true;
    appendLocal(text);
    showTyping(true);

    try {
      const response = await fetch(sendUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': csrf,
        },
        credentials: 'same-origin',
        body: JSON.stringify({ message: text }),
      });

      showTyping(false);
      removeLocal();

      if (response.status === 419) {
        showError('Phiên làm việc đã hết, bạn tải lại trang rồi thử lại nhé.');
        return;
      }

      const data = await response.json().catch(() => ({}));

      if (!response.ok) {
        showError(data.message || 'Có lỗi xảy ra, bạn thử lại sau ít phút nhé.');
        return;
      }

      (data.messages || []).forEach(renderMessage);
      if (!list.children.length) renderGreeting();
    } catch (error) {
      showTyping(false);
      removeLocal();
      showError('Không kết nối được tới shop. Bạn kiểm tra mạng rồi thử lại nhé.');
    } finally {
      sending = false;
      sendBtn.disabled = input.value.trim() === '';
      autoGrow();
      input.focus();
    }
  };

  toggle.addEventListener('click', () => setOpen(!open));
  closeBtn.addEventListener('click', () => setOpen(false));

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && open) setOpen(false);
  });

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    send();
  });

  input.addEventListener('input', () => {
    sendBtn.disabled = input.value.trim() === '' || sending;
    autoGrow();
  });

  input.addEventListener('keydown', (event) => {
    if (event.key === 'Enter' && !event.shiftKey) {
      event.preventDefault();
      if (!sendBtn.disabled) send();
    }
  });

  chips.querySelectorAll('[data-chat-chip]').forEach((chip) => {
    chip.addEventListener('click', () => {
      input.value = chip.textContent.trim();
      send();
    });
  });

  sendBtn.disabled = true;
  autoGrow();
})();
