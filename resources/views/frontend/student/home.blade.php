@php
$studentName = optional($student)->name ?? 'Student';
$firstName = \Illuminate\Support\Str::before($studentName, ' ');
$hour = now()->hour;
$greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
$weekStart = now()->startOfWeek();
$weekEnd = $weekStart->copy()->addDays(6);
$weekDays = collect(range(0, 6))->map(fn (int $offset) => $weekStart->copy()->addDays($offset));
$weekRangeLabel = $weekStart->format('M j').' - '.$weekEnd->format('M j');
$todaySchedules = collect($todaySchedules ?? []);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SmartRoom - Student Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
/* Sidebar */
    #sidebar { width: 230px; min-height: 100vh; background: #fff; border-right: 1px solid #e8eaf0; }
    .brand-icon { background: var(--gold); border-radius: 10px; width: 42px; height: 42px; display:grid; place-items:center; }
    .nav-link { color: #555; border-radius: 10px; padding: .55rem 1rem; font-weight: 500; }
    .nav-link:hover, .nav-link.active { background: #F0F4FF; color: var(--navy); }
    .nav-link.active::after { content:''; display:inline-block; width:7px; height:7px; background:var(--navy); border-radius:50%; margin-left:auto; }
    .avatar { width:38px; height:38px; background:var(--navy); border-radius:50%; display:grid; place-items:center; color:#fff; font-weight:700; font-size:.85rem; }

    /* ═══════════════════════════════════════════════
       MAIN CONTENT - scoped so the sidebar is untouched
    ═══════════════════════════════════════════════ */
    main {
      --panel-border: #e7e9f0;
      --panel-shadow: 0 1px 3px rgba(15,23,41,.05);
      --panel-shadow-hover: 0 10px 24px rgba(15,23,41,.08);
      --muted: #8891a3;
      --muted-2: #b0b8c7;
      font-family: 'DM Sans', 'Segoe UI', sans-serif;
    }
    main h1, main h2, main h3, main h4, main h5, main h6 {
      font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
      font-weight: 700; letter-spacing: -0.015em; color: #0f1729;
    }
    main .text-muted { color: var(--muted) !important; }
    main .badge { border-radius: 999px; font-weight: 600; letter-spacing: .01em; }
    main .btn { border-radius: 10px; transition: all .2s cubic-bezier(.4,0,.2,1); border: 1px solid transparent; font-weight: 600; }
    main .bg-white { background-color: #fff !important; }
    main .rounded-4 { border-radius: 16px !important; }
    main .border { border: 1px solid var(--panel-border) !important; }
    main .shadow-sm { box-shadow: var(--panel-shadow) !important; }

    .student-dashboard-topbar { margin-bottom: 22px; }
    .student-dashboard-breadcrumbs { display:flex; align-items:center; gap:9px; margin-bottom:20px; color:#7a849a; font-size:.76rem; }
    .student-dashboard-breadcrumbs a { color:#596782; text-decoration:none; }
    .student-dashboard-breadcrumbs a:hover { color:var(--navy); }
    .student-dashboard-breadcrumbs [aria-current="page"] { color:var(--navy); font-weight:700; }
    .student-dashboard-heading { display:flex; align-items:flex-end; justify-content:space-between; gap:18px; }
    .student-dashboard-heading h1 { margin:0; color:#0b1640; font-size:1.55rem; font-weight:800; }
    .student-dashboard-heading h1 span { color:#1a2f80; }
    .student-dashboard-heading p { margin:6px 0 0; color:#72809a; font-size:.83rem; }
    .student-dashboard-heading-action { display:inline-flex; min-height:38px; align-items:center; gap:8px; padding:0 12px; border:1px solid #dfe4ef; border-radius:9px; background:#fff; color:#17265f; font-size:.78rem; font-weight:700; text-decoration:none; white-space:nowrap; }
    .student-dashboard-heading-action:hover { border-color:#c8d1e4; background:#f8faff; color:#0b1640; }
    .student-home-hero { margin:0 0 20px; padding:0; overflow:visible; background:transparent; border:0; box-shadow:none; }
    .student-home-stats { position:relative; z-index:1; padding:0; background:transparent; border:none; box-shadow:none; }
    .student-home-stats > .row { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; margin:0; }
    .student-home-stats > .row > .col-md-4 { width:auto; max-width:none; min-width:0; padding:0; }
    .stat-card { display:flex; min-height:90px; align-items:center; gap:14px; padding:16px 18px; border:1px solid #e6eaf2; border-radius:13px; background:#fff; box-shadow:0 2px 8px rgba(15,23,42,.04); position:relative; overflow:hidden; transition:all .2s ease; }
    .stat-card:hover { border-color:#cfd8e8; box-shadow:0 8px 22px rgba(15,23,42,.08); transform:translateY(-1px); }
    .stat-card::after { content:''; position:absolute; top:-35px; right:-30px; width:95px; height:95px; border-radius:50%; background:var(--tint,rgba(11,22,64,.05)); pointer-events:none; }
    .stat-card[data-tone="amber"] { --tint:rgba(245,197,24,.13); }
    .stat-card[data-tone="navy"] { --tint:rgba(37,99,235,.08); }
    .stat-card[data-tone="green"] { --tint:rgba(15,157,88,.11); }
    .stat-icon-chip { display:grid; width:42px; height:42px; flex:0 0 42px; place-items:center; margin:0; border-radius:10px; font-size:1rem; position:relative; z-index:1; }
    .stat-card[data-tone="amber"] .stat-icon-chip { background:#fff2d6; color:#a9760c; }
    .stat-card[data-tone="navy"] .stat-icon-chip { background:#e9efff; color:#3159b8; }
    .stat-card[data-tone="green"] .stat-icon-chip { background:#e2f7ec; color:#0f8b50; }
    .stat-card-copy { min-width:0; position:relative; z-index:1; }
    .stat-card .stat-label { margin:0 0 4px; color:#74809a; font-size:.72rem; font-weight:600; }
    .stat-card .stat-value { color:#0b1640; font-family:'Plus Jakarta Sans',sans-serif; font-size:1.38rem; font-weight:800; line-height:1.15; }
    .stat-card .stat-note { margin-top:3px; color:#7c879c; font-size:.68rem; }
    .stat-card-link { color:inherit; text-decoration:none; }
    .stat-card-link:hover { color:inherit; }

    /* ── Next Class Banner ────────────────────────── */
    .next-banner {
      position:relative; overflow:hidden;
      background: linear-gradient(120deg, var(--gold) 0%, #ffd94d 100%);
      border-radius: 16px; border: 1px solid #ecd27a;
      box-shadow: 0 10px 26px rgba(245,197,24,.28);
    }
    .next-banner::after {
      content:''; position:absolute; top:-40px; right:-30px; width:190px; height:190px; border-radius:50%;
      background: rgba(255,255,255,.22); pointer-events:none;
    }
    .next-banner > * { position:relative; z-index:1; }
    .next-banner .eyebrow { font-size:.72rem; font-weight:800; letter-spacing:.12em; color: var(--navy); opacity:.8; }
    .next-banner .btn-view { background: var(--navy); color: #fff; border-radius: 10px; flex:1; }
    .next-banner .btn-view:hover { background:#141f52; }
    .next-banner .btn-nav  { background: rgba(255,255,255,.55); color: var(--navy); border-radius: 10px; font-weight:600; border: 1px solid rgba(11,22,64,.14); backdrop-filter: blur(4px); }
    .next-banner .btn-nav:hover { background: rgba(255,255,255,.8); }

    /* ── Panels ───────────────────────────────────── */
    .panel-title { font-family:'Plus Jakarta Sans',sans-serif; font-weight:700; font-size:.95rem; color:#0f1729; }

    /* ── Schedule rows ────────────────────────────── */
    .schedule-row {
      border-radius: 14px; transition: all .2s cubic-bezier(.4,0,.2,1);
      border: 1px solid transparent; position:relative;
    }
    .schedule-row:hover { background: #f8f9fd; border-color: var(--panel-border); transform: translateX(2px); }
    .time-badge {
      background: #f5f6fa; border-radius: 10px; font-size: .7rem; font-weight: 800; color: var(--navy);
      line-height:1.15; width: 54px; text-align:center; padding: 7px 0; border: 1px solid var(--panel-border);
    }
    .time-badge.pm { color: var(--text-3, #7c8a9e); background: var(--bg, #f0f2f8); }
    .schedule-row .course-badge { background:#f0f2fb; color:#374151; font-weight:600; }
    .schedule-row .soon-badge { background:#fdf3d6; color:#a9760c; }

    /* ── Quick actions ────────────────────────────── */
    .qa-card {
      border-radius: 14px; border: 1px solid var(--panel-border); background: #fff; cursor:pointer;
      transition: all .2s cubic-bezier(.4,0,.2,1); box-shadow: var(--panel-shadow); padding: 16px;
    }
    .qa-card:hover { box-shadow: var(--panel-shadow-hover); border-color: #d7dcea; transform: translateY(-2px); }
    .qa-icon { width:44px; height:44px; border-radius:11px; display:grid; place-items:center; font-size:1.2rem; background: #e9ecfa; color: var(--navy); flex-shrink:0; }
    .qa-arrow { margin-left:auto; color: var(--muted-2); transition: transform .2s; }
    .qa-card:hover .qa-arrow { transform: translateX(3px); color: var(--navy); }

    .notice-card { background: #fff; border-radius: 14px; border: 1px solid var(--panel-border); box-shadow: var(--panel-shadow); padding: 16px; }
    .notice-card .qa-icon { background:#e6f0fe; color:#1d4ed8; }

    .student-notification-panel {
      background: linear-gradient(135deg, #ffffff 0%, #f8faff 100%);
      border: 1px solid var(--panel-border);
      border-radius: 18px;
      box-shadow: var(--panel-shadow);
      overflow: hidden;
      margin-bottom: 24px;
    }
    .student-notification-header {
      display: flex; align-items: center; justify-content: space-between; gap: 16px;
      padding: 18px 20px 14px; border-bottom: 1px solid var(--panel-border);
    }
    .student-notification-header h2 {
      margin: 0; font-size: 1rem; color: #0f1729; font-family:'Plus Jakarta Sans',sans-serif;
    }
    .student-notification-badge {
      display: inline-flex; align-items: center; gap: 6px;
      background: #eef6ff; color: #1d4ed8; border: 1px solid #dbeafe; border-radius: 999px;
      padding: 6px 10px; font-size: .72rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase;
    }
    .student-notification-grid {
      display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; padding: 18px 20px 20px;
    }
    .student-notification-item {
      display: flex; gap: 12px; align-items: flex-start; padding: 14px 12px; border-radius: 14px;
      background: #fff; border: 1px solid var(--panel-border); transition: all .2s ease;
    }
    .student-notification-item:hover { transform: translateY(-2px); border-color: #d9e1f4; box-shadow: 0 8px 20px rgba(15,23,41,.05); }
    .student-notification-icon {
      width: 38px; height: 38px; border-radius: 12px; display: grid; place-items: center; background: #eef2ff; color: var(--navy); font-size: 1rem; flex-shrink: 0;
    }
    .student-notification-item[data-type="schedule"] .student-notification-icon { background: #fff1d8; color: #b7791f; }
    .student-notification-item[data-type="room"] .student-notification-icon { background: #e0f2fe; color: #0f766e; }
    .student-notification-item[data-type="attendance"] .student-notification-icon { background: #ecfdf5; color: #15803d; }
    .student-notification-content { min-width: 0; }
    .student-notification-title { font-size: .87rem; font-weight: 700; color: #111827; margin-bottom: 4px; }
    .student-notification-body { font-size: .78rem; color: var(--muted); line-height: 1.6; }
    .student-notification-meta {
      display: inline-flex; align-items: center; margin-top: 8px; font-size: .68rem; color: var(--navy); font-weight: 700; letter-spacing: .02em;
      background: #f3f7ff; border: 1px solid #dde7ff; border-radius: 999px; padding: 4px 8px;
    }
    .student-notification-item a { text-decoration: none; color: inherit; }
    .student-notification-item[data-type="announcement"] .student-notification-icon { background: #eef6ff; color: #1d4ed8; }
    .student-notification-empty { grid-column: 1 / -1; padding: 26px 20px; text-align: center; color: var(--muted); }
    .student-notification-empty i { display: block; margin-bottom: 8px; font-size: 1.35rem; color: var(--muted-2); }

    .home-empty { padding: 2.4rem 1rem; text-align: center; color: var(--muted); }
    .home-empty-icon { width: 48px; height: 48px; margin: 0 auto 12px; display: grid; place-items: center; border-radius: 14px; background: #f5f6fa; color: var(--muted-2); font-size: 1.35rem; border: 1px solid var(--panel-border); }

    @media (max-width:768px) {
      .student-home-hero { margin:0 -16px 20px; padding:24px 16px; }
      .student-home-hero-copy { align-items:flex-start; margin-bottom:16px; }
      .student-home-stats > .row {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        margin-inline: 0;
      }
      .student-home-stats > .row > .col-md-4 {
        width: auto;
        max-width: none;
        min-width: 0;
        flex: none;
        padding: 0;
      }
      .student-home-stats .stat-card {
        height: 100%;
        min-height: 104px;
        padding: 11px 9px;
        border-radius: 11px;
      }
      .student-home-stats .stat-card::after {
        top: -18px;
        right: -17px;
        width: 58px;
        height: 58px;
        opacity: .75;
      }
      .student-home-stats .stat-icon-chip {
        width: 28px;
        height: 28px;
        margin-bottom: 8px;
        border-radius: 8px;
        font-size: .85rem;
      }
      .student-home-stats .stat-card .stat-value {
        font-size: 1.3rem;
      }
      .student-home-stats .stat-card .stat-label {
        min-height: 2.3em;
        margin-top: 5px;
        font-size: .75rem;
        line-height: 1.15;
      }
      .student-notification-grid { grid-template-columns: 1fr; padding: 14px; }
      .student-notification-header { padding: 16px; }
    }
    @media (max-width: 768px) { #sidebar { width: 100%; min-height: auto; } body > .d-flex { display: block !important; } main { padding: 1.25rem !important; } }
    .student-dashboard-overview { display:grid; grid-template-columns:minmax(0,1.55fr) minmax(270px,.9fr); align-items:start; gap:18px; margin-bottom:22px; }
    .student-notification-panel { margin-bottom:0; border:1px solid #e4e9f2; border-radius:14px; background:#fff; box-shadow:0 3px 12px rgba(15,23,42,.04); }
    .student-notification-header { padding:17px 18px 14px; align-items:flex-start; border-bottom:1px solid #edf0f5; }
    .student-notification-heading h2 { margin:0; color:#0b1640; font-size:.94rem; font-weight:800; }
    .student-notification-heading p { margin:4px 0 0; color:#7a849a; font-size:.7rem; }
    .student-notification-badge { padding:5px 9px; border:0; background:#e9efff; color:#3159b8; font-size:.65rem; letter-spacing:0; text-transform:none; white-space:nowrap; }
    .student-notification-filters { display:flex; gap:6px; padding:11px 16px; overflow-x:auto; border-bottom:1px solid #edf0f5; scrollbar-width:thin; }
    .student-notification-filter { display:inline-flex; min-height:29px; align-items:center; gap:5px; padding:4px 9px; border:1px solid #e2e7f0; border-radius:999px; background:#fff; color:#58657d; font-size:.67rem; font-weight:600; white-space:nowrap; cursor:pointer; }
    .student-notification-filter:hover:not(:disabled) { border-color:#c8d2e5; color:#17265f; }
    .student-notification-filter:disabled { opacity:.45; cursor:not-allowed; }
    .student-notification-filter.is-active { border-color:#0b1640; background:#0b1640; color:#fff; }
    .student-notification-filter:focus-visible { outline:3px solid #9db5f7; outline-offset:2px; }
    .student-notification-grid { display:block; padding:0; }
    .student-notification-item { display:flex; gap:12px; align-items:flex-start; padding:14px 18px; border:0; border-bottom:1px solid #edf0f5; border-radius:0; background:#fff; transition:background .15s ease; }
    .student-notification-item:last-child { border-bottom:0; }
    .student-notification-item:hover { transform:none; border-color:#edf0f5; background:#f9faff; box-shadow:none; }
    .student-notification-item[data-type="schedule"] { background:#fff9eb; }
    .student-notification-item[data-type="schedule"]:hover { background:#fff5dd; }
    .student-notification-item[hidden] { display:none !important; }
    .student-notification-icon { width:34px; height:34px; flex:0 0 34px; border-radius:9px; }
    .student-notification-title { margin-bottom:3px; color:#17233f; font-size:.78rem; }
    .student-notification-body { color:#6f7d96; font-size:.7rem; line-height:1.5; }
    .student-notification-meta { margin-top:5px; padding:0; border:0; background:transparent; color:#52617d; font-size:.63rem; font-weight:600; }
    .student-notification-empty { padding:28px 16px; color:#77839a; font-size:.78rem; }
    .student-notification-empty i { font-size:1.2rem; }
    .student-week-card { padding:17px 16px 16px; border:1px solid #e4e9f2; border-radius:14px; background:#fff; box-shadow:0 3px 12px rgba(15,23,42,.04); }
    .student-week-card-header { display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:16px; }
    .student-week-card-header h2 { margin:0; color:#0b1640; font-size:.94rem; font-weight:800; }
    .student-week-range { color:#71809b; font-size:.66rem; }
    .student-week-days { display:grid; grid-template-columns:repeat(7,minmax(0,1fr)); gap:5px; margin-bottom:16px; }
    .student-week-day { display:flex; min-height:48px; flex-direction:column; align-items:center; justify-content:center; gap:3px; border:1px solid transparent; border-radius:9px; color:#5f6e88; }
    .student-week-day span { font-size:.59rem; }
    .student-week-day strong { color:#0b1640; font-size:.68rem; font-weight:700; }
    .student-week-day.is-today { border-color:#0b1640; background:#0b1640; color:#d5defd; box-shadow:0 4px 10px rgba(11,22,64,.16); }
    .student-week-day.is-today strong { color:#fff; }
    .student-week-content { display:flex; min-height:126px; flex-direction:column; align-items:center; justify-content:center; padding:15px 12px; border:1px dashed #dfe5ef; border-radius:11px; text-align:center; }
    .student-week-content-icon { display:grid; width:32px; height:32px; place-items:center; margin-bottom:8px; border-radius:9px; background:#f0f3fa; color:#74809a; }
    .student-week-content h3 { margin:0; color:#17233f; font-size:.78rem; font-weight:800; }
    .student-week-content p { max-width:225px; margin:5px 0 12px; color:#74809a; font-size:.67rem; line-height:1.5; }
    .student-week-action { display:inline-flex; min-height:34px; align-items:center; justify-content:center; padding:0 13px; border-radius:8px; background:#0b1640; color:#fff; font-size:.68rem; font-weight:700; text-decoration:none; }
    .student-week-action:hover { background:#1a2f80; color:#fff; }
    .student-week-scheduled { margin:0 0 12px; color:#52617d; font-size:.72rem; }
    .student-week-scheduled strong { color:#0b1640; }
    .student-week-content .student-week-action-secondary { background:#eef2fb; color:#17265f; }
    .student-week-content .student-week-action-secondary:hover { background:#e1e8f7; color:#0b1640; }
    @media (max-width: 1000px) { .student-dashboard-overview { grid-template-columns:minmax(0,1.25fr) minmax(250px,.85fr); gap:14px; } }
    @media (max-width: 820px) { .student-dashboard-overview { grid-template-columns:1fr; } }
    .student-dashboard-lower { display:grid; grid-template-columns:minmax(0,1.4fr) minmax(260px,.9fr); align-items:start; gap:18px; margin-bottom:22px; }
    .student-schedule-panel, .student-quick-actions { padding:18px; border:1px solid #e4e9f2; border-radius:14px; background:#fff; box-shadow:0 3px 12px rgba(15,23,42,.04); }
    .student-section-heading { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:12px; }
    .student-section-heading h2 { margin:0; color:#0b1640; font-size:.94rem; font-weight:800; }
    .student-section-heading p { margin:4px 0 0; color:#7a849a; font-size:.68rem; }
    .student-section-link { display:inline-flex; min-height:32px; align-items:center; gap:6px; padding:0 9px; border-radius:8px; background:#f0f3fa; color:#17265f; font-size:.67rem; font-weight:700; text-decoration:none; white-space:nowrap; }
    .student-section-link:hover { background:#e1e8f7; color:#0b1640; }
    .student-schedule-panel .schedule-row { padding:10px 8px !important; margin-bottom:4px !important; border-bottom:1px solid #edf0f5; border-radius:8px; }
    .student-schedule-panel .schedule-row:last-of-type { border-bottom-color:transparent; }
    .student-quick-actions-list { display:grid; gap:9px; }
    .student-quick-actions-list .qa-card { min-width:0; margin:0 !important; padding:11px 12px; border-radius:10px !important; color:inherit; text-decoration:none; }
    .student-quick-actions-list .qa-icon { width:38px; height:38px; border-radius:10px; font-size:1.05rem; }
    .student-quick-actions-list .qa-card > div:nth-child(2) { min-width:0; }
    .student-quick-actions-list .qa-card .fw-semibold { color:#17233f; }
    .student-quick-actions-list .qa-arrow { flex:0 0 auto; }
    .student-quick-actions .notice-card { margin-top:12px; padding:12px; border-radius:10px; box-shadow:none; background:#f8faff; }
    .student-quick-actions .notice-card .qa-icon { width:34px; height:34px; border-radius:9px; font-size:.95rem; }
    @media (max-width: 940px) { .student-dashboard-lower { grid-template-columns:1fr; gap:14px; } }
    @media (max-width: 768px) {
      .student-dashboard-topbar { margin-bottom:18px; }
      .student-dashboard-breadcrumbs { margin-bottom:15px; }
      .student-dashboard-heading { align-items:flex-start; }
      .student-dashboard-heading h1 { font-size:1.3rem; }
      .student-home-hero { margin:0 0 18px; padding:0; }
      .student-home-stats > .row { grid-template-columns:repeat(2,minmax(0,1fr)); gap:9px; }
      .student-home-stats > .row > .col-md-4:last-child { grid-column:1 / -1; }
      .student-home-stats .stat-card { min-height:78px; padding:12px; }
      .student-home-stats .stat-icon-chip { width:36px; height:36px; flex-basis:36px; margin:0; }
      .student-home-stats .stat-card .stat-value { font-size:1.2rem; }
      .student-home-stats .stat-card .stat-label { min-height:0; margin:0 0 3px; font-size:.67rem; }
      .student-notification-header { padding:15px 14px 12px; }
      .student-notification-item { padding:13px 14px; }
      .student-notification-filters { padding:10px 12px; }
    }
    @media (max-width: 520px) {
      .student-dashboard-heading { flex-direction:column; gap:12px; }
      .student-dashboard-heading-action { min-height:36px; }
      .student-home-stats > .row { grid-template-columns:1fr; }
      .student-home-stats > .row > .col-md-4:last-child { grid-column:auto; }
      .student-home-stats .stat-card { min-height:72px; }
      .student-week-card { padding:15px 12px 12px; }
    }
  </style>
  <style>
    .is-summary-loading { color: transparent !important; min-width: 2.5rem; min-height: 2rem; border-radius: 6px; background: linear-gradient(90deg,#f3f4f6 25%,#fff 50%,#f3f4f6 75%); background-size: 200% 100%; animation: summarySkeleton 1.35s ease-in-out infinite; }
    @keyframes summarySkeleton { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
    @media (prefers-reduced-motion: reduce) { .is-summary-loading { animation: none; background: #f3f4f6; } }
  </style>
  @include('frontend.student._theme')
</head>
<body>
<div class="d-flex">

  @include('frontend.student._sidebar')

  <!-- Main -->
  <main class="flex-grow-1 p-4">

    <header class="student-dashboard-topbar">
      <nav class="student-dashboard-breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ route('student.home') }}">Home</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Dashboard</span>
      </nav>
      <div class="student-dashboard-heading">
        <div>
          <h1>{{ $greeting }}, <span>{{ $firstName }}</span></h1>
          <p>{{ now()->format('l, F j, Y') }} · {{ ($todayClassesCount ?? 0) > 0 ? 'You have '.($todayClassesCount ?? 0).' classes scheduled today.' : 'Your schedule is clear today.' }}</p>
        </div>
        <a href="{{ route('student.schedule') }}" class="student-dashboard-heading-action"><i class="bi bi-calendar3" aria-hidden="true"></i>View schedule</a>
      </div>
    </header>

    <section class="student-home-hero" aria-label="Today's overview">
      <div class="student-home-stats">
        <div class="row g-3 mb-0">
          <div class="col-md-4">
            <div class="stat-card" data-tone="amber">
              <div class="stat-icon-chip"><i class="bi bi-book"></i></div>
              <div class="stat-card-copy">
                <div class="stat-label">Today's classes</div>
                <div class="stat-value" id="today-classes-count">{{ $todayClassesCount ?? 0 }}</div>
                <div class="stat-note" id="today-classes-note">{{ ($todayClassesCount ?? 0) > 0 ? 'See your day’s schedule' : 'Nothing scheduled' }}</div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="stat-card" data-tone="navy">
              <div class="stat-icon-chip"><i class="bi bi-clock"></i></div>
              <div class="stat-card-copy">
                <div class="stat-label">Next class</div>
                <div class="stat-value" id="next-class-time">{{ $nextClassTime ?? 'N/A' }}</div>
                <div class="stat-note" id="next-class-note">{{ ($nextClassTime ?? 'N/A') === 'N/A' ? 'No upcoming class found' : 'Your next scheduled class' }}</div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <a href="{{ route('student.checkingRoom') }}" class="stat-card stat-card-link" data-tone="green">
              <div class="stat-icon-chip"><i class="bi bi-building"></i></div>
              <div class="stat-card-copy">
                <div class="stat-label">Available rooms</div>
                <div class="stat-value" id="available-rooms-count">{{ $availableRoomsCount ?? 0 }}</div>
                <div class="stat-note">Browse rooms <i class="bi bi-arrow-right" aria-hidden="true"></i></div>
              </div>
            </a>
          </div>
        </div>
      </div>
    </section>

    <div class="student-dashboard-overview">
      <section class="student-notification-panel" aria-label="Student notifications">
        <div class="student-notification-header">
          <div class="student-notification-heading">
            <h2>Campus updates</h2>
            <p>Latest first</p>
          </div>
          <span class="student-notification-badge"><i class="bi bi-bell-fill" aria-hidden="true"></i>{{ $studentNotifications->count() }} updates</span>
        </div>
        <div class="student-notification-filters" role="group" aria-label="Filter campus updates">
          <button type="button" class="student-notification-filter is-active" data-notification-filter="all" aria-pressed="true">All <span data-filter-count="all">{{ $studentNotifications->count() }}</span></button>
          <button type="button" class="student-notification-filter" data-notification-filter="schedule" aria-pressed="false">Schedule <span data-filter-count="schedule">0</span></button>
          <button type="button" class="student-notification-filter" data-notification-filter="rooms" aria-pressed="false">Rooms <span data-filter-count="rooms">0</span></button>
          <button type="button" class="student-notification-filter" data-notification-filter="general" aria-pressed="false">General <span data-filter-count="general">0</span></button>
        </div>
        <div class="student-notification-grid" id="studentNotificationList">
          @forelse ($studentNotifications as $notification)
            @php
              $notificationType = strtolower((string) $notification->type);
              $notificationCategory = match (true) {
                str_contains($notificationType, 'schedule'), str_contains($notificationType, 'class_cancel') => 'schedule',
                str_contains($notificationType, 'room'), str_contains($notificationType, 'reservation') => 'room',
                str_contains($notificationType, 'attendance') => 'attendance',
                str_contains($notificationType, 'announcement') => 'announcement',
                default => 'info',
              };
              $notificationFilterCategory = match ($notificationCategory) {
                'schedule' => 'schedule',
                'room' => 'rooms',
                default => 'general',
              };
              $notificationIcon = match ($notificationCategory) {
                'schedule' => str_contains($notificationType, 'cancel') ? 'bi-calendar-x' : 'bi-calendar3',
                'room' => 'bi-door-open',
                'attendance' => 'bi-clipboard-check',
                'announcement' => 'bi-megaphone',
                default => 'bi-info-circle',
              };
              $notificationLabel = ucfirst($notificationCategory === 'info' ? 'update' : $notificationCategory);
            @endphp
            <article class="student-notification-item" data-type="{{ $notificationCategory }}" data-filter-category="{{ $notificationFilterCategory }}">
              <div class="student-notification-icon"><i class="bi {{ $notificationIcon }}" aria-hidden="true"></i></div>
              <div class="student-notification-content">
                <div class="student-notification-title">{{ $notification->title }}</div>
                @if ($notification->body)
                  <div class="student-notification-body">{{ $notification->body }}</div>
                @endif
                <span class="student-notification-meta">{{ $notificationLabel }} · {{ $notification->created_at?->diffForHumans() }}</span>
              </div>
            </article>
          @empty
            <div class="student-notification-empty">
              <i class="bi bi-bell-slash" aria-hidden="true"></i>
              <div>No campus updates yet.</div>
            </div>
          @endforelse
        </div>
        <div class="student-notification-empty" id="studentNotificationFilterEmpty" hidden>
          <i class="bi bi-filter-circle" aria-hidden="true"></i>
          <div>No updates in this category.</div>
        </div>
      </section>

      <aside class="student-week-card" aria-labelledby="studentWeekHeading">
        <div class="student-week-card-header">
          <h2 id="studentWeekHeading">Today</h2>
          <span class="student-week-range">{{ $weekRangeLabel }}</span>
        </div>
        <div class="student-week-days" aria-label="This week">
          @foreach ($weekDays as $weekDay)
            <div class="student-week-day {{ $weekDay->isToday() ? 'is-today' : '' }}" aria-label="{{ $weekDay->format('l, F j') }}" @if ($weekDay->isToday()) aria-current="date" @endif>
              <span aria-hidden="true">{{ substr($weekDay->format('D'), 0, 1) }}</span>
              <strong>{{ $weekDay->format('j') }}</strong>
            </div>
          @endforeach
        </div>
        <div class="student-week-content">
          @if ($todaySchedules->isEmpty())
            <div class="student-week-content-icon"><i class="bi bi-calendar-check" aria-hidden="true"></i></div>
            <h3>No classes today</h3>
            <p>{{ ($availableRoomsCount ?? 0) > 0 ? 'Need a place to study? '.$availableRoomsCount.' rooms are available right now.' : 'Your schedule is clear for today.' }}</p>
            @if (($availableRoomsCount ?? 0) > 0)
              <a href="{{ route('student.checkingRoom') }}" class="student-week-action">Find a room</a>
            @else
              <a href="{{ route('student.schedule') }}" class="student-week-action">View schedule</a>
            @endif
          @else
            <div class="student-week-content-icon"><i class="bi bi-calendar2-check" aria-hidden="true"></i></div>
            <h3>{{ $todaySchedules->count() }} {{ $todaySchedules->count() === 1 ? 'class' : 'classes' }} scheduled today</h3>
            <p>Next class: {{ $nextClassTime ?? 'N/A' }}. Open your schedule for room and instructor details.</p>
            <a href="{{ route('student.schedule') }}" class="student-week-action student-week-action-secondary">View schedule</a>
          @endif
        </div>
      </aside>
    </div>

    <!-- Next Class Banner -->
    @if (!empty($todaySchedules) && $todaySchedules->count() > 0)
      @php
        $nextClass = $todaySchedules->first(fn($s) => \Carbon\Carbon::parse($s->start_at)->greaterThan(now()));
      @endphp
      @if ($nextClass)
        <div class="next-banner p-4 mb-4">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <span class="eyebrow">NEXT CLASS</span>
            <span class="badge rounded-pill" style="background:var(--navy);padding:.5rem .9rem">Starts in {{ now()->diffInMinutes(\Carbon\Carbon::parse($nextClass->start_at)) }} min</span>
          </div>
          <h3 class="fw-bold mb-1" style="color:var(--navy)">{{ $nextClass->course_code ?? 'Course' }}</h3>
          <p class="mb-3" style="color:var(--navy);opacity:.75">{{ $nextClass->block_section ?? 'N/A' }} • {{ $nextClass->faculty_name ?? 'Faculty' }}</p>
          <div class="d-flex gap-3 mb-3 small" style="color:var(--navy)">
            <span><i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($nextClass->start_at)->format('g:i A') }} - {{ \Carbon\Carbon::parse($nextClass->end_at ?? $nextClass->start_at)->format('g:i A') }}</span>
            <span><i class="bi bi-geo-alt me-1"></i>{{ $nextClass->classroom_name ?? 'Room TBA' }}</span>
          </div>
          <div class="d-flex gap-2">
            <a href="{{ route('student.checkingRoom') }}" class="btn btn-view py-2 px-4">View Room Details</a>
            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode(($nextClass->classroom_name ?? 'Classroom') . ' ' . ($nextClass->building ?? '')) }}" class="btn btn-nav py-2 px-4" target="_blank" rel="noopener">Navigate</a>
          </div>
        </div>
      @endif
    @endif

    <div class="student-dashboard-lower">
      <section class="student-schedule-panel" aria-labelledby="studentScheduleHeading">
        <div class="student-section-heading">
          <div>
            <h2 id="studentScheduleHeading">Today's schedule</h2>
            <p>Your enrolled classes for today</p>
          </div>
          <a href="{{ route('student.schedule') }}" class="student-section-link">Full schedule <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
        </div>
        @php($todayRows = collect($todaySchedules ?? []))
        @forelse ($todayRows as $row)
          <a href="{{ route('student.schedule') }}" class="schedule-row d-flex align-items-center gap-3 p-2 mb-2 text-decoration-none text-reset">
            <div class="time-badge {{ \Carbon\Carbon::parse($row->start_at)->greaterThan(now()) ? 'am' : 'pm' }}">
              {{ \Carbon\Carbon::parse($row->start_at)->format('H:i') }}<br>{{ \Carbon\Carbon::parse($row->start_at)->format('A') }}
            </div>
            <div class="flex-grow-1">
              <div class="fw-semibold small">
                {{ $row->course?->code ?? $row->course_code ?? 'Course' }}
                <span class="badge course-badge ms-1">{{ $row->block_section ?? 'N/A' }}</span>
                @if (\Carbon\Carbon::parse($row->start_at)->greaterThan(now()))
                  <span class="badge soon-badge ms-1">SOON</span>
                @endif
              </div>
              <div class="text-muted" style="font-size:.75rem">
                <i class="bi bi-person me-1"></i>{{ $row->course?->instructor?->name ?? $row->faculty_name ?? 'Faculty' }}
                <i class="bi bi-geo-alt ms-2 me-1"></i>{{ $row->classroom?->name ?? $row->classroom_name ?? 'Room TBA' }}
              </div>
            </div>
            <i class="bi bi-chevron-right text-muted" aria-hidden="true"></i>
          </a>
        @empty
          <div class="home-empty">
            <div class="home-empty-icon"><i class="bi bi-calendar-check" aria-hidden="true"></i></div>
            <div class="fw-semibold text-dark">No enrolled classes today</div>
            <p class="small mb-3">Your schedule is clear for today.</p>
          </div>
        @endforelse
      </section>

      <section class="student-quick-actions" aria-labelledby="studentQuickActionsHeading">
        <div class="student-section-heading">
          <div>
            <h2 id="studentQuickActionsHeading">Quick actions</h2>
            <p>Common tasks, one tap away</p>
          </div>
        </div>
        <div class="student-quick-actions-list">
          <a href="{{ route('student.checkingRoom') }}" class="qa-card d-flex align-items-center gap-3">
            <div class="qa-icon"><i class="bi bi-building" aria-hidden="true"></i></div>
            <div><div class="fw-semibold small">Find Available Rooms</div><div class="text-muted" style="font-size:.75rem">Search for vacant classrooms</div></div>
            <i class="bi bi-arrow-right qa-arrow" aria-hidden="true"></i>
          </a>

          <a href="{{ route('student.courses') }}" class="qa-card d-flex align-items-center gap-3">
            <div class="qa-icon"><i class="bi bi-journal-bookmark" aria-hidden="true"></i></div>
            <div><div class="fw-semibold small">Browse Courses</div><div class="text-muted" style="font-size:.75rem">Review available subjects</div></div>
            <i class="bi bi-arrow-right qa-arrow" aria-hidden="true"></i>
          </a>

          <a href="{{ route('student.attendance') }}" class="qa-card d-flex align-items-center gap-3">
            <div class="qa-icon"><i class="bi bi-clipboard-check" aria-hidden="true"></i></div>
            <div><div class="fw-semibold small">Check Attendance</div><div class="text-muted" style="font-size:.75rem">View records or check in</div></div>
            <i class="bi bi-arrow-right qa-arrow" aria-hidden="true"></i>
          </a>
        </div>

        <div class="notice-card">
          <div class="d-flex gap-2 align-items-start">
            <div class="qa-icon flex-shrink-0"><i class="bi bi-info-circle" aria-hidden="true"></i></div>
            <div>
              <div class="fw-semibold small">Stay up to date</div>
              <p class="text-muted mb-0" style="font-size:.78rem">Room changes and attendance updates will appear here when they are available.</p>
            </div>
          </div>
        </div>
      </section>
    </div>
  </main>
</div>
<script>
  (function () {
    var filters = Array.from(document.querySelectorAll('[data-notification-filter]'));
    var notifications = Array.from(document.querySelectorAll('.student-notification-item'));
    var emptyState = document.getElementById('studentNotificationFilterEmpty');

    if (filters.length === 0) return;

    var counts = notifications.reduce(function (result, notification) {
      var category = notification.dataset.filterCategory;
      result[category] = (result[category] || 0) + 1;
      return result;
    }, {});

    filters.forEach(function (button) {
      var filter = button.dataset.notificationFilter;
      var count = filter === 'all' ? notifications.length : (counts[filter] || 0);
      var countElement = button.querySelector('[data-filter-count]');
      if (countElement) countElement.textContent = String(count);
      button.disabled = filter !== 'all' && count === 0;

      button.addEventListener('click', function () {
        var visibleCount = 0;
        filters.forEach(function (candidate) {
          var isActive = candidate === button;
          candidate.classList.toggle('is-active', isActive);
          candidate.setAttribute('aria-pressed', String(isActive));
        });

        notifications.forEach(function (notification) {
          var isVisible = filter === 'all' || notification.dataset.filterCategory === filter;
          notification.hidden = !isVisible;
          if (isVisible) visibleCount += 1;
        });

        if (emptyState) {
          emptyState.hidden = visibleCount > 0 || notifications.length === 0;
        }
      });
    });
  })();
</script>
<script>
  (function () {
    var todayClassesCount = document.getElementById('today-classes-count');
    var nextClassTime = document.getElementById('next-class-time');
    var availableRoomsCount = document.getElementById('available-rooms-count');
    var todayClassesNote = document.getElementById('today-classes-note');
    var nextClassNote = document.getElementById('next-class-note');
    var homeSummaryLoaded = false;

    async function refreshHomeSummary() {
      if (!todayClassesCount && !nextClassTime && !availableRoomsCount) {
        return;
      }

      if (!homeSummaryLoaded) {
        [todayClassesCount, nextClassTime, availableRoomsCount].forEach(function (element) {
          element?.classList.add('is-summary-loading');
        });
      }

      try {
        var response = await fetch('{{ route('student.home.summary') }}', {
          credentials: 'same-origin',
          cache: 'no-store',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
          }
        });

        if (!response.ok) {
          return;
        }

        var payload = await response.json();
        if (!payload.success) return;
        if (todayClassesCount) todayClassesCount.textContent = String(payload.today_classes);
        if (nextClassTime) nextClassTime.textContent = payload.next_class;
        if (availableRoomsCount) availableRoomsCount.textContent = String(payload.available_rooms);
        if (todayClassesNote) todayClassesNote.textContent = payload.today_classes > 0 ? 'See your day’s schedule' : 'Nothing scheduled';
        if (nextClassNote) nextClassNote.textContent = payload.next_class === 'N/A' ? 'No upcoming class found' : 'Your next scheduled class';
        [todayClassesCount, nextClassTime, availableRoomsCount].forEach(function (element) {
          element?.classList.remove('is-summary-loading');
        });
        homeSummaryLoaded = true;
      } catch (error) {
      } finally {
        [todayClassesCount, nextClassTime, availableRoomsCount].forEach(function (element) {
          element?.classList.remove('is-summary-loading');
        });
        homeSummaryLoaded = true;
      }
    }

    refreshHomeSummary();
    setInterval(refreshHomeSummary, 10000);
  }());
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>