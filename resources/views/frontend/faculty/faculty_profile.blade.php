<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Profile - SmartRoom</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    .profile-hero{display:flex;align-items:center;gap:18px;margin-bottom:20px}
    .profile-avatar{display:grid;width:72px;height:72px;flex:0 0 72px;place-items:center;border-radius:50%;background:#e8ecfb;color:#1a2f80;font-size:1.4rem;font-weight:800}
    .profile-hero h2{margin:0;color:#0b1640;font-size:1.15rem}
    .profile-hero p{margin:5px 0 0;color:#64748b;font-size:.84rem}
    .profile-list{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
    .profile-field{padding:15px;border:1px solid #e6ebf2;border-radius:10px}
    .profile-label{display:block;color:#64748b;font-size:.72rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase}
    .profile-value{display:block;margin-top:6px;color:#0f1729;font-size:.9rem;font-weight:600;overflow-wrap:anywhere}
    .profile-actions{display:flex;justify-content:flex-end;margin-top:18px}
    .profile-actions a{display:inline-flex;min-height:40px;align-items:center;gap:8px;padding:0 14px;border-radius:9px;background:#0b1640;color:#fff;font-size:.82rem;font-weight:700;text-decoration:none}
    @media(max-width:600px){.profile-list{grid-template-columns:1fr}}
  </style>
</head>
<body class="utility-shell">
  @include('frontend.faculty.partials.utility-page-sidebar')
  <main class="utility-main">
    <header class="utility-header">
      <div>
        <h1>My profile</h1>
        <p>Review the account information currently associated with your faculty account.</p>
      </div>
    </header>

    <section class="utility-card" aria-labelledby="profileHeading">
      <div class="profile-hero">
        <div class="profile-avatar" aria-hidden="true">{{ collect(explode(' ', trim($faculty->name)))->filter()->map(fn ($part) => strtoupper(substr($part, 0, 1)))->take(2)->join('') }}</div>
        <div>
          <h2 id="profileHeading">{{ $faculty->name }}</h2>
          <p>{{ $faculty->department ?: 'Faculty' }}</p>
        </div>
      </div>

      <div class="profile-list">
        <div class="profile-field"><span class="profile-label">Full name</span><span class="profile-value">{{ $faculty->name }}</span></div>
        <div class="profile-field"><span class="profile-label">Email</span><span class="profile-value">{{ $faculty->email }}</span></div>
        <div class="profile-field"><span class="profile-label">Department</span><span class="profile-value">{{ $faculty->department ?: 'Not assigned' }}</span></div>
        <div class="profile-field"><span class="profile-label">Account status</span><span class="profile-value">{{ ucfirst((string) $faculty->status) }}</span></div>
      </div>

      <div class="profile-actions">
        <a href="{{ route('password.change') }}"><i class="fas fa-key" aria-hidden="true"></i>Change password</a>
      </div>
    </section>
  </main>
  @include('frontend.faculty.partials.notifications-widget')
</body>
</html>
