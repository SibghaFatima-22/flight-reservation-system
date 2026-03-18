// ============================================================
//  SkyWave Airlines — Main JS
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    // ── Auto-dismiss alerts ──────────────────────────────────
    document.querySelectorAll('.alert-dismissible').forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 5000);
    });

    // ── Tooltip init ─────────────────────────────────────────
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
        new bootstrap.Tooltip(el);
    });

    // ── Active nav link ──────────────────────────────────────
    const currentPath = window.location.pathname;
    document.querySelectorAll('.nav-link, .sidebar-link').forEach(function (link) {
        if (link.getAttribute('href') && currentPath.includes(link.getAttribute('href'))) {
            link.classList.add('active');
        }
    });

    // ── Confirm delete ───────────────────────────────────────
    document.querySelectorAll('[data-confirm]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            const msg = btn.getAttribute('data-confirm') || 'Are you sure?';
            if (!confirm(msg)) e.preventDefault();
        });
    });

    // ── Table row click ──────────────────────────────────────
    document.querySelectorAll('tr[data-href]').forEach(function (row) {
        row.style.cursor = 'pointer';
        row.addEventListener('click', function () {
            window.location = row.getAttribute('data-href');
        });
    });

    // ── Search form swap: one-way / round-trip ───────────────
    const tripType = document.querySelectorAll('input[name="trip_type"]');
    const returnDateGroup = document.getElementById('returnDateGroup');
    if (tripType.length && returnDateGroup) {
        tripType.forEach(function (radio) {
            radio.addEventListener('change', function () {
                if (this.value === 'round') {
                    returnDateGroup.style.display = '';
                } else {
                    returnDateGroup.style.display = 'none';
                }
            });
        });
    }

    // ── Seat Map selection ───────────────────────────────────
    const seats       = document.querySelectorAll('.seat.available');
    const selectedInput = document.getElementById('selectedSeats');
    const selectedCount = document.getElementById('selectedCount');
    const maxSeats    = parseInt(document.getElementById('maxSeats')?.value || 1);
    let selectedSeats = [];

    seats.forEach(function (seat) {
        seat.addEventListener('click', function () {
            const seatId = seat.getAttribute('data-seat-id');
            if (seat.classList.contains('selected')) {
                // Deselect
                seat.classList.remove('selected');
                selectedSeats = selectedSeats.filter(s => s !== seatId);
            } else {
                if (selectedSeats.length >= maxSeats) {
                    alert('You can only select ' + maxSeats + ' seat(s) for this booking.');
                    return;
                }
                seat.classList.add('selected');
                selectedSeats.push(seatId);
            }
            if (selectedInput)  selectedInput.value = selectedSeats.join(',');
            if (selectedCount)  selectedCount.textContent = selectedSeats.length;
        });
    });

    // ── Number formatting ────────────────────────────────────
    document.querySelectorAll('.format-currency').forEach(function (el) {
        const val = parseFloat(el.textContent);
        if (!isNaN(val)) el.textContent = '$' + val.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    });

});

// ── Global helpers ───────────────────────────────────────────
function showLoading(btn, msg = 'Processing...') {
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>' + msg;
}
