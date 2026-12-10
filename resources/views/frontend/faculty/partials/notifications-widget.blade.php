<style>
.topbar-profile,.tb-profile{display:none!important}
.topbar{display:none!important}
.faculty-notification-widget{position:fixed;right:18px;bottom:18px;z-index:1300;display:none!important;align-items:center;gap:8px}
.sidebar{border-right:2px solid rgba(245,197,24,.55);overflow:visible!important;transition:width .22s ease}
.main{transition:margin-left .22s ease}
.faculty-sidebar-toggle{position:absolute;top:50%;right:-13px;z-index:5;width:24px;height:24px;border:1px solid rgba(245,197,24,.7);border-radius:50%;background:#17265f;color:#f5c518;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.68rem;box-shadow:0 3px 8px rgba(0,0,0,.18);transform:translateY(-50%)}
.faculty-sidebar-toggle:hover{background:#f5c518;color:#0b1640}
body.faculty-sidebar-collapsed .sidebar{width:72px}
body.faculty-sidebar-collapsed .main{margin-left:72px!important}
body.faculty-sidebar-collapsed .sidebar-logo{justify-content:center;padding-left:12px;padding-right:12px}
body.faculty-sidebar-collapsed .logo-text,body.faculty-sidebar-collapsed .nav-section-label,body.faculty-sidebar-collapsed .user-widget-info{display:none}
body.faculty-sidebar-collapsed .sidebar-nav{padding-left:10px;padding-right:10px}
body.faculty-sidebar-collapsed .sidebar-nav a{justify-content:center;padding-left:8px;padding-right:8px;font-size:0}
body.faculty-sidebar-collapsed .sidebar-nav a .nav-icon{font-size:.85rem}
body.faculty-sidebar-collapsed .sidebar-nav a.active::before{left:0}
body.faculty-sidebar-collapsed .sidebar-footer{padding-left:10px;padding-right:10px}
body.faculty-sidebar-collapsed .user-widget{justify-content:center;padding-left:7px;padding-right:7px}
body.faculty-sidebar-collapsed .sidebar-logout-btn{justify-content:center;font-size:0;padding-left:8px;padding-right:8px}
body.faculty-sidebar-collapsed .sidebar-logout-btn i{font-size:.84rem}
body.faculty-sidebar-collapsed .faculty-sidebar-toggle{right:-13px;transform:translateY(-50%) rotate(180deg)}
.faculty-notification-button{position:relative;width:40px;height:40px;border:1px solid rgba(255,255,255,.12);border-radius:10px;background:rgba(255,255,255,.07);color:rgba(255,255,255,.72);box-shadow:0 4px 14px rgba(0,0,0,.18);cursor:pointer;font-size:1rem}
.faculty-notification-button:hover{color:#f5c518;border-color:rgba(245,197,24,.45);background:rgba(245,197,24,.14)}
.faculty-notification-badge{position:absolute;top:-5px;right:-5px;min-width:18px;height:18px;padding:0 4px;border-radius:99px;background:#dc2626;color:#fff;font:700 10px/18px Arial,sans-serif;display:none}
.faculty-notification-panel{position:absolute;bottom:48px;right:0;width:min(300px,calc(100vw - 32px));background:#fff;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 18px 45px rgba(15,23,42,.18);display:none;overflow:hidden}
.faculty-notification-panel.is-open{display:block}
.faculty-notification-head{display:flex;align-items:center;justify-content:space-between;padding:14px 16px;border-bottom:1px solid #e2e8f0;color:#0f172a;font-size:.85rem;font-weight:800}
.faculty-notification-head span{font-size:.7rem;color:#64748b;font-weight:500}
.faculty-notification-empty{padding:24px 16px;color:#64748b;text-align:center;font-size:.78rem}
.faculty-access-modal{position:fixed;inset:0;z-index:2400;display:none;align-items:center;justify-content:center;padding:20px;background:rgba(7,22,64,.34);backdrop-filter:blur(3px)}
.faculty-access-modal.is-open{display:flex}
.faculty-access-card{width:min(390px,100%);padding:28px 26px 24px;border:1px solid #bbf7d0;border-radius:18px;background:#fff;box-shadow:0 24px 70px rgba(7,22,64,.22);text-align:center}
.faculty-access-card.is-denied{border-color:#fecaca}
.faculty-access-icon{width:58px;height:58px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;border-radius:50%;background:#dcfce7;color:#15803d;font-size:1.45rem}
.faculty-access-card.is-denied .faculty-access-icon{background:#fee2e2;color:#b91c1c}
.faculty-access-title{color:#0f172a;font:800 1.1rem 'Plus Jakarta Sans',sans-serif}.faculty-access-message{margin:8px 0 20px;color:#64748b;font-size:.84rem;line-height:1.5}.faculty-access-close{height:38px;padding:0 20px;border:0;border-radius:9px;background:#0b1640;color:#fff;cursor:pointer;font:700 .82rem 'DM Sans',sans-serif}
.faculty-access-card.is-denied .faculty-access-title{color:#b91c1c}
.faculty-access-toast-list{position:fixed;right:18px;bottom:70px;z-index:2300;display:grid;gap:8px;width:min(340px,calc(100vw - 36px));pointer-events:none}
.faculty-access-toast{padding:12px 14px;border:1px solid #bfdbfe;border-radius:10px;background:#fff;color:#1e3a8a;box-shadow:0 12px 35px rgba(7,22,64,.18);font-size:.82rem;line-height:1.45}
.faculty-access-toast.is-denied{border-color:#fecaca;color:#991b1b}
.faculty-schedule-modal{position:fixed;inset:0;z-index:2500;display:none;align-items:center;justify-content:center;padding:18px;background:rgba(7,22,64,.55);backdrop-filter:blur(3px)}
.faculty-schedule-modal.is-open{display:flex}
.faculty-schedule-dialog{width:min(360px,100%);padding:28px;border:1px solid #e8ecf3;border-radius:18px;background:#fff;box-shadow:0 24px 70px rgba(7,22,64,.3);color:#111827}
.faculty-schedule-dialog:focus{outline:none}
.faculty-schedule-dialog-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px}
.faculty-schedule-dialog-icon{width:40px;height:40px;display:flex;align-items:center;justify-content:center;border:1px solid #fef3c7;border-radius:11px;background:#fff8e1;color:#a84800;font-size:1rem}
.faculty-schedule-dialog h2{margin:0 0 8px;color:#0b1640;font-size:1.05rem;font-weight:800}
.faculty-schedule-dialog p{min-height:42px;margin:0;color:#334155;font-size:.82rem;line-height:1.55}
.faculty-schedule-mute{width:32px;height:32px;border:0;border-radius:7px;background:transparent;color:#64748b;cursor:pointer}
.faculty-schedule-mute:hover{background:#f3f4f6;color:#0b1640}
.faculty-schedule-progress{height:4px;margin-top:19px;overflow:hidden;border-radius:99px;background:#e5e7eb}
.faculty-schedule-progress-bar{width:100%;height:100%;border-radius:inherit;background:#f5b900;transform:scaleX(1);transform-origin:left center;transition:transform .3s linear}
.faculty-schedule-time{display:flex;align-items:center;justify-content:space-between;margin-top:10px;color:#64748b;font-size:.72rem}
.faculty-schedule-time strong{color:#0b1640;font-size:.73rem;font-weight:800;font-variant-numeric:tabular-nums}
.faculty-schedule-dialog-actions{display:flex;margin-top:28px}
.faculty-schedule-close{width:100%;min-height:42px;padding:0 16px;border:0;border-radius:8px;background:#0b1640;color:#fff;cursor:pointer;font:700 .84rem 'DM Sans',sans-serif}
.faculty-schedule-close:hover{background:#1a2f80}
.faculty-schedule-mute:focus-visible,.faculty-schedule-close:focus-visible{outline:3px solid #f5c518;outline-offset:3px}
@media(max-width:480px){.faculty-schedule-dialog{padding:24px}}
@media(prefers-reduced-motion:reduce){.faculty-access-modal,.faculty-access-card,.faculty-access-toast,.faculty-schedule-modal,.faculty-schedule-dialog{animation:none!important;transition:none!important}}
</style>
<div class="faculty-notification-widget" id="facultyNotificationWidget">
  <button type="button" class="faculty-notification-button" id="facultyNotificationButton" aria-label="Notifications" aria-expanded="false">
    <i class="fas fa-bell"></i><span class="faculty-notification-badge" id="facultyNotificationBadge">0</span>
  </button>
  <button type="button" class="faculty-notification-button" id="facultyNotificationMute" aria-label="Mute access sounds" aria-pressed="false" title="Mute access sounds">
    <i class="fas fa-volume-high" aria-hidden="true"></i>
  </button>
  <div class="faculty-notification-panel" id="facultyNotificationPanel" role="dialog" aria-label="Notifications">
    <div class="faculty-notification-head">Notifications <span>Faculty updates</span></div>
    <div class="faculty-notification-empty">No notifications yet.</div>
  </div>
</div>
<div class="faculty-access-toast-list" id="facultyAccessToastList" aria-live="polite" aria-atomic="false"></div>
<div class="faculty-access-modal" id="facultyAccessModal" aria-hidden="true">
  <div class="faculty-access-card" id="facultyAccessCard" role="dialog" aria-modal="true" aria-labelledby="facultyAccessTitle">
    <div class="faculty-access-icon"><i class="fas fa-check" id="facultyAccessIcon"></i></div>
    <div class="faculty-access-title" id="facultyAccessTitle">Access Granted</div>
    <div class="faculty-access-message" id="facultyAccessMessage">Your RFID card was accepted.</div>
    <button type="button" class="faculty-access-close" id="facultyAccessClose">Continue</button>
  </div>
</div>
<div class="faculty-schedule-modal" id="facultyScheduleModal" aria-hidden="true">
  <section class="faculty-schedule-dialog" id="facultyScheduleDialog" role="alertdialog" aria-modal="true" aria-labelledby="facultyScheduleTitle" aria-describedby="facultyScheduleMessage" tabindex="-1">
    <div class="faculty-schedule-dialog-head">
      <div class="faculty-schedule-dialog-icon"><i class="fas fa-clock" aria-hidden="true"></i></div>
      <button type="button" class="faculty-schedule-mute" id="facultyScheduleMute" aria-label="Mute reminder sound" title="Mute reminder sound">
        <i class="fas fa-volume-high" aria-hidden="true"></i>
      </button>
    </div>
    <h2 id="facultyScheduleTitle">Class ending soon</h2>
    <p id="facultyScheduleMessage"></p>
    <div class="faculty-schedule-progress" role="progressbar" aria-label="Time remaining" aria-valuemin="0" aria-valuemax="600" aria-valuenow="600" id="facultyScheduleProgress">
      <div class="faculty-schedule-progress-bar" id="facultyScheduleProgressBar"></div>
    </div>
    <div class="faculty-schedule-time"><span>Time remaining</span><strong id="facultyScheduleTime" aria-live="off">0:00</strong></div>
    <div class="faculty-schedule-dialog-actions">
      <button type="button" class="faculty-schedule-close" id="facultyScheduleClose">Close reminder</button>
    </div>
  </section>
</div>
<script>
(function () {
  const sidebar = document.querySelector('.sidebar');
  if (!sidebar || document.querySelector('.faculty-sidebar-toggle')) return;
  const toggle = document.createElement('button');
  toggle.type = 'button';
  toggle.className = 'faculty-sidebar-toggle';
  toggle.setAttribute('aria-label', 'Minimize sidebar');
  toggle.innerHTML = '<i class="fas fa-chevron-left" aria-hidden="true"></i>';
  sidebar.appendChild(toggle);

  if (window.localStorage.getItem('facultySidebarCollapsed') === '1') {
    document.body.classList.add('faculty-sidebar-collapsed');
  }

  toggle.addEventListener('click', function () {
    const collapsed = document.body.classList.toggle('faculty-sidebar-collapsed');
    window.localStorage.setItem('facultySidebarCollapsed', collapsed ? '1' : '0');
    toggle.setAttribute('aria-label', collapsed ? 'Expand sidebar' : 'Minimize sidebar');
  });
})();
</script>
<script>
(function () {
  const modal = document.getElementById('facultyAccessModal');
  const card = document.getElementById('facultyAccessCard');
  const title = document.getElementById('facultyAccessTitle');
  const icon = document.getElementById('facultyAccessIcon');
  const message = document.getElementById('facultyAccessMessage');
  const close = document.getElementById('facultyAccessClose');
  const muteButton = document.getElementById('facultyNotificationMute');
  const toastList = document.getElementById('facultyAccessToastList');
  const currentUserId = @json((int) auth()->id());
  const pageLoadedAt = Date.now();
  const endpoint = '{{ route('faculty.notifications.rfid') }}';
  let lastSeenNotificationId = null;
  let queuedNotifications = [];
  let modalIsShowing = false;
  let requestInFlight = false;
  let nextPollTimer = null;
  let pollDelayMs = 1500;
  let audioContext = null;
  let soundsMuted = window.localStorage.getItem('facultyAccessSoundsMuted') === '1';
  if (!modal || !card || !title || !icon || !message) return;

  function updateMuteButton() {
    muteButton?.setAttribute('aria-pressed', String(soundsMuted));
    muteButton?.setAttribute('aria-label', soundsMuted ? 'Unmute access sounds' : 'Mute access sounds');
    muteButton?.setAttribute('title', soundsMuted ? 'Unmute access sounds' : 'Mute access sounds');
    const muteIcon = muteButton?.querySelector('i');
    if (muteIcon) muteIcon.className = soundsMuted ? 'fas fa-volume-xmark' : 'fas fa-volume-high';
  }

  function activateAudio() {
    const AudioContextClass = window.AudioContext || window.webkitAudioContext;
    if (!AudioContextClass) return;
    try {
      audioContext ??= new AudioContextClass();
      if (audioContext.state === 'suspended') audioContext.resume().catch(function () {});
    } catch (error) {
      audioContext = null;
    }
  }

  function playAccessTone(isDenied) {
    if (soundsMuted || !audioContext || audioContext.state !== 'running') return;
    try {
      const frequencies = isDenied ? [392, 330] : [784];
      frequencies.forEach(function (frequency, index) {
        const startAt = audioContext.currentTime + index * 0.19;
        const oscillator = audioContext.createOscillator();
        const gain = audioContext.createGain();
        oscillator.type = 'sine';
        oscillator.frequency.value = frequency;
        gain.gain.setValueAtTime(0.0001, startAt);
        gain.gain.exponentialRampToValueAtTime(0.055, startAt + 0.015);
        gain.gain.exponentialRampToValueAtTime(0.0001, startAt + 0.13);
        oscillator.connect(gain);
        gain.connect(audioContext.destination);
        oscillator.start(startAt);
        oscillator.stop(startAt + 0.14);
      });
    } catch (error) {
      // Sound is optional and may be blocked by browser policy.
    }
  }

  function showAccessToast(notification) {
    if (!toastList) return;
    const isDenied = notification.type === 'rfid_access_denied';
    const toast = document.createElement('div');
    toast.className = 'faculty-access-toast'+(isDenied ? ' is-denied' : '');
    toast.textContent = isDenied
      ? (notification.data?.reason || notification.body || 'Access was denied.')
      : (notification.body || 'Your RFID card was accepted.');
    toastList.appendChild(toast);
    window.setTimeout(function () { toast.remove(); }, 5000);
  }

  function hasCompetingModal() {
    return Array.from(document.querySelectorAll('[aria-modal="true"], .modal-overlay.open, .modal-backdrop.is-open'))
      .some(function (element) {
        return element !== modal && element.getAttribute('aria-hidden') !== 'true' && element.getClientRects().length > 0;
      });
  }

  function closeModal() {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    modalIsShowing = false;
    showNextNotification();
  }

  function showNextNotification() {
    if (modalIsShowing || !queuedNotifications.length) return;
    if (hasCompetingModal()) {
      queuedNotifications.splice(0).forEach(showAccessToast);
      return;
    }
    const notification = queuedNotifications.shift();
    const isDenied = notification.type === 'rfid_access_denied';
    card.classList.toggle('is-denied', isDenied);
    title.textContent = isDenied ? 'Access Denied' : 'Access Granted';
    icon.className = isDenied ? 'fas fa-xmark' : 'fas fa-check';
    message.textContent = isDenied
      ? (notification.data?.reason || notification.body || 'Access was denied.')
      : (notification.body || 'Your RFID card was accepted.');
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    modalIsShowing = true;
    playAccessTone(isDenied);
  }

  async function fetchNewAccessNotifications(sinceId) {
    const url = new URL(endpoint, window.location.origin);
    if (sinceId !== null) url.searchParams.set('since_id', String(sinceId));
    else url.searchParams.set('loaded_at', new Date(pageLoadedAt).toISOString());
    const response = await fetch(url, {
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      cache: 'no-store',
      credentials: 'same-origin',
    });
    if (!response.ok) throw new Error('RFID notifications request failed: '+response.status);
    return response.json();
  }

  function scheduleNextPoll(delay) {
    window.clearTimeout(nextPollTimer);
    if (document.hidden) return;
    nextPollTimer = window.setTimeout(pollNotifications, delay + Math.random() * 250);
  }

  async function pollNotifications() {
    if (document.hidden || requestInFlight) return;
    requestInFlight = true;
    try {
      const payload = await fetchNewAccessNotifications(lastSeenNotificationId);
      const notifications = Array.isArray(payload.data) ? payload.data : [];
      if (lastSeenNotificationId === null) {
        notifications.forEach(function (notification) {
          if (
            Number(notification.user_id) === currentUserId
            && ['rfid_access_granted', 'rfid_access_denied'].includes(notification.type)
            && Date.parse(notification.created_at) > pageLoadedAt
          ) queuedNotifications.push(notification);
        });
        lastSeenNotificationId = Number(payload.latest_id) || 0;
        queuedNotifications.sort(function (first, second) {
          return Number(first.id) - Number(second.id);
        });
        showNextNotification();
      } else {
        notifications.sort(function (first, second) {
          return Number(first.id) - Number(second.id);
        }).forEach(function (notification) {
          if (Number(notification.user_id) !== currentUserId) return;
          queuedNotifications.push(notification);
          lastSeenNotificationId = Math.max(lastSeenNotificationId, Number(notification.id) || 0);
        });
      }
      showNextNotification();
      pollDelayMs = 1500;
      scheduleNextPoll(pollDelayMs);
    } catch (error) {
      pollDelayMs = Math.min(10000, pollDelayMs * 2);
      scheduleNextPoll(pollDelayMs);
    } finally {
      requestInFlight = false;
      if (!document.hidden && nextPollTimer === null) scheduleNextPoll(pollDelayMs);
    }
  }

  function handleVisibilityChange() {
    if (document.hidden) {
      window.clearTimeout(nextPollTimer);
      nextPollTimer = null;
      return;
    }
    window.clearTimeout(nextPollTimer);
    nextPollTimer = null;
    pollNotifications();
  }

  document.addEventListener('pointerdown', activateAudio, { once: true });
  document.addEventListener('keydown', activateAudio, { once: true });
  muteButton?.addEventListener('click', function () {
    soundsMuted = !soundsMuted;
    window.localStorage.setItem('facultyAccessSoundsMuted', soundsMuted ? '1' : '0');
    updateMuteButton();
  });
  updateMuteButton();
  document.addEventListener('visibilitychange', handleVisibilityChange);

  close?.addEventListener('click', closeModal);
  modal.addEventListener('click', function (event) {
    if (event.target === modal) closeModal();
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') closeModal();
  });
  pollNotifications();
})();
</script>
<script>
(function () {
  const modal = document.getElementById('facultyScheduleModal');
  const dialog = document.getElementById('facultyScheduleDialog');
  const title = document.getElementById('facultyScheduleTitle');
  const message = document.getElementById('facultyScheduleMessage');
  const progress = document.getElementById('facultyScheduleProgress');
  const progressBar = document.getElementById('facultyScheduleProgressBar');
  const remainingTime = document.getElementById('facultyScheduleTime');
  const closeButton = document.getElementById('facultyScheduleClose');
  const muteButton = document.getElementById('facultyScheduleMute');
  const currentUserId = @json((int) auth()->id());
  const endpoint = '{{ route('faculty.notifications.ending-classes') }}';
  const storageKey = 'facultyScheduleEndAlerts:v1:'+currentUserId;
  const soundStorageKey = 'facultyScheduleEndAlertSoundMuted';
  const alertLifetimeMs = 24 * 60 * 60 * 1000;
  let nextPollTimer = null;
  let requestInFlight = false;
  let pollDelayMs = 30000;
  let audioContext = null;
  let soundsMuted = window.localStorage.getItem(soundStorageKey) === '1';
  let reminderQueue = [];
  let modalIsOpen = false;
  let reminderCycleIsActive = false;
  let countdownTimer = null;
  let previousBodyOverflow = '';
  let returnFocusTarget = null;

  if (!modal || !dialog || !title || !message || !progress || !progressBar || !remainingTime || !closeButton || !muteButton) return;

  function activateAudio() {
    const AudioContextClass = window.AudioContext || window.webkitAudioContext;
    if (!AudioContextClass) return;
    try {
      audioContext ??= new AudioContextClass();
      if (audioContext.state === 'suspended') audioContext.resume().catch(function () {});
    } catch (error) {
      audioContext = null;
    }
  }

  function playReminderTone() {
    if (soundsMuted || !audioContext || audioContext.state !== 'running') return;
    try {
      [784, 988, 1175].forEach(function (frequency, index) {
        const startAt = audioContext.currentTime + index * 0.23;
        const oscillator = audioContext.createOscillator();
        const gain = audioContext.createGain();
        oscillator.type = 'triangle';
        oscillator.frequency.value = frequency;
        gain.gain.setValueAtTime(0.0001, startAt);
        gain.gain.exponentialRampToValueAtTime(0.075, startAt + 0.02);
        gain.gain.exponentialRampToValueAtTime(0.0001, startAt + 0.2);
        oscillator.connect(gain);
        gain.connect(audioContext.destination);
        oscillator.start(startAt);
        oscillator.stop(startAt + 0.21);
      });
    } catch (error) {
      audioContext = null;
    }
  }

  function claimAlert(key) {
    const now = Date.now();
    let seen = {};
    try {
      seen = JSON.parse(window.localStorage.getItem(storageKey) || '{}');
    } catch (error) {
      seen = {};
    }
    if (!seen || typeof seen !== 'object' || Array.isArray(seen)) seen = {};
    Object.keys(seen).forEach(function (seenKey) {
      if (now - Number(seen[seenKey]) > alertLifetimeMs) delete seen[seenKey];
    });
    if (seen[key]) return false;
    seen[key] = now;
    try {
      window.localStorage.setItem(storageKey, JSON.stringify(seen));
    } catch (error) {
      // The reminder can still be shown if browser storage is unavailable.
    }
    return true;
  }

  function makeActionButton(iconName, label, onClick) {
    const button = document.createElement('button');
    button.type = 'button';
    button.setAttribute('aria-label', label);
    button.title = label;
    const icon = document.createElement('i');
    icon.className = 'fas '+iconName;
    icon.setAttribute('aria-hidden', 'true');
    button.appendChild(icon);
    button.addEventListener('click', onClick);
    return button;
  }

  function showNextReminder() {
    if (modalIsOpen || !reminderQueue.length) return;
    const reminder = reminderQueue.shift();
    const activity = reminder.activity;
    const threshold = reminder.threshold;
    window.clearInterval(countdownTimer);
    const isReservation = activity.kind === 'reservation';
    title.textContent = isReservation ? 'Reservation ending soon' : 'Class ending soon';
    const course = [activity.course_code, activity.course_title].filter(Boolean).join(' - ') || 'Your class';
    const room = activity.room || 'your reserved room';
    const subject = isReservation ? 'Your reservation for '+room : course+(activity.room ? ' in '+activity.room : '');
    const initialSeconds = Math.max(0, Number(activity.remaining_seconds) || 0);
    const polledAt = reminder.polledAt;
    const maxSeconds = threshold / 60;
    progress.setAttribute('aria-valuemax', String(maxSeconds));

    function updateCountdown() {
      const elapsedSeconds = Math.floor((Date.now() - polledAt) / 1000);
      const seconds = Math.max(0, initialSeconds - elapsedSeconds);
      const minutes = Math.floor(seconds / 60);
      const secondsPart = String(seconds % 60).padStart(2, '0');
      const remainingMinutes = Math.ceil(seconds / 60);
      const remainingText = seconds === 0
        ? 'now'
        : remainingMinutes+' minute'+(remainingMinutes === 1 ? '' : 's');
      remainingTime.textContent = minutes+':'+secondsPart;
      progress.setAttribute('aria-valuenow', String(Math.ceil(seconds / 60)));
      progressBar.style.transform = 'scaleX('+Math.min(1, seconds / threshold)+')';
      message.textContent = seconds === 0
        ? subject+' has reached its scheduled end time ('+activity.end_time+').'
        : subject+' ends in '+remainingText+' ('+activity.end_time+').';
    }

    updateCountdown();
    countdownTimer = window.setInterval(updateCountdown, 1000);
    muteButton.setAttribute('aria-label', soundsMuted ? 'Unmute reminder sound' : 'Mute reminder sound');
    muteButton.title = soundsMuted ? 'Unmute reminder sound' : 'Mute reminder sound';
    muteButton.querySelector('i').className = 'fas '+(soundsMuted ? 'fa-volume-xmark' : 'fa-volume-high');
    if (!reminderCycleIsActive) {
      returnFocusTarget = document.activeElement;
      previousBodyOverflow = document.body.style.overflow;
      document.body.style.overflow = 'hidden';
      reminderCycleIsActive = true;
    }
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    modalIsOpen = true;
    closeButton.focus();
    playReminderTone();
  }

  function queueReminder(activity, threshold) {
    reminderQueue.push({ activity: activity, threshold: threshold, polledAt: Date.now() });
    showNextReminder();
  }

  function closeReminder() {
    if (!modalIsOpen) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    modalIsOpen = false;
    window.clearInterval(countdownTimer);
    if (reminderQueue.length) {
      showNextReminder();
      return;
    }
    document.body.style.overflow = previousBodyOverflow;
    reminderCycleIsActive = false;
    if (returnFocusTarget instanceof HTMLElement && returnFocusTarget.isConnected) returnFocusTarget.focus();
  }

  function updateSoundPreference() {
    soundsMuted = !soundsMuted;
    window.localStorage.setItem(soundStorageKey, soundsMuted ? '1' : '0');
    muteButton.setAttribute('aria-label', soundsMuted ? 'Unmute reminder sound' : 'Mute reminder sound');
    muteButton.title = soundsMuted ? 'Unmute reminder sound' : 'Mute reminder sound';
    muteButton.querySelector('i').className = 'fas '+(soundsMuted ? 'fa-volume-xmark' : 'fa-volume-high');
  }

  function scheduleNextPoll() {
    window.clearTimeout(nextPollTimer);
    if (!document.hidden) nextPollTimer = window.setTimeout(pollSchedules, pollDelayMs);
  }

  async function pollSchedules() {
    if (document.hidden || requestInFlight) return;
    requestInFlight = true;
    try {
      const response = await fetch(endpoint, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        cache: 'no-store',
        credentials: 'same-origin',
      });
      if (!response.ok) throw new Error('Schedule reminder request failed: '+response.status);
      const payload = await response.json();
      (Array.isArray(payload.data) ? payload.data : []).forEach(function (activity) {
        const secondsRemaining = Number(activity.remaining_seconds);
        const threshold = secondsRemaining <= 120 ? 120 : secondsRemaining <= 600 ? 600 : null;
        if (threshold === null) return;
        const key = [activity.kind, activity.id, activity.end_at, threshold].join(':');
        if (claimAlert(key)) queueReminder(activity, threshold);
      });
      pollDelayMs = 30000;
    } catch (error) {
      pollDelayMs = Math.min(120000, pollDelayMs * 2);
    } finally {
      requestInFlight = false;
      scheduleNextPoll();
    }
  }

  document.addEventListener('pointerdown', activateAudio, { once: true });
  document.addEventListener('keydown', activateAudio, { once: true });
  closeButton.addEventListener('click', closeReminder);
  muteButton.addEventListener('click', updateSoundPreference);
  modal.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      event.preventDefault();
      closeReminder();
      return;
    }
    if (event.key !== 'Tab') return;
    const focusableButtons = Array.from(dialog.querySelectorAll('button:not([disabled])'));
    const firstButton = focusableButtons[0];
    const lastButton = focusableButtons[focusableButtons.length - 1];
    if (event.shiftKey && document.activeElement === firstButton) {
      event.preventDefault();
      lastButton.focus();
    } else if (!event.shiftKey && document.activeElement === lastButton) {
      event.preventDefault();
      firstButton.focus();
    }
  });
  document.addEventListener('visibilitychange', function () {
    window.clearTimeout(nextPollTimer);
    if (document.hidden) return;
    pollDelayMs = 30000;
    pollSchedules();
  });
  pollSchedules();
})();
</script>
<script>
(function () {
  const button = document.getElementById('facultyNotificationButton');
  const panel = document.getElementById('facultyNotificationPanel');
  if (!button || !panel) return;
  button.addEventListener('click', function (event) {
    event.stopPropagation();
    const isOpen = panel.classList.toggle('is-open');
    button.setAttribute('aria-expanded', String(isOpen));
  });
  document.addEventListener('click', function (event) {
    if (!event.target.closest('#facultyNotificationWidget')) {
      panel.classList.remove('is-open');
      button.setAttribute('aria-expanded', 'false');
    }
  });
})();
</script>

{{-- Shared mobile navigation: faculty pages hide/lose the sidebar on small screens, so this bar takes over.
     It only activates when the page has a .sidebar and does not already ship its own .mobile-nav. --}}
<style>
.fac-mobile-bar{display:none}
@media (max-width:960px){
  body.fac-mobile-nav{padding-top:58px}
  body.fac-mobile-nav .sidebar{display:none!important}
  body.fac-mobile-nav .main{margin-left:0!important}
  body.fac-mobile-nav .fac-mobile-bar{position:fixed;top:0;left:0;right:0;z-index:1250;display:flex;align-items:center;justify-content:space-between;min-height:58px;padding:9px 16px;background:#0b1640;box-shadow:0 2px 8px rgba(15,23,42,.18)}
}
.fac-mobile-brand{display:flex;align-items:center;gap:9px;color:#fff;text-decoration:none;font:700 .92rem 'Plus Jakarta Sans',sans-serif}
.fac-mobile-brand span.mark{width:32px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:8px;background:#f5c518;color:#0b1640}
.fac-mobile-menu{position:relative}
.fac-mobile-menu summary{display:flex;align-items:center;gap:8px;min-height:40px;padding:8px 12px;border:1px solid rgba(255,255,255,.24);border-radius:8px;color:#fff;cursor:pointer;font:700 .82rem 'DM Sans',sans-serif;list-style:none}
.fac-mobile-menu summary::-webkit-details-marker{display:none}
.fac-mobile-menu summary i{color:#f5c518}
.fac-mobile-menu summary:focus-visible,.fac-mobile-link:focus-visible{outline:3px solid #6785d4;outline-offset:2px}
.fac-mobile-panel{position:absolute;top:calc(100% + 8px);right:0;display:grid;gap:3px;width:min(270px,calc(100vw - 32px));padding:8px;border:1px solid #e2e8f0;border-radius:10px;background:#fff;box-shadow:0 10px 26px rgba(15,23,42,.18)}
.fac-mobile-link{position:relative;display:flex;align-items:center;gap:10px;width:100%;min-height:42px;padding:9px 11px;border:0;border-radius:7px;background:transparent;color:#101828;text-decoration:none;font:500 .86rem 'DM Sans',sans-serif;text-align:left;cursor:pointer}
.mobile-menu-link{position:relative}
.fac-mobile-link i{width:18px;color:#1a2f80;text-align:center}
.fac-mobile-link:hover,.fac-mobile-link.active{color:#0b1640;background:#e8ecfb}
.fac-mobile-link.active{font-weight:700}
.faculty-unread-badge{position:absolute;z-index:2;display:inline-flex;align-items:center;justify-content:center;min-width:17px;height:17px;padding:0 4px;border:2px solid #0b1640;border-radius:999px;background:#dc2626;color:#fff;font:700 9px/1 Arial,sans-serif;font-variant-numeric:tabular-nums}
.sidebar-nav .nav-icon{position:relative}
.sidebar-nav .nav-icon .faculty-unread-badge{top:-5px;right:-6px}
.fac-mobile-link .faculty-unread-badge{top:3px;right:7px}
.mobile-menu-link .faculty-unread-badge{top:3px;right:7px}
</style>
<nav class="fac-mobile-bar" aria-label="Faculty navigation">
  <a href="{{ route('faculty.dashboard') }}" class="fac-mobile-brand"><span class="mark"><i class="fas fa-door-open" aria-hidden="true"></i></span><span>SmartRoom</span></a>
  <details class="fac-mobile-menu" id="facMobileMenu">
    <summary aria-label="Open faculty navigation"><i class="fas fa-bars" aria-hidden="true"></i>Menu</summary>
    <div class="fac-mobile-panel">
      <a class="fac-mobile-link {{ request()->routeIs('faculty.dashboard') ? 'active' : '' }}" href="{{ route('faculty.dashboard') }}"><i class="fas fa-chart-line" aria-hidden="true"></i>Dashboard</a>
      <a class="fac-mobile-link {{ request()->routeIs('faculty.rooms') ? 'active' : '' }}" href="{{ route('faculty.rooms') }}"><i class="fas fa-door-open" aria-hidden="true"></i>Rooms</a>
      <a class="fac-mobile-link {{ request()->routeIs('faculty.reservations') ? 'active' : '' }}" href="{{ route('faculty.reservations') }}"><i class="fas fa-calendar-check" aria-hidden="true"></i>Reservations</a>
      <a class="fac-mobile-link {{ request()->routeIs('faculty.schedule') ? 'active' : '' }}" href="{{ route('faculty.schedule') }}"><i class="fas fa-clock" aria-hidden="true"></i>Schedule</a>
      <a class="fac-mobile-link {{ request()->routeIs('faculty.attendance*') ? 'active' : '' }}" href="{{ route('faculty.attendance') }}"><i class="fas fa-clipboard-check" aria-hidden="true"></i>Attendance</a>
      <a class="fac-mobile-link {{ request()->routeIs('faculty.rfid.verification') ? 'active' : '' }}" href="{{ route('faculty.rfid.verification') }}"><i class="fas fa-id-card" aria-hidden="true"></i>RFID</a>
      <a class="fac-mobile-link {{ request()->routeIs('faculty.notifications') ? 'active' : '' }}" href="{{ route('faculty.notifications') }}"><i class="fas fa-bell" aria-hidden="true"></i>Notifications</a>
      <a class="fac-mobile-link {{ request()->routeIs('faculty.reports') ? 'active' : '' }}" href="{{ route('faculty.reports') }}"><i class="fas fa-chart-bar" aria-hidden="true"></i>Reports</a>
      <a class="fac-mobile-link {{ request()->routeIs('faculty.profile') ? 'active' : '' }}" href="{{ route('faculty.profile') }}"><i class="fas fa-user" aria-hidden="true"></i>My profile</a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="fac-mobile-link"><i class="fas fa-arrow-right-from-bracket" aria-hidden="true"></i>Sign out</button>
      </form>
    </div>
  </details>
</nav>
<script>
(function () {
  var bar = document.querySelector('.fac-mobile-bar');
  if (!bar) return;
  if (document.querySelector('.mobile-nav') || !document.querySelector('.sidebar')) { bar.remove(); return; }
  document.body.classList.add('fac-mobile-nav');
  document.addEventListener('click', function (event) {
    var menu = document.getElementById('facMobileMenu');
    if (menu && menu.open && !event.target.closest('#facMobileMenu')) menu.open = false;
  });
})();
</script>
<script>
(function () {
  const notificationsPath = new URL(@json(route('faculty.notifications')), window.location.origin).pathname;
  const countEndpoint = @json(route('faculty.notifications.unread-count'));
  let requestInFlight = false;

  function getNotificationLinks() {
    return Array.from(document.querySelectorAll('a[href]')).filter(function (link) {
      return new URL(link.href, window.location.origin).pathname === notificationsPath;
    });
  }

  function updateNotificationBadges(count) {
    const displayCount = count > 99 ? '99+' : String(count);
    getNotificationLinks().forEach(function (link) {
      const icon = link.querySelector('.nav-icon');
      const badgeHost = icon || link;
      let badge = badgeHost.querySelector('.faculty-unread-badge');

      if (count === 0) {
        if (badge) badge.remove();
      } else {
        if (!badge) {
          badge = document.createElement('span');
          badge.className = 'faculty-unread-badge';
          badge.setAttribute('aria-hidden', 'true');
          badgeHost.appendChild(badge);
        }

        badge.textContent = displayCount;
        badge.title = count+' unread notification'+(count === 1 ? '' : 's');
      }

      link.setAttribute('aria-label', count > 0 ? 'Notifications, '+count+' unread' : 'Notifications');
    });

    const widgetBadge = document.getElementById('facultyNotificationBadge');
    if (widgetBadge) {
      widgetBadge.textContent = displayCount;
      widgetBadge.style.display = count > 0 ? 'inline-flex' : 'none';
      widgetBadge.setAttribute('aria-label', count+' unread notifications');
    }
  }

  async function refreshUnreadCount() {
    if (requestInFlight || document.hidden) return;
    requestInFlight = true;

    try {
      const response = await fetch(countEndpoint, {
        headers: { Accept: 'application/json' },
        credentials: 'same-origin',
        cache: 'no-store',
      });

      if (!response.ok) {
        throw new Error('Unread notification count request failed: '+response.status);
      }

      const payload = await response.json();
      const count = Number(payload.count);
      if (!Number.isInteger(count) || count < 0) {
        throw new Error('Unread notification count response was invalid.');
      }

      updateNotificationBadges(count);
    } catch (error) {
      console.error('Unable to refresh unread notification badges.', error);
    } finally {
      requestInFlight = false;
    }
  }

  refreshUnreadCount();
  window.setInterval(refreshUnreadCount, 30000);
  document.addEventListener('visibilitychange', refreshUnreadCount);
})();
</script>
@include('partials.ui-dialogs')
