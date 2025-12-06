@php
$configData = Helper::appClasses();
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

  <!-- ! Hide app brand if navbar-full -->
  @if(!isset($navbarFull))
  <div class="app-brand demo">
    <a href="{{url('/')}}" class="app-brand-link">
      <span class="app-brand-logo demo">
        @include('_partials.macros',["height"=>20])
      </span>
      <span class="app-brand-text demo menu-text fw-bold">{{config('variables.templateName')}}</span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
      <i class="ti menu-toggle-icon d-none d-xl-block ti-sm align-middle"></i>
      <i class="ti ti-x d-block d-xl-none ti-sm align-middle"></i>
    </a>
  </div>
  @endif

  <!-- User Profile & Theme Switcher -->
  @if(Auth::check())
  <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
      <a href="{{ route('app-user-edit', Auth::user()->id_user) }}" class="d-flex align-items-center text-body text-decoration-none">
          <div class="avatar avatar-sm me-2">
            <span class="avatar-initial rounded-circle bg-label-info">
              @php
              $name = Auth::user()->user_name;
              $parts = explode(' ', $name);
              $initials = isset($parts[1]) ? substr($parts[0], 0, 1) . substr($parts[1], 0, 1) : substr($name, 0, 2);
              echo strtoupper($initials);
              @endphp
            </span>
          </div>
          <div class="flex-grow-1">
              <span class="fw-semibold d-block text-truncate" style="max-width: 100px;">{{ Auth::user()->user_name }}</span>
          </div>
      </a>
      <!-- Style Switcher -->
      <a class="nav-link style-switcher-toggle hide-arrow" href="javascript:void(0);">
        <i class="ti ti-sm"></i>
      </a>
      <!-- Logout -->
      <a class="nav-link" href="javascript:void(0);" onclick="handleLogout(event)" title="Logout">
        <i class="ti ti-logout ti-sm"></i>
      </a>
      <form method="POST" id="logout-form" action="{{ route('logout') }}">
        @csrf
      </form>
  </div>
  <script>
    function handleLogout(event) {
      event.preventDefault();
      Swal.fire({
        title: 'Esti sigur ca doresti sa dai log out?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Da, delogheaza-ma!',
        cancelButtonText: 'Anuleaza',
        customClass: {
          confirmButton: 'btn btn-primary me-3',
          cancelButton: 'btn btn-label-secondary'
        },
        buttonsStyling: false
      }).then((result) => {
        if (result.isConfirmed) {
          document.getElementById('logout-form').submit();
        }
      });
    }
  </script>
  @endif

  @if(Auth::check() && Auth::user()->role && Auth::user()->role->role_name === 'Dev')
  <div class="px-3 py-4">
      <select class="form-select" onchange="window.location.href='/app/warehouse/switch/'+this.value">
          <option value="" disabled {{ !session('selected_warehouse_id') ? 'selected' : '' }}>Selecteaza Depozit</option>
          @foreach($warehouses as $warehouse)
              <option value="{{ $warehouse->id_warehouse }}" {{ session('selected_warehouse_id') == $warehouse->id_warehouse ? 'selected' : '' }}>
                  {{ $warehouse->warehouse_name }}
              </option>
          @endforeach
      </select>
  </div>
  @endif

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    @if(Auth::check() && (Auth::user()->user_role === 1 || Auth::user()->hasPermissionTo('Dashboard', 'Vizualizare')))
    <li class="menu-item {{ request()->routeIs('pages-home') ? 'active' : '' }}">
      <a href="{{ url('/') }}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-smart-home"></i>
        <div class="text-truncate">Dashboard</div>
      </a>
    </li>
    @endif

    @if(Auth::check() && (Auth::user()->user_role === 1 || Auth::user()->hasPermissionTo('Utilizatori', 'Vizualizare')  ))
    <li class="menu-item {{ request()->routeIs('app-user-list') || request()->routeIs('app-access-roles') ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons ti ti-users"></i>
        <div class="text-truncate">Gestiune Utilizatori</div>
      </a>
      <ul class="menu-sub">
        @if(Auth::user()->user_role === 1 || Auth::user()->hasPermissionTo('Utilizatori', 'Vizualizare'))
        <li class="menu-item {{ request()->routeIs('app-user-list') ? 'active' : '' }}">
          <a href="{{ route('app-user-list') }}" class="menu-link">
            <div class="text-truncate">Utilizatori</div>
          </a>
        </li>
        @endif
        @if(Auth::user()->user_role === 1 || Auth::user()->hasPermissionTo('Roluri', 'Vizualizare'))
        <li class="menu-item {{ request()->routeIs('app-access-roles') ? 'active' : '' }}">
          <a href="{{ route('app-access-roles') }}" class="menu-link">
            <div class="text-truncate">Roluri</div>
          </a>
        </li>
        @endif
      </ul>
    </li>
    @endif

    @if(Auth::check() && Auth::user()->role && Auth::user()->role->role_name === 'Dev')
    <li class="menu-item {{ request()->routeIs('app-warehouse-list') ? 'active' : '' }}">
      <a href="{{ route('app-warehouse-list') }}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-building"></i>
        <div class="text-truncate">Depozite</div>
      </a>
    </li>
    @endif

    @foreach ($menuData[0]->menu as $menu)

    {{-- adding active and open class if child is active --}}

    {{-- menu headers --}}
    @if (isset($menu->menuHeader))
    <li class="menu-header small text-uppercase">
      <span class="menu-header-text">{{ $menu->menuHeader }}</span>
    </li>

    @else

    {{-- active menu method --}}
    @php
    $activeClass = null;
    $currentRouteName = Route::currentRouteName();

    if ($currentRouteName === $menu->slug) {
    $activeClass = 'active';
    }
    elseif (isset($menu->submenu)) {
    if (gettype($menu->slug) === 'array') {
    foreach($menu->slug as $slug){
    if (str_contains($currentRouteName,$slug) and strpos($currentRouteName,$slug) === 0) {
    $activeClass = 'active open';
    }
    }
    }
    else{
    if (str_contains($currentRouteName,$menu->slug) and strpos($currentRouteName,$menu->slug) === 0) {
    $activeClass = 'active open';
    }
    }

    }
    @endphp

    {{-- main menu --}}
    <li class="menu-item {{$activeClass}}">
      <a href="{{ isset($menu->url) ? url($menu->url) : 'javascript:void(0);' }}" class="{{ isset($menu->submenu) ? 'menu-link menu-toggle' : 'menu-link' }}" @if (isset($menu->target) and !empty($menu->target)) target="_blank" @endif>
        @isset($menu->icon)
        <i class="{{ $menu->icon }}"></i>
        @endisset
        <div>{{ isset($menu->name) ? __($menu->name) : '' }}</div>
        @isset($menu->badge)
        <div class="badge bg-label-{{ $menu->badge[0] }} rounded-pill ms-auto">{{ $menu->badge[1] }}</div>

        @endisset
      </a>

      {{-- submenu --}}
      @isset($menu->submenu)
      @include('layouts.sections.menu.submenu',['menu' => $menu->submenu])
      @endisset
    </li>
    @endif
    @endforeach
  </ul>

</aside>
