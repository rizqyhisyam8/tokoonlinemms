<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="{{ route('admin.dashboard') }}" class="brand-link">
    <span class="brand-image img-circle elevation-3 bg-primary text-white d-inline-flex align-items-center justify-content-center font-weight-bold" style="width: 33px; height: 33px;">T</span>
    <span class="brand-text font-weight-light"><b>Toko</b>Online</span>
  </a>

  <div class="sidebar">
    <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
      <div class="image">
        <span class="img-circle elevation-2 bg-secondary text-white d-inline-flex align-items-center justify-content-center font-weight-bold" style="width: 34px; height: 34px;">
          {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
        </span>
      </div>
      <div class="info">
        <a href="{{ route('admin.dashboard') }}" class="d-block">{{ auth()->user()->name ?? 'Admin' }}</a>
        <small class="text-muted text-uppercase">{{ auth()->user()->role ?? 'admin' }}</small>
      </div>
    </div>

    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        @foreach ($routes as $item)
          @if (! empty($item['is_dropdown']))
            <li class="nav-item {{ request()->routeIs($item['route_active']) ? 'menu-open' : '' }}">
              <a href="#" class="nav-link {{ request()->routeIs($item['route_active']) ? 'active' : '' }}">
                <i class="nav-icon {{ $item['icon'] }}"></i>
                <p>
                  {{ $item['label'] }}
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                @foreach ($item['dropdown'] as $subItem)
                  <li class="nav-item">
                    <a href="{{ route($subItem['route_name']) }}" class="nav-link {{ request()->routeIs($subItem['route_active']) ? 'active' : '' }}">
                      <i class="far fa-circle nav-icon"></i>
                      <p>{{ $subItem['label'] }}</p>
                    </a>
                  </li>
                @endforeach
              </ul>
            </li>
          @else
            <li class="nav-item">
              <a href="{{ route($item['route_name']) }}" class="nav-link {{ request()->routeIs($item['route_active']) ? 'active' : '' }}">
                <i class="nav-icon {{ $item['icon'] }}"></i>
                <p>{{ $item['label'] }}</p>
              </a>
            </li>
          @endif
        @endforeach
      </ul>
    </nav>
  </div>
</aside>
