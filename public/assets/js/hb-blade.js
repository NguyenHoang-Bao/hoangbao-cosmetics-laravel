/* ==========================================================================
   HB-BLADE.JS – JavaScript cho giao diện khách hàng bản Laravel Blade
   (thay cho layout.js / pages/*.js của bản HTML tĩnh: dữ liệu đã do Blade render,
    file này chỉ lo phần tương tác: menu mobile, accordion, slider, modal...)
   Cần nạp sau icons.js (hàm icon() / renderIcons()).
   ========================================================================== */

const POLICIES = {
  warranty: {
    title: 'Chính sách bảo hành',
    html: `
      <p class="fw-bold hb-text-gray-800">1. Thời Gian Bảo Hành:</p>
      <ul class="hb-list-disc hb-list-inside ps-3 hb-space-y-2">
        <li><span class="fw-semibold">365 ngày</span> đối với tất cả sản phẩm quần áo (áo, quần).</li>
        <li><span class="fw-semibold">180 ngày</span> đối với các sản phẩm phụ kiện (balo, túi xách, kính mắt, nón...).</li>
        <li>Thời gian bảo hành được tính từ ngày mua hàng ghi trên hóa đơn.</li>
      </ul>

      <p class="fw-bold hb-text-gray-800 pt-3">2. Điều Kiện Bảo Hành:</p>
      <ul class="hb-list-disc hb-list-inside ps-3 hb-space-y-2">
        <li>Sản phẩm bị lỗi kỹ thuật do nhà sản xuất như: bung chỉ, hỏng khóa kéo, tuột cúc, lỗi hình in (bong tróc, nứt vỡ không do tác động bên ngoài).</li>
        <li>Sản phẩm còn nguyên tem, mác và hóa đơn mua hàng.</li>
        <li>Sản phẩm không bị hư hỏng do các yếu tố bên ngoài (giặt ủi sai cách, va quệt, tác động của hóa chất...).</li>
      </ul>

      <p class="fw-bold hb-text-gray-800 pt-3">3. Các Trường Hợp Không Được Bảo Hành:</p>
      <ul class="hb-list-disc hb-list-inside ps-3 hb-space-y-2">
        <li>Sản phẩm đã quá thời gian bảo hành.</li>
        <li>Sản phẩm bị hư hỏng do người sử dụng: hao mòn tự nhiên, giặt tẩy sai quy cách, bị biến dạng do nhiệt độ cao.</li>
        <li>Sản phẩm đã qua sửa chữa ở nơi khác không phải là cửa hàng của chúng tôi.</li>
      </ul>
      <p class="pt-3 fst-italic">Để được hỗ trợ bảo hành, quý khách vui lòng mang sản phẩm và hóa đơn đến cửa hàng gần nhất hoặc liên hệ hotline <span class="fw-semibold">0359 490 221</span>.</p>`
  },
  return: {
    title: 'Chính sách đổi trả',
    html: `
      <div class="hb-text-gray-700 hb-space-y-6">
        <div>
          <p class="fw-bold hb-text-gray-900 hb-mb-2">1. Thời Gian Đổi Trả:</p>
          <ul class="hb-list-disc hb-list-inside ps-2 hb-space-y-1">
            <li>
              Hỗ trợ đổi trả trong vòng <span class="fw-semibold hb-text-gray-900">07 ngày</span> kể từ ngày nhận hàng.
            </li>
          </ul>
        </div>

        <div>
          <p class="fw-bold hb-text-gray-900 hb-mb-2">2. Điều Kiện Đổi Trả:</p>
          <ul class="hb-list-disc hb-list-inside ps-2 hb-space-y-1">
            <li>Sản phẩm phải còn nguyên vẹn, chưa qua sử dụng, giặt ủi.</li>
            <li>Sản phẩm còn đầy đủ tem, mác, nhãn và bao bì gốc.</li>
            <li>Sản phẩm không bị dơ bẩn, không có mùi lạ, không bị hư hỏng bởi các tác nhân bên ngoài.</li>
            <li>Áp dụng đổi sang sản phẩm khác có giá trị bằng hoặc cao hơn (khách hàng bù phần chênh lệch).</li>
            <li>Mỗi hóa đơn chỉ được hỗ trợ đổi hàng 1 lần duy nhất.</li>
          </ul>
        </div>

        <div>
          <p class="fw-bold hb-text-gray-900 hb-mb-2">3. Các Trường Hợp Không Áp Dụng Đổi Trả:</p>
          <ul class="hb-list-disc hb-list-inside ps-2 hb-space-y-1">
            <li>Sản phẩm trong các chương trình giảm giá, khuyến mãi, thanh lý.</li>
            <li>Sản phẩm đã quá thời gian đổi trả (quá 07 ngày).</li>
            <li>Sản phẩm không đáp ứng đủ các điều kiện đổi trả ở mục 2.</li>
          </ul>
        </div>

        <p class="pt-2 fst-italic hb-text-gray-600">
          Chúng tôi không hỗ trợ trả hàng và hoàn tiền trong mọi trường hợp. Xin cảm ơn quý khách!
        </p>
      </div>`
  },
  shipping: {
    title: 'Chính sách giao hàng',
    html: `
      <p class="fw-bold hb-text-gray-800">1. Phí Vận Chuyển:</p>
      <ul class="hb-list-disc hb-list-inside ps-3 hb-space-y-2">
        <li><span class="fw-semibold">Đồng giá 25.000đ</span> cho tất cả các đơn hàng nội thành TP.HCM.</li>
        <li><span class="fw-semibold">Đồng giá 35.000đ</span> cho các đơn hàng ngoại thành và các tỉnh khác.</li>
        <li><span class="fw-semibold">Miễn phí vận chuyển</span> cho các đơn hàng có giá trị từ 500.000đ trở lên.</li>
      </ul>

      <p class="fw-bold hb-text-gray-800 pt-3">2. Thời Gian Giao Hàng (Dự Kiến):</p>
      <ul class="hb-list-disc hb-list-inside ps-3 hb-space-y-2">
        <li><span class="fw-semibold">Nội thành TP.HCM:</span> 1-2 ngày làm việc.</li>
        <li><span class="fw-semibold">Các tỉnh thành khác:</span> 3-5 ngày làm việc.</li>
        <li>Thời gian giao hàng không bao gồm Chủ Nhật và các ngày lễ, Tết.</li>
      </ul>

      <p class="fw-bold hb-text-gray-800 pt-3">3. Kiểm Tra Hàng:</p>
      <p>Quý khách được quyền kiểm tra sản phẩm trước khi thanh toán (đồng kiểm). Vui lòng quay video quá trình mở hàng để làm bằng chứng nếu có phát sinh khiếu nại về sau.</p>`
  },
  privacy: {
    title: 'Chính sách bảo mật',
    html: `
      <p>Chúng tôi cam kết bảo vệ thông tin cá nhân của khách hàng. Vui lòng đọc kỹ chính sách bảo mật dưới đây để hiểu rõ hơn về những cam kết mà chúng tôi thực hiện.</p>

      <p class="fw-bold hb-text-gray-800 pt-3">1. Mục Đích Thu Thập Thông Tin:</p>
      <p>Chúng tôi thu thập thông tin cá nhân của khách hàng cho các mục đích: xử lý đơn hàng, chăm sóc khách hàng, và nâng cao chất lượng dịch vụ.</p>

      <p class="fw-bold hb-text-gray-800 pt-3">2. Phạm Vi Thu Thập Thông Tin:</p>
      <p>Các thông tin chúng tôi thu thập bao gồm: Họ tên, địa chỉ, số điện thoại, email.</p>

      <p class="fw-bold hb-text-gray-800 pt-3">3. Cam Kết Bảo Mật:</p>
      <ul class="hb-list-disc hb-list-inside ps-3 hb-space-y-2">
        <li>Chúng tôi không bán, chia sẻ hay trao đổi thông tin cá nhân của khách hàng cho bất kỳ bên thứ ba nào khác.</li>
        <li>Thông tin của bạn sẽ được mã hóa và bảo vệ bằng các phương pháp kỹ thuật tiên tiến.</li>
        <li>Trong trường hợp có yêu cầu từ pháp luật, chúng tôi có trách nhiệm hợp tác cung cấp thông tin cá nhân khách hàng.</li>
      </ul>`
  }
};

