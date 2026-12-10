<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Reservations - SmartRoom</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    .reservation-toolbar{display:flex;align-items:center;gap:10px}
    .reservation-toolbar a,.reservation-toolbar button{display:inline-flex;min-height:40px;align-items:center;justify-content:center;gap:8px;padding:0 14px;border:1px solid #d5deeb;border-radius:9px;background:#fff;color:#0b1640;font:600 .82rem 'DM Sans',sans-serif;text-decoration:none;cursor:pointer}
    .reservation-toolbar .reservation-browse{border-color:#0b1640;background:#0b1640;color:#fff}
    .reservation-list{display:grid;gap:12px}
    .reservation-item{display:flex;align-items:center;gap:16px;padding:16px;border:1px solid #e6ebf2;border-radius:11px;background:#fff}
    .reservation-date{display:grid;width:54px;height:58px;flex:0 0 54px;align-content:center;justify-items:center;border-radius:9px;background:#eef2ff;color:#1a2f80}
    .reservation-date span{font-size:.68rem;font-weight:700;text-transform:uppercase}
    .reservation-date strong{font-size:1.15rem}
    .reservation-details{min-width:0;flex:1}
    .reservation-room{font-size:.92rem;font-weight:700;color:#0f1729}
    .reservation-meta{margin-top:4px;color:#64748b;font-size:.78rem}
    .reservation-status{display:inline-flex;padding:5px 9px;border-radius:999px;background:#e8f5ee;color:#17663c;font-size:.72rem;font-weight:700;text-transform:capitalize}
    .reservation-cancel{min-height:36px;margin-left:10px;padding:0 11px;border:1px solid #fecaca;border-radius:8px;background:#fff;color:#b91c1c;font:600 .78rem 'DM Sans',sans-serif;cursor:pointer}
    .reservation-cancel:disabled,.reservation-toolbar button:disabled{opacity:.55;cursor:wait}
    .reservation-message{padding:24px;color:#64748b;text-align:center}
    .reservation-message.is-error{color:#b91c1c}
    .reservation-item-actions{display:flex;align-items:center;gap:8px}
    @media(max-width:600px){.utility-header{flex-direction:column}.reservation-toolbar{width:100%}.reservation-toolbar a,.reservation-toolbar button{flex:1}.reservation-item{align-items:flex-start;flex-wrap:wrap}.reservation-item-actions{margin-left:auto}}
  </style>
</head>
<body class="utility-shell">
  @include('frontend.faculty.partials.utility-page-sidebar')

  <main class="utility-main">
    <header class="utility-header">
      <div>
        <h1>My reservations</h1>
        <p>Review your upcoming room bookings or cancel a reservation you no longer need.</p>
      </div>
      <div class="reservation-toolbar">
        <button type="button" id="refreshReservations"><i class="fas fa-rotate" aria-hidden="true"></i>Refresh</button>
        <a class="reservation-browse" href="{{ route('faculty.rooms') }}"><i class="fas fa-plus" aria-hidden="true"></i>Find a room</a>
      </div>
    </header>

    <section class="utility-card" aria-labelledby="reservationsHeading">
      <h2 id="reservationsHeading" style="margin:0 0 16px;font-size:1rem">Upcoming bookings</h2>
      <div class="reservation-list" id="reservationList" aria-live="polite" aria-busy="true">
        <div class="reservation-message">Loading your reservations…</div>
      </div>
    </section>
  </main>

  @include('partials.ui-dialogs')
  <script>
    (function () {
      const list = document.getElementById('reservationList');
      const refreshButton = document.getElementById('refreshReservations');
      const reservationsUrl = @json(route('faculty.reservations.mine'));
      const cancelUrl = @json(url('/api/v1/reservations'));
      const csrfToken = @json(csrf_token());

      function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (character) {
          return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'}[character];
        });
      }

      function formatDate(value, options) {
        const date = new Date(value);
        return Number.isNaN(date.getTime()) ? 'Date unavailable' : date.toLocaleDateString([], options);
      }

      function formatTime(value) {
        const date = new Date(value);
        return Number.isNaN(date.getTime()) ? 'Time unavailable' : date.toLocaleTimeString([], {hour: 'numeric', minute: '2-digit'});
      }

      function showMessage(message, isError) {
        list.innerHTML = '<div class="reservation-message' + (isError ? ' is-error' : '') + '">' + escapeHtml(message) + '</div>';
      }

      async function loadReservations() {
        list.setAttribute('aria-busy', 'true');
        showMessage('Loading your reservations…', false);

        try {
          const response = await fetch(reservationsUrl, {
            credentials: 'same-origin',
            headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}
          });
          const payload = await response.json();
          if (!response.ok) {
            throw new Error(payload.message || 'Unable to load your reservations.');
          }

          const reservations = Array.isArray(payload.data) ? payload.data : [];
          if (reservations.length === 0) {
            showMessage('You have no upcoming reservations. Browse rooms to book an available time.', false);
            return;
          }

          list.innerHTML = reservations.map(function (reservation) {
            const room = reservation.classroom || {};
            const location = [room.building, room.floor].filter(Boolean).join(' · ');
            return '<article class="reservation-item">'
              + '<div class="reservation-date"><span>' + escapeHtml(formatDate(reservation.start_at, {weekday: 'short'})) + '</span><strong>' + escapeHtml(formatDate(reservation.start_at, {day: 'numeric'})) + '</strong></div>'
              + '<div class="reservation-details"><div class="reservation-room">' + escapeHtml(room.name || 'Room unavailable') + '</div>'
              + '<div class="reservation-meta">' + escapeHtml(formatDate(reservation.start_at, {month: 'short', day: 'numeric', year: 'numeric'})) + ' · ' + escapeHtml(formatTime(reservation.start_at)) + '–' + escapeHtml(formatTime(reservation.end_at)) + '</div>'
              + (location ? '<div class="reservation-meta">' + escapeHtml(location) + '</div>' : '') + '</div>'
              + '<div class="reservation-item-actions"><span class="reservation-status">' + escapeHtml(reservation.status || 'reserved') + '</span>'
              + '<button type="button" class="reservation-cancel" data-reservation-id="' + encodeURIComponent(reservation.id) + '">Cancel</button></div></article>';
          }).join('');
        } catch (error) {
          showMessage(error.message || 'Unable to load your reservations. Please try again.', true);
        } finally {
          list.setAttribute('aria-busy', 'false');
        }
      }

      list.addEventListener('click', async function (event) {
        const button = event.target.closest('[data-reservation-id]');
        if (!button) return;

        const confirmed = await window.SmartUI.confirm('Cancel this room reservation?', {
          title: 'Cancel reservation?',
          confirmText: 'Cancel reservation',
          cancelText: 'Keep it',
          danger: true
        });
        if (!confirmed) return;

        button.disabled = true;
        try {
          const response = await fetch(cancelUrl + '/' + button.dataset.reservationId, {
            method: 'DELETE',
            credentials: 'same-origin',
            headers: {
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest',
              'X-CSRF-TOKEN': csrfToken
            }
          });
          const payload = await response.json();
          if (!response.ok) {
            throw new Error(payload.message || 'Unable to cancel this reservation.');
          }

          await loadReservations();
          window.SmartUI.toast(payload.message || 'Reservation cancelled.', 'success');
        } catch (error) {
          button.disabled = false;
          window.SmartUI.toast(error.message || 'Unable to cancel this reservation.', 'error');
        }
      });

      refreshButton.addEventListener('click', loadReservations);
      loadReservations();
    })();
  </script>
  @include('frontend.faculty.partials.notifications-widget')
</body>
</html>
