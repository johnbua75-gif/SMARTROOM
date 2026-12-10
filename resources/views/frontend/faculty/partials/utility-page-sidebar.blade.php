<style>
  .utility-shell{min-height:100vh;background:#f4f6fb;color:#0f1729;font-family:'DM Sans',Arial,sans-serif}
  .utility-sidebar{position:fixed;inset:0 auto 0 0;z-index:20;display:flex;width:240px;flex-direction:column;background:#0b1640;color:#fff}
  .utility-brand{display:flex;align-items:center;gap:12px;padding:24px 20px;border-bottom:1px solid rgba(255,255,255,.1);color:#fff;text-decoration:none}
  .utility-brand-mark{display:grid;width:40px;height:40px;place-items:center;border-radius:10px;background:#f5c518;color:#0b1640}
  .utility-brand-name{font-weight:800}.utility-brand-name span{color:#f5c518}
  .utility-nav-label{padding:18px 22px 8px;color:rgba(255,255,255,.48);font-size:.68rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase}
  .utility-nav{display:grid;gap:4px;padding:0 12px;margin:0;list-style:none}
  .utility-nav a{display:flex;min-height:42px;align-items:center;gap:11px;padding:8px 11px;border-radius:8px;color:rgba(255,255,255,.72);font-size:.84rem;text-decoration:none}
  .utility-nav a:hover,.utility-nav a.active{background:rgba(245,197,24,.14);color:#f5c518}
  .utility-nav a i{width:20px;text-align:center}
  .utility-sidebar-footer{margin-top:auto;padding:16px 18px;border-top:1px solid rgba(255,255,255,.1)}
  .utility-user-name{font-size:.84rem;font-weight:700}.utility-user-department{margin-top:3px;color:rgba(255,255,255,.55);font-size:.74rem}
  .utility-signout{margin-top:12px}
  .utility-signout button{display:flex;width:100%;align-items:center;gap:9px;padding:9px 0;border:0;background:transparent;color:rgba(255,255,255,.72);font:inherit;text-align:left;cursor:pointer}
  .utility-main{min-height:100vh;margin-left:240px;padding:38px;max-width:1400px}
  .utility-mobile-nav{display:none}
  .utility-header{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;margin-bottom:26px}
  .utility-header h1{margin:0;color:#0b1640;font-size:1.55rem;font-weight:800}
  .utility-header p{margin:6px 0 0;color:#64748b;font-size:.88rem}
  .utility-card{padding:22px;border:1px solid #e2e8f0;border-radius:14px;background:#fff;box-shadow:0 2px 8px rgba(15,23,42,.05)}
  @media(max-width:768px){.utility-sidebar{display:none}.utility-mobile-nav{position:fixed;inset:0 0 auto;z-index:30;display:flex;min-height:58px;align-items:center;justify-content:space-between;padding:8px 16px;background:#0b1640}.utility-mobile-nav .utility-brand{padding:0;border:0}.utility-mobile-menu summary{display:flex;align-items:center;gap:8px;min-height:40px;padding:8px 12px;border:1px solid rgba(255,255,255,.24);border-radius:8px;color:#fff;cursor:pointer;list-style:none}.utility-mobile-menu summary::-webkit-details-marker{display:none}.utility-mobile-panel{position:absolute;top:calc(100% + 6px);right:12px;display:grid;gap:3px;width:min(270px,calc(100vw - 24px));padding:8px;border:1px solid #e2e8f0;border-radius:10px;background:#fff;box-shadow:0 10px 26px rgba(15,23,42,.18)}.utility-mobile-panel a{display:flex;min-height:40px;align-items:center;gap:9px;padding:8px 10px;border-radius:7px;color:#0f1729;font-size:.84rem;text-decoration:none}.utility-mobile-panel a:hover,.utility-mobile-panel a.active{background:#e8ecfb;color:#0b1640}.utility-mobile-panel i{width:18px;text-align:center}.utility-main{margin:0;padding:76px 16px 24px}}
  .utility-mobile-panel button{display:flex;width:100%;min-height:40px;align-items:center;gap:9px;padding:8px 10px;border:0;border-radius:7px;background:transparent;color:#0f1729;font:inherit;font-size:.84rem;text-align:left;cursor:pointer}
  .utility-mobile-panel button:hover{background:#e8ecfb;color:#0b1640}
</style>
<nav class="utility-mobile-nav" aria-label="Faculty navigation">
  <a class="utility-brand" href="{{ route('faculty.dashboard') }}">
    <span class="utility-brand-mark"><i class="fas fa-door-open" aria-hidden="true"></i></span>
    <span class="utility-brand-name">Smart<span>Room</span></span>
  </a>
  <details class="utility-mobile-menu">
    <summary><i class="fas fa-bars" aria-hidden="true"></i>Menu</summary>
    <div class="utility-mobile-panel">
      <a href="{{ route('faculty.dashboard') }}"><i class="fas fa-chart-line" aria-hidden="true"></i>Dashboard</a>
      <a href="{{ route('faculty.rooms') }}"><i class="fas fa-door-open" aria-hidden="true"></i>Rooms</a>
      <a href="{{ route('faculty.reservations') }}" @class(['active' => request()->routeIs('faculty.reservations')])><i class="fas fa-calendar-check" aria-hidden="true"></i>Reservations</a>
      <a href="{{ route('faculty.schedule') }}"><i class="fas fa-clock" aria-hidden="true"></i>Schedule</a>
      <a href="{{ route('faculty.attendance') }}"><i class="fas fa-clipboard-check" aria-hidden="true"></i>Attendance</a>
      <a href="{{ route('faculty.rfid.verification') }}"><i class="fas fa-id-card" aria-hidden="true"></i>RFID</a>
      <a href="{{ route('faculty.notifications') }}"><i class="fas fa-bell" aria-hidden="true"></i>Notifications</a>
      <a href="{{ route('faculty.reports') }}"><i class="fas fa-chart-bar" aria-hidden="true"></i>Reports</a>
      <a href="{{ route('faculty.profile') }}" @class(['active' => request()->routeIs('faculty.profile')])><i class="fas fa-user" aria-hidden="true"></i>My profile</a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="utility-mobile-panel-link"><i class="fas fa-arrow-right-from-bracket" aria-hidden="true"></i>Sign out</button>
      </form>
    </div>
  </details>
</nav>
<aside class="utility-sidebar" aria-label="Faculty navigation">
  <a class="utility-brand" href="{{ route('faculty.dashboard') }}">
    <span class="utility-brand-mark"><i class="fas fa-door-open" aria-hidden="true"></i></span>
    <span class="utility-brand-name">Smart<span>Room</span></span>
  </a>
  <span class="utility-nav-label">Faculty workspace</span>
  <ul class="utility-nav">
    <li><a href="{{ route('faculty.dashboard') }}"><i class="fas fa-chart-line" aria-hidden="true"></i>Dashboard</a></li>
    <li><a href="{{ route('faculty.rooms') }}"><i class="fas fa-door-open" aria-hidden="true"></i>Rooms</a></li>
    <li><a href="{{ route('faculty.reservations') }}" @class(['active' => request()->routeIs('faculty.reservations')])><i class="fas fa-calendar-check" aria-hidden="true"></i>Reservations</a></li>
    <li><a href="{{ route('faculty.schedule') }}"><i class="fas fa-clock" aria-hidden="true"></i>Schedule</a></li>
    <li><a href="{{ route('faculty.attendance') }}"><i class="fas fa-clipboard-check" aria-hidden="true"></i>Attendance</a></li>
    <li><a href="{{ route('faculty.rfid.verification') }}"><i class="fas fa-id-card" aria-hidden="true"></i>RFID</a></li>
    <li><a href="{{ route('faculty.notifications') }}"><i class="fas fa-bell" aria-hidden="true"></i>Notifications</a></li>
    <li><a href="{{ route('faculty.reports') }}"><i class="fas fa-chart-bar" aria-hidden="true"></i>Reports</a></li>
    <li><a href="{{ route('faculty.profile') }}" @class(['active' => request()->routeIs('faculty.profile')])><i class="fas fa-user" aria-hidden="true"></i>My profile</a></li>
  </ul>
  <div class="utility-sidebar-footer">
    <div class="utility-user-name">{{ request()->user()?->name }}</div>
    <div class="utility-user-department">{{ request()->user()?->department ?: 'Faculty' }}</div>
    <form class="utility-signout" method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit"><i class="fas fa-arrow-right-from-bracket" aria-hidden="true"></i>Sign out</button>
    </form>
  </div>
</aside>