(function () {
  'use strict';

  const $  = (s, r) => (r || document).querySelector(s);
  const $$ = (s, r) => Array.from((r || document).querySelectorAll(s));
  const toggle = (el, classes, on) => classes.split(/\s+/).filter(Boolean).forEach(c => el.classList.toggle(c, on));
  const csrf = () => (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

  /* ---------- 1. Icon SVG: <i data-icon="Search" data-size="16"> ---------- */
  if (typeof renderIcons === 'function') renderIcons(document);

  /* ---------- 2. Header đổ bóng khi cuộn ---------- */
  const header = $('#site-header');
  if (header) {
    const onScroll = () => {
      const s = window.scrollY > 10;
      toggle(header, 'hb-bg-white-90 hb-backdrop-blur-md hb-shadow-md hb-shadow-rose-50', s);
      toggle(header, 'hb-bg-white hb-shadow-sm hb-shadow-gray-100', !s);
    };
    window.addEventListener('scroll', onScroll);
    onScroll();
  }

  /* ---------- 3. Menu mobile ---------- */
  const hamburger = $('#nav-hamburger');
  const backdrop = $('#mobile-backdrop');
  const drawer = $('#mobile-drawer');
  function setMobile(open) {
    if (!drawer) return;
    toggle(backdrop, 'hb-opacity-100 hb-pointer-events-auto', open);
    toggle(backdrop, 'hb-opacity-0 hb-pointer-events-none', !open);
    toggle(drawer, 'hb-translate-x-0', open);
    toggle(drawer, 'hb--translate-x-full', !open);
    document.body.style.overflow = open ? 'hidden' : '';
  }
  if (hamburger) hamburger.addEventListener('click', () => setMobile(drawer.classList.contains('hb--translate-x-full')));
  if (backdrop) backdrop.addEventListener('click', () => setMobile(false));
  $$('[data-close-menu]').forEach(b => b.addEventListener('click', () => setMobile(false)));

  /* ---------- 4. Accordion: [data-accordion="x"] mở/đóng [data-accordion-body="x"] ---------- */
  $$('[data-accordion]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const key = btn.getAttribute('data-accordion');
      const body = $('[data-accordion-body="' + key + '"]');
      if (!body) return;
      const open = body.classList.contains('hb-max-h-0');
      toggle(body, 'hb-max-h-800px', open);
      toggle(body, 'hb-max-h-0', !open);
      const svg = btn.querySelector('svg');
      if (svg) svg.classList.toggle('hb-rotate-180', open);
    });
  });

  /* ---------- 5. Modal chính sách ở footer ---------- */
  function openModal(title, html) {
    closeModal();
    const wrap = document.createElement('div');
    wrap.id = 'hb-modal';
    wrap.className = 'position-fixed hb-inset-0 hb-bg-black-70 hb-z-100 d-flex align-items-center justify-content-center p-3';
    wrap.innerHTML =
      '<div data-modal-box class="hb-bg-white hb-rounded-lg hb-shadow-xl w-100 hb-max-w-2xl hb-max-h-90vh d-flex flex-column text-black">' +
        '<div class="d-flex justify-content-between align-items-center hb-p-5 hb-border-b hb-border-gray-200">' +
          '<h3 class="hb-text-xl hb-font-bold text-uppercase hb-tracking-wider">' + title + '</h3>' +
          '<button type="button" data-close-modal class="hb-text-gray-400 hb-hover-text-gray-900 hb-transition-colors">' + icon('X', 24) + '</button>' +
        '</div>' +
        '<div class="p-4 overflow-y-auto hb-text-gray-600 hb-leading-relaxed hb-space-y-4">' + html + '</div>' +
      '</div>';
    document.body.appendChild(wrap);
    document.body.style.overflow = 'hidden';
    wrap.addEventListener('click', closeModal);
    wrap.querySelector('[data-modal-box]').addEventListener('click', e => e.stopPropagation());
    wrap.querySelector('[data-close-modal]').addEventListener('click', closeModal);
  }
  function closeModal() {
    const m = $('#hb-modal');
    if (m) { m.remove(); document.body.style.overflow = ''; }
  }
  $$('[data-policy]').forEach(function (b) {
    b.addEventListener('click', function () {
      const p = POLICIES[b.getAttribute('data-policy')];
      if (p) openModal(p.title, p.html);
    });
  });

  /* ---------- 6. Nút "Thêm" trên thẻ sản phẩm (nằm trong thẻ <a>) ----------
     <button data-add-url="/cart/add/5"> -> gửi POST kèm CSRF rồi quay lại trang hiện tại */
  $$('[data-add-url]').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      const f = document.createElement('form');
      f.method = 'POST';
      f.action = btn.getAttribute('data-add-url');
      f.innerHTML = '<input type="hidden" name="_token" value="' + csrf() + '"><input type="hidden" name="quantity" value="1">';
      document.body.appendChild(f);
      f.submit();
    });
  });

  /* ---------- 7. Select tự submit form (lọc thương hiệu / sắp xếp) ---------- */
  $$('[data-autosubmit]').forEach(el => el.addEventListener('change', () => el.form && el.form.submit()));

  /* ---------- 8. Ô số lượng +/- ---------- */
  $$('[data-qty]').forEach(function (box) {
    const input = box.querySelector('input');
    const max = Number(input.getAttribute('max')) || 999;
    const min = Number(input.getAttribute('min')) || 1;
    box.querySelectorAll('[data-qty-step]').forEach(function (b) {
      b.addEventListener('click', function () {
        const v = Math.min(max, Math.max(min, (Number(input.value) || min) + Number(b.getAttribute('data-qty-step'))));
        input.value = v;
        if (box.hasAttribute('data-qty-submit') && input.form) input.form.submit();
      });
    });
  });

  /* ---------- 9. Trang chủ: Hero carousel ---------- */
  const slides = $$('[data-slide]');
  if (slides.length) {
    let current = 0, timer = null;
    const show = function (i) {
      current = (i + slides.length) % slides.length;
      slides.forEach(function (el) {
        const a = Number(el.getAttribute('data-slide')) === current;
        toggle(el, 'hb-opacity-100 hb-z-10', a);
        toggle(el, 'hb-opacity-0 hb-z-0', !a);
      });
      $$('[data-dot]').forEach(function (el) {
        const a = Number(el.getAttribute('data-dot')) === current;
        toggle(el, 'hb-bg-pink-400 hb-w-8', a);
        toggle(el, 'hb-bg-white-50 hb-hover-bg-pink-300-70 hb-w-2_5', !a);
      });
      clearTimeout(timer);
      timer = setTimeout(() => show(current + 1), 6000);
    };
    const prev = $('#hero-prev'), next = $('#hero-next');
    if (prev) prev.addEventListener('click', () => show(current - 1));
    if (next) next.addEventListener('click', () => show(current + 1));
    $$('[data-dot]').forEach(el => el.addEventListener('click', () => show(Number(el.getAttribute('data-dot')))));
    show(0);
  }

  /* ---------- 10. Trang chủ: đồng hồ Flash sale ---------- */
  if ($('#fs-days')) {
    const end = new Date();
    end.setDate(end.getDate() + 2);
    end.setHours(23, 59, 59, 0);
    const pad = n => String(n).padStart(2, '0');
    const tick = function () {
      const d = Math.max(0, end.getTime() - Date.now());
      $('#fs-days').textContent = pad(Math.floor(d / 86400000));
      $('#fs-hours').textContent = pad(Math.floor((d / 3600000) % 24));
      $('#fs-minutes').textContent = pad(Math.floor((d / 60000) % 60));
      $('#fs-seconds').textContent = pad(Math.floor((d / 1000) % 60));
    };
    tick();
    setInterval(tick, 1000);
  }

  /* ---------- 11. Tự ẩn thông báo flash sau 4 giây ---------- */
  $$('[data-flash]').forEach(function (el) {
    const close = () => { el.style.opacity = '0'; setTimeout(() => el.remove(), 300); };
    const btn = el.querySelector('[data-flash-close]');
    if (btn) btn.addEventListener('click', close);
    setTimeout(close, 4500);
  });

  /* ---------- 12. Trang đăng nhập: điền nhanh tài khoản mẫu ---------- */
  $$('[data-fill-login]').forEach(function (b) {
    b.addEventListener('click', function () {
      const u = $('#login-input'), p = $('#login-password');
      if (u && p) { u.value = b.getAttribute('data-fill-login'); p.value = '123456'; }
      if (b.hasAttribute('data-submit') && u && u.form) u.form.submit();
    });
  });

  /* ---------- 13. Nút Google / Facebook chưa cấu hình (là <button>): chỉ hiện thông báo. Đã cấu hình thì là link <a> ---------- */
  $$('button[data-social]').forEach(function (b) {
    b.addEventListener('click', function () {
      let wrap = $('.hb-flash-wrap');
      if (!wrap) {
        wrap = document.createElement('div');
        wrap.className = 'hb-flash-wrap';
        document.body.appendChild(wrap);
      }
      const old = $('[data-social-notice]', wrap);
      if (old) old.remove(); // bấm nhiều lần không chồng thông báo

      const el = document.createElement('div');
      el.className = 'hb-flash hb-flash-error';
      el.setAttribute('role', 'status');
      el.setAttribute('data-social-notice', '');
      el.innerHTML = icon('AlertCircle', 18) + '<span>Tính năng đang phát triển</span>' +
        '<button type="button" aria-label="Đóng">' + icon('X', 16) + '</button>';
      el.querySelector('button').addEventListener('click', () => el.remove());
      wrap.appendChild(el);
      setTimeout(() => el.remove(), 4500);
    });
  });
})();
