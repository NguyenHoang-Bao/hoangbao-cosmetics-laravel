{{-- Header / Navbar chính của website --}}
<header id="site-header" class="position-sticky top-0 hb-z-50 hb-transition-all hb-duration-300 hb-bg-white hb-shadow-sm">
  <div class="hb-border-b hb-border-pink-100">
    <div class="hb-container mx-auto hb-px-4 hb-sm-px-6 hb-lg-px-8">
      <div class="d-flex align-items-center justify-content-between hb-py-3 hb-gap-4 hb-md-gap-6">

        <!-- Nút Menu mobile -->
        <button class="hb-lg-hidden hb-text-rose-400 hb-hover-text-rose-600 hb-transition-colors p-1 border-0 bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#mobileNav" aria-expanded="false" aria-label="Toggle navigation">
          <i data-icon="Menu" data-size="24"></i>
        </button>

        <!-- Logo shop -->
        <a href="{{ route('home') }}" class="flex-shrink-0">
          <img src="{{ asset('assets/img/logo.png') }}" alt="Hoàng Bảo Cosmetics" class="hb-w-28 hb-md-w-36 h-auto object-fit-contain">
        </a>

        <!-- Form tìm kiếm (Desktop) -->
        <form action="{{ route('products.index') }}" method="GET" class="hb-hidden hb-md-flex hb-flex-1 hb-max-w-lg position-relative mb-0">
          <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm sản phẩm mỹ phẩm..." class="w-100 hb-border hb-border-gray-300 hb-bg-white hb-rounded-md py-2 ps-3 pe-5 hb-text-sm hb-text-gray-800 hb-placeholder-gray-400 hb-focus-outline-none hb-focus-border-rose-500 hb-transition-all">
          <button type="submit" class="position-absolute hb-right-1 hb-top-1-2 hb--translate-y-1-2 hb-bg-rose-500 hb-hover-bg-rose-600 text-white hb-rounded-md hb-w-8 hb-h-8 d-flex align-items-center justify-content-center hb-transition-colors hb-shadow-sm border-0">
            <i data-icon="Search" data-size="16"></i>
          </button>
        </form>

        <!-- Tài khoản & Giỏ hàng -->
        <div class="d-flex align-items-center hb-gap-3 hb-md-gap-4">
          @auth
            <!-- Dropdown User đã đăng nhập -->
            <div class="dropdown">
              <a href="#" class="d-flex align-items-center gap-2 hb-text-sm fw-semibold hb-text-gray-700 hb-hover-text-rose-600 text-decoration-none dropdown-toggle" id="userMenuBtn" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="hb-w-8 hb-h-8 hb-rounded-md hb-bg-rose-50 hb-border hb-border-rose-200 d-flex align-items-center justify-content-center hb-text-rose-500">
                  <i data-icon="User" data-size="16"></i>
                </div>
                <span class="text-truncate hb-max-w-100px hb-hidden hb-xl-block">{{ auth()->user()->name }}</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="userMenuBtn">
                <li class="px-3 py-2 border-bottom">
                  <small class="text-muted d-block">Xin chào,</small>
                  <strong>{{ auth()->user()->name }}</strong>
                </li>
                @if(in_array(auth()->user()->role, ['admin', 'manager', 'ADMIN']))
                  <li><a class="dropdown-item text-danger fw-bold" href="{{ url('/admin') }}">Trang Quản Trị</a></li>
                @endif
                <li><a class="dropdown-item" href="{{ route('orders.index') }}">Đơn hàng của tôi</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                  <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2">
                      <i data-icon="LogOut" data-size="14"></i> Đăng xuất
                    </button>
                  </form>
                </li>
              </ul>
            </div>
          @else
            <!-- Đăng nhập / Đăng ký (Khách) -->
            <div class="hb-hidden hb-lg-flex align-items-center hb-gap-3 hb-text-sm fw-semibold">
              <a href="{{ route('login') }}" class="hb-text-gray-700 hb-hover-text-rose-600 hb-transition-colors px-1 text-decoration-none">Đăng nhập</a>
              <span class="hb-text-gray-300">|</span>
              <a href="{{ route('register') }}" class="hb-bg-rose-500 hb-hover-bg-rose-600 text-white px-3 py-2 hb-rounded-md hb-text-xs hb-font-semibold hb-tracking-wide hb-transition-colors hb-shadow-sm text-decoration-none">Đăng ký</a>
            </div>
          @endauth

          <!-- Giỏ hàng -->
          <a href="{{ route('cart.index') }}" class="position-relative hb-text-rose-400 hb-hover-text-rose-600 hb-transition-colors p-1" aria-label="Giỏ hàng">
            <i data-icon="ShoppingBag" data-size="22"></i>
          </a>
        </div>
      </div>

      <!-- Form tìm kiếm Mobile -->
      <div class="hb-md-hidden hb-pb-3">
        <form action="{{ route('products.index') }}" method="GET" class="position-relative w-100 mb-0">
          <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm sản phẩm..." class="w-100 hb-border hb-border-gray-200 hb-bg-white hb-rounded-md hb-py-2 hb-pl-4 hb-pr-10 hb-text-sm hb-text-gray-700 hb-placeholder-gray-300 hb-focus-outline-none hb-focus-border-pink-400">
          <button type="submit" class="position-absolute hb-right-1 hb-top-1-2 hb--translate-y-1-2 hb-bg-rose-500 text-white hb-rounded-md hb-w-7 hb-h-7 d-flex align-items-center justify-content-center border-0">
            <i data-icon="Search" data-size="14"></i>
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Menu thanh điều hướng Desktop -->
  <nav class="hb-hidden hb-lg-block hb-bg-white hb-border-b hb-border-gray-100">
    <div class="hb-container mx-auto hb-px-8">
      <ul class="d-flex align-items-center justify-content-center hb-gap-8 hb-text-sm fw-semibold hb-text-gray-700 list-unstyled mb-0">
        <li>
          <a href="{{ route('home') }}" class="d-block hb-py-3_5 hb-border-b-2 hb-transition-colors text-decoration-none {{ request()->routeIs('home') ? 'hb-border-rose-500 hb-text-rose-500 fw-bold' : 'hb-border-transparent hb-text-gray-700 hb-hover-text-rose-500' }}">
            Trang Chủ
          </a>
        </li>
        <li class="position-relative hb-group hb-py-3_5">
          <a href="{{ route('products.index') }}" class="d-flex align-items-center gap-1 hb-border-b-2 hb-transition-colors text-decoration-none {{ request()->routeIs('products.*') ? 'hb-border-rose-500 hb-text-rose-500 hb-font-bold' : 'hb-border-transparent hb-text-gray-700 hb-hover-text-rose-500' }}">
            <span>Sản Phẩm</span>
            <i data-icon="ChevronDown" data-size="14" class="hb-group-hover-rotate-180 hb-transition-transform hb-duration-150"></i>
          </a>

          <!-- Menu danh mục đổ xuống -->
          <div class="position-absolute top-100 start-0 hb-w-60 hb-bg-white hb-border hb-border-gray-200 hb-rounded-md hb-shadow-lg hb-py-1_5 hb-opacity-0 hb-invisible hb-group-hover-opacity-100 hb-group-hover-visible hb-transition-all hb-duration-150 hb-z-50">
            <a href="{{ route('products.index') }}" class="d-block px-3 py-2 hb-text-sm fw-bold hb-text-rose-500 hb-hover-bg-rose-50 hb-transition-colors text-decoration-none border-bottom">
              Tất cả sản phẩm
            </a>
            @if(isset($navCategories) && $navCategories->count())
              @foreach($navCategories as $cat)
                <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="d-block px-3 py-2 hb-text-sm hb-text-gray-700 hb-hover-bg-rose-50 hb-hover-text-rose-600 hb-transition-colors text-decoration-none">
                  {{ $cat->name }}
                </a>
              @endforeach
            @endif
          </div>
        </li>
        <li>
          <a href="{{ route('about') }}" class="d-block hb-py-3_5 hb-border-b-2 hb-transition-colors text-decoration-none {{ request()->routeIs('about') ? 'hb-border-rose-500 hb-text-rose-500 hb-font-semibold' : 'hb-border-transparent hb-text-gray-700 hb-hover-text-rose-500' }}">
            Về Chúng Tôi
          </a>
        </li>
        <li>
          <a href="{{ route('contact') }}" class="d-block hb-py-3_5 hb-border-b-2 hb-transition-colors text-decoration-none {{ request()->routeIs('contact') ? 'hb-border-rose-500 hb-text-rose-500 hb-font-semibold' : 'hb-border-transparent hb-text-gray-700 hb-hover-text-rose-500' }}">
            Liên Hệ
          </a>
        </li>
      </ul>
    </div>
  </nav>

  <!-- Menu Mobile (Thu gọn) -->
  <div class="collapse hb-lg-hidden bg-white border-bottom shadow-sm" id="mobileNav">
    <div class="p-3">
      <ul class="list-unstyled mb-0">
        <li class="py-2 border-bottom">
          <a href="{{ route('home') }}" class="text-decoration-none fw-semibold {{ request()->routeIs('home') ? 'hb-text-rose-600' : 'text-dark' }}">Trang Chủ</a>
        </li>
        <li class="py-2 border-bottom">
          <a href="{{ route('products.index') }}" class="text-decoration-none fw-semibold {{ request()->routeIs('products.*') ? 'hb-text-rose-600' : 'text-dark' }}">Sản Phẩm</a>
          @if(isset($navCategories) && $navCategories->count())
            <div class="ps-3 pt-2">
              @foreach($navCategories->take(6) as $cat)
                <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="d-block py-1 text-muted text-decoration-none hb-text-sm">{{ $cat->name }}</a>
              @endforeach
            </div>
          @endif
        </li>
        <li class="py-2 border-bottom">
          <a href="{{ route('about') }}" class="text-decoration-none fw-semibold {{ request()->routeIs('about') ? 'hb-text-rose-600' : 'text-dark' }}">Về Chúng Tôi</a>
        </li>
        <li class="py-2 border-bottom">
          <a href="{{ route('contact') }}" class="text-decoration-none fw-semibold {{ request()->routeIs('contact') ? 'hb-text-rose-600' : 'text-dark' }}">Liên Hệ</a>
        </li>
        @guest
          <li class="pt-3 d-flex gap-2">
            <a href="{{ route('login') }}" class="btn btn-outline-danger btn-sm flex-fill">Đăng nhập</a>
            <a href="{{ route('register') }}" class="btn btn-danger btn-sm flex-fill">Đăng ký</a>
          </li>
        @endguest
      </ul>
    </div>
  </div>
</header>
