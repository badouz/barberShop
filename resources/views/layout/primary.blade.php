<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield("title")</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="/assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="/assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="/assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="/assets/vendors/font-awesome/css/font-awesome.min.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="/assets/vendors/font-awesome/css/font-awesome.min.css" />
    <link rel="stylesheet" href="/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="/assets/css/style.css">
    <!-- End layout styles -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logoC.png') }}">
    <style>
      :root { --barber-blue: #1769e0; --barber-blue-dark: #1454b8; }
      .bg-gradient-primary, .bg-gradient-info, .btn-gradient-primary, .badge-gradient-primary, .page-title-icon.bg-gradient-primary { background: linear-gradient(120deg, #2b83f6, #1454b8) !important; border-color: var(--barber-blue) !important; }
      .badge-gradient-info { background: #eaf2ff !important; color: #1454b8 !important; }
      .btn-gradient-primary:hover { background: var(--barber-blue-dark) !important; }
      .sidebar { background:#fbfcfe !important; border-right:1px solid #e9eef5; padding-top:1.15rem !important; }
      .sidebar .nav .nav-item { padding:0 1rem !important; margin-bottom:.2rem; }
      .sidebar .nav .nav-item .nav-link { min-height:48px; padding:.75rem .9rem !important; border-radius:10px; color:#4a5870; transition:background .18s ease,color .18s ease,transform .18s ease; }
      .sidebar .nav .nav-item .nav-link.active { background:#eaf2ff !important; color:var(--barber-blue) !important; box-shadow:inset 3px 0 0 var(--barber-blue); }
      .sidebar .nav .nav-item .nav-link.active .menu-title, .sidebar .nav .nav-item .nav-link.active .menu-icon { color:var(--barber-blue) !important; }
      .sidebar .nav .nav-item:not(.nav-profile):hover > .nav-link { background:#f0f5fc !important; color:#1454b8 !important; transform:translateX(2px); }
      .sidebar .nav .nav-item .nav-link i.menu-icon { order:0; margin:0 .75rem 0 0 !important; width:1.3rem; font-size:1.2rem; color:#8493a8; }
      .sidebar .nav .nav-item .nav-link .menu-title { order:1; flex:1; font-size:.92rem; font-weight:500; }
      .sidebar .nav .nav-item.nav-profile { padding:0 .85rem 1.1rem !important; margin:0 .15rem 1rem; border-bottom:1px solid #e8edf4; }
      .sidebar .nav .nav-item.nav-profile .nav-link { padding:.45rem .25rem !important; border-radius:10px; gap:.8rem; }
      .sidebar .nav .nav-item.nav-profile .nav-link:hover { background:transparent; }
      .sidebar-user-avatar { width:46px;height:46px;flex:0 0 46px;display:grid;place-items:center;border-radius:15px;background:linear-gradient(145deg,#2b83f6,#1454b8);color:#fff;font-size:1rem;font-weight:700;box-shadow:0 5px 12px rgba(23,105,224,.2); }
      .sidebar-user-name { color:#172b4d;font-size:.9rem;line-height:1.25; }
      .sidebar-user-role { display:inline-flex;align-items:center;gap:.25rem;color:#718096;font-size:.75rem;margin-top:.2rem; }
      .sidebar-user-role i { color:#18b9a5;font-size:.85rem; }
      .sidebar-section-label { padding:.5rem .9rem .35rem;color:#9aa7b8;font-size:.68rem;letter-spacing:.09em;font-weight:700;text-transform:uppercase; }
      .navbar.default-layout-navbar { box-shadow:0 2px 14px rgba(24,42,72,.06); border-bottom:1px solid #edf1f6; }
      .navbar .navbar-brand-wrapper { border-right:1px solid #edf1f6; }
      .navbar .navbar-brand-wrapper .navbar-brand { display:flex;align-items:center;gap:.65rem;width:100%; }
      .navbar .navbar-brand-wrapper .navbar-brand.brand-logo-mini { display:none;justify-content:center;padding:0 !important; }
      .brand-mark { width:34px;height:34px;flex:0 0 34px;display:grid;place-items:center;border-radius:10px;background:#eaf2ff;color:#1769e0;font-size:1.15rem; }
      .brand-copy { display:flex;flex-direction:column;color:#172b4d;font-weight:750;font-size:1rem;line-height:1.05; }
      .brand-copy small { margin-top:.25rem;color:#8a98ab;font-size:.58rem;letter-spacing:.12em;font-weight:700; }
      .navbar-brand-wrapper .brand-logo-mini .brand-copy { display:none; }
      .navbar-menu-wrapper { background:#fff !important;color:#53657e !important; }
      .navbar .navbar-toggler { color:#546780 !important; }
      .navbar .navbar-menu-wrapper .navbar-nav .nav-item .nav-link { color:#546780; }
      .topbar-avatar { width:34px;height:34px;display:grid;place-items:center;border-radius:50%;background:#eaf2ff;color:#1769e0;font-size:.85rem;font-weight:700; }
      .navbar .navbar-menu-wrapper .navbar-nav .nav-item.nav-profile .nav-link { gap:.55rem; }
      .navbar .navbar-menu-wrapper .navbar-nav .nav-item.nav-profile .nav-link.dropdown-toggle:after { color:#8a98ab; }
      .topbar-notification-form { margin:0; }
      .topbar-notification-toggle { position:relative; width:42px;justify-content:center;padding-inline:.35rem !important; }
      .topbar-notification-toggle > i { font-size:1.35rem !important; }
      .topbar-notification-count { position:absolute;top:13px;right:2px;min-width:17px;height:17px;padding:0 4px;border:2px solid #fff;border-radius:99px;background:#ef476f;color:#fff;font-size:.62rem;font-weight:700;line-height:13px;text-align:center; }
      .topbar-notifications-menu { width:min(360px,calc(100vw - 20px));max-height:min(70vh,520px);overflow:auto;padding:0;border:1px solid #e7edf5;border-radius:14px;box-shadow:0 14px 35px rgba(24,42,72,.16); }
      .topbar-notifications-heading { display:flex;align-items:center;justify-content:space-between;gap:.5rem;padding:1rem 1.1rem;border-bottom:1px solid #edf1f6; }
      .topbar-notifications-heading strong { color:#172b4d;font-size:.95rem; }
      .topbar-notifications-heading form { margin:0; }
      .topbar-notifications-heading button { padding:0;border:0;background:transparent;color:#1769e0;font-size:.76rem;font-weight:600; }
      .topbar-notification-item { display:flex;width:100%;gap:.75rem;padding:.85rem 1rem;border:0;border-bottom:1px solid #f0f3f7;background:#fff;text-align:left;white-space:normal; }
      .topbar-notification-item:hover,.topbar-notification-item.unread { background:#f4f8ff; }
      .topbar-notification-icon { width:36px;height:36px;flex:0 0 36px;display:grid;place-items:center;border-radius:11px;background:#eaf2ff;color:#1769e0;font-size:1.05rem; }
      .topbar-notification-copy { min-width:0;display:block;flex:1; }
      .topbar-notification-copy strong { display:block;color:#26364d;font-size:.82rem; }
      .topbar-notification-copy span { display:block;margin-top:.2rem;color:#68788e;font-size:.75rem;line-height:1.4; }
      .topbar-notification-copy small { display:block;margin-top:.35rem;color:#97a3b3;font-size:.68rem; }
      .topbar-notifications-empty { padding:1.5rem 1rem;text-align:center;color:#8492a6;font-size:.82rem; }
      .topbar-logout-form { margin:0; }
      .topbar-logout { width:38px;height:38px;display:grid;place-items:center;border:1px solid #fee2e2;border-radius:11px;background:#fff7f7;color:#d64545;transition:background .18s,color .18s; }
      .topbar-logout:hover { background:#d64545;color:#fff; }
      .navbar-dropdown form .dropdown-item { width:100%;display:flex;align-items:center;border:0;background:transparent;text-align:left; }
      .text-primary { color: var(--barber-blue) !important; }
      a[style*="#9a55ff"] { color: var(--barber-blue) !important; }
      @media (max-width: 767.98px) {
        .content-wrapper { padding: 1rem !important; }
        .page-header { margin-bottom: 1rem !important; }
        .navbar-menu-wrapper { padding-inline: .5rem !important; }
        .navbar-nav-right { gap: .2rem; }
        .language-switcher button span { display: none; }
      }
      @media (max-width: 991.98px) {
        .navbar .navbar-brand-wrapper .navbar-brand.brand-logo { display:none; }
        .navbar .navbar-brand-wrapper .navbar-brand.brand-logo-mini { display:flex;width:100%; }
        .sidebar { padding-top:.85rem !important; box-shadow:-8px 8px 25px rgba(25,45,80,.12); }
        .sidebar .nav .nav-item { padding-inline:.75rem !important; }
        .sidebar .nav .nav-item.nav-profile { margin-inline:.1rem; }
      }
    </style>
      @include('partials.analytics')
  </head>
  <body>
    <div class="container-scroller">
     
      <!-- partial:partials/_navbar.html -->
      <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
          <a class="navbar-brand brand-logo" href="{{ route('dashboard') }}" aria-label="7assen, tableau de bord"><span class="brand-mark"><i class="mdi mdi-content-cut"></i></span><span class="brand-copy">7assen<small>ESPACE PRO</small></span></a>
          <a class="navbar-brand brand-logo-mini" href="{{ route('dashboard') }}" aria-label="7assen, tableau de bord"><span class="brand-mark"><i class="mdi mdi-content-cut"></i></span></a>
        </div>
        <div class="navbar-menu-wrapper d-flex align-items-stretch">
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-menu"></span>
          </button>
          <ul class="navbar-nav navbar-nav-right">
            <li class="nav-item d-flex align-items-center px-2">
              @include('partials.language-switch')
            </li>
            <li class="nav-item nav-profile dropdown">
              <a class="nav-link dropdown-toggle" id="profileDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="topbar-avatar" aria-hidden="true">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                <div class="nav-profile-text">
                  <p class="mb-0 text-black">{{ Auth::user()->name }}</p>
                </div>
              </a>
              <div class="dropdown-menu navbar-dropdown" aria-labelledby="profileDropdown">
                <form action="{{route('logout')}}" method="post">
                    @csrf
                    <button type="submit" class="dropdown-item"><i class="mdi mdi-logout me-2 text-primary"></i>Déconnexion</button>
                </form>
              </div>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle topbar-notification-toggle" id="notificationsDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false" aria-label="{{ app()->getLocale() === 'fr' ? 'Notifications' : 'Notifications' }}">
                <i class="mdi mdi-bell-outline"></i>
                @if($unreadNotificationCount > 0)<span class="topbar-notification-count">{{ $unreadNotificationCount > 9 ? '9+' : $unreadNotificationCount }}</span>@endif
              </a>
              <div class="dropdown-menu dropdown-menu-end topbar-notifications-menu" aria-labelledby="notificationsDropdown">
                <div class="topbar-notifications-heading">
                  <strong>{{ app()->getLocale() === 'fr' ? 'Notifications' : 'Notifications' }}</strong>
                  @if($unreadNotificationCount > 0)
                    <form action="{{ route('notifications.read-all') }}" method="POST">@csrf<button type="submit">{{ app()->getLocale() === 'fr' ? 'Tout marquer comme lu' : 'Mark all as read' }}</button></form>
                  @endif
                </div>
                @forelse($navNotifications as $notification)
                  @php($notificationData = $notification->data ?? [])
                  <form class="topbar-notification-form" action="{{ route('notifications.open', $notification->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="topbar-notification-item {{ $notification->read_at ? '' : 'unread' }}">
                      <span class="topbar-notification-icon"><i class="mdi mdi-calendar-check"></i></span>
                      <span class="topbar-notification-copy">
                        <strong>{{ app()->getLocale() === 'fr' ? 'Nouvelle réservation' : 'New reservation' }}</strong>
                        <span>{{ app()->getLocale() === 'fr' ? (($notificationData['reservation_name'] ?? 'Un client') . ' · ' . ($notificationData['shop_name'] ?? 'Salon') . ' · ' . \Illuminate\Support\Carbon::parse($notificationData['date'] ?? now())->format('d/m/Y') . ' à ' . ($notificationData['time'] ?? '')) : (($notificationData['reservation_name'] ?? 'A client') . ' · ' . ($notificationData['shop_name'] ?? 'Shop') . ' · ' . \Illuminate\Support\Carbon::parse($notificationData['date'] ?? now())->format('m/d/Y') . ' at ' . ($notificationData['time'] ?? '')) }}</span>
                        <small>{{ $notification->created_at->format('d/m/Y H:i') }}</small>
                      </span>
                    </button>
                  </form>
                @empty
                  <div class="topbar-notifications-empty"><i class="mdi mdi-bell-check-outline d-block mb-2" style="font-size:1.5rem"></i>{{ app()->getLocale() === 'fr' ? 'Aucune notification pour le moment.' : 'No notifications yet.' }}</div>
                @endforelse
                @if($navNotifications->isNotEmpty())
                  <a class="dropdown-item py-3 text-center small fw-bold text-primary" href="{{ route('admin.reservations.index') }}">{{ app()->getLocale() === 'fr' ? 'Voir les réservations' : 'View reservations' }}</a>
                @endif
              </div>
            </li>
            <li class="nav-item d-none d-lg-block full-screen-link">
              <a class="nav-link">
                <i class="mdi mdi-fullscreen" id="fullscreen-button"></i>
              </a>
            </li>
            <li class="nav-item d-none d-lg-flex align-items-center ms-2">
              <form class="topbar-logout-form" action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="topbar-logout" title="Déconnexion" aria-label="Déconnexion"><i class="mdi mdi-logout-variant"></i></button>
              </form>
            </li>
          </ul>
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="mdi mdi-menu"></span>
          </button>
        </div>
      </nav>
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_sidebar.html -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
          <ul class="nav">
            <li class="nav-item nav-profile">
              <div class="nav-link" aria-label="Compte de {{ Auth::user()->name }}">
                <span class="sidebar-user-avatar" aria-hidden="true">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                <div class="nav-profile-text d-flex flex-column">
                  <span class="sidebar-user-name font-weight-bold">{{ Auth::user()->name }}</span>
                  <span class="sidebar-user-role"><i class="mdi mdi-check-decagram"></i>{{ Auth::user()->isAdmin() ? 'Administrateur' : 'Gestionnaire de salon' }}</span>
                </div>
              </div>
            </li>
            <li class="sidebar-section-label">Espace de gestion</li>
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="mdi mdi-view-dashboard menu-icon"></i>
                <span class="menu-title">Tableau de bord</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}" href="{{ route('admin.reservations.index') }}">
                <i class="mdi mdi-calendar-check menu-icon"></i>
                <span class="menu-title">Réservations</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('barbershop.*') ? 'active' : '' }}" href="{{ route('barbershop.index') }}">
                <i class="mdi mdi-store menu-icon"></i>
                <span class="menu-title">Salons</span>
              </a>
            </li>
            @if(Auth::user()->isAdmin())
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                <i class="mdi mdi-account-group menu-icon"></i>
                <span class="menu-title">Utilisateurs</span>
              </a>
            </li>
            @endif
          </ul>
        </nav>
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-view-dashboard"></i>
                </span> @yield('title', 'Tableau de bord')
              </h3>
              <nav aria-label="breadcrumb">
                <ul class="breadcrumb">
                  <li class="breadcrumb-item active" aria-current="page">
                    <a href="{{ route('dashboard') }}" class="text-decoration-none">Espace pro</a>
                    <i class="mdi mdi-chevron-right icon-sm text-muted align-middle mx-1"></i>
                    <span>{{ trim(strip_tags($__env->yieldContent('title'))) ?: 'Tableau de bord' }}</span>
                  </li>
                </ul>
              </nav>
            </div>
            <div class="row">
                @yield("content")
</div>
             
          </div>
          <!-- content-wrapper ends -->
          <!-- partial:partials/_footer.html -->
          <footer class="footer">
            <div class="d-sm-flex justify-content-center justify-content-sm-between">
              <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2023 <a href="https://www.bootstrapdash.com/" target="_blank">BootstrapDash</a>. All rights reserved.</span>
              <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Hand-crafted & made with <i class="mdi mdi-heart text-danger"></i></span>
            </div>
          </footer>
          <!-- partial -->
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="/assets/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="/assets/vendors/chart.js/chart.umd.js"></script>
    <script src="/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="/assets/js/off-canvas.js"></script>
    <script src="/assets/js/misc.js"></script>
    <script src="/assets/js/settings.js"></script>
    <script src="/assets/js/todolist.js"></script>
    <script src="/assets/js/jquery.cookie.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="/assets/js/dashboard.js"></script>
    <!-- End custom js for this page -->
  </body>
</html>
