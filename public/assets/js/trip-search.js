document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('trip-search-form');
    const results = document.getElementById('trip-results');
    const liveFilter = document.getElementById('trip-live-filter');
    const count = document.getElementById('trip-result-count');
    const loading = document.getElementById('trip-loading');
    if (!form || !results) return;

    const routeInput = form.querySelector('[name="route_id"]');
    const dateInput = form.querySelector('[name="date"]');
    let debounceId = null;
    let activeRequest = null;

    const cell = (row, value, className = '') => {
        const td = document.createElement('td');
        if (className) td.className = className;
        td.textContent = value == null ? '' : String(value);
        row.appendChild(td);
        return td;
    };

    function renderTrips(trips) {
        results.replaceChildren();
        const query = (liveFilter?.value || '').trim().toLowerCase();
        const visibleTrips = trips.filter((trip) => {
            const searchable = `${trip.route_name} ${trip.origin} ${trip.destination} ${trip.plate_number}`.toLowerCase();
            return searchable.includes(query);
        });

        if (!visibleTrips.length) {
            const row = document.createElement('tr');
            const empty = cell(row, 'No trips match your search.');
            empty.colSpan = 7;
            empty.className = 'text-center text-muted py-4';
            results.appendChild(row);
        } else {
            visibleTrips.forEach((trip) => {
                const row = document.createElement('tr');
                cell(row, trip.trip_date);
                cell(row, `${String(trip.departure_time).slice(0, 5)} → ${String(trip.arrival_time).slice(0, 5)}`, 'small');
                const routeCell = document.createElement('td');
                const routeName = document.createElement('div');
                routeName.className = 'fw-semibold';
                routeName.textContent = trip.route_name;
                const routeDetail = document.createElement('div');
                routeDetail.className = 'small text-muted';
                routeDetail.textContent = `${trip.origin} → ${trip.destination}`;
                routeCell.append(routeName, routeDetail);
                row.appendChild(routeCell);
                cell(row, trip.plate_number, 'font-monospace small');
                cell(row, `${Number(trip.fare).toLocaleString()} RWF`);

                const seatsCell = document.createElement('td');
                const badge = document.createElement('span');
                const seatsLeft = Number(trip.seats_left);
                badge.className = `badge ${seatsLeft > 0 ? 'bg-success' : 'bg-secondary'}`;
                badge.textContent = `${seatsLeft}/${Number(trip.capacity)}`;
                seatsCell.appendChild(badge);
                row.appendChild(seatsCell);

                const actionCell = document.createElement('td');
                actionCell.className = 'text-end';
                if (seatsLeft > 0) {
                    const link = document.createElement('a');
                    link.className = 'btn btn-sm btn-primary';
                    link.href = `${window.tripBookingUrlBase}${encodeURIComponent(trip.id)}`;
                    link.textContent = 'Book';
                    actionCell.appendChild(link);
                } else {
                    const button = document.createElement('button');
                    button.className = 'btn btn-sm btn-secondary';
                    button.disabled = true;
                    button.textContent = 'Full';
                    actionCell.appendChild(button);
                }
                row.appendChild(actionCell);
                results.appendChild(row);
            });
        }
        if (count) count.textContent = `${visibleTrips.length} trip(s) shown`;
    }

    async function loadTrips() {
        if (activeRequest) activeRequest.abort();
        activeRequest = new AbortController();
        const params = new URLSearchParams({
            route_id: routeInput?.value || '0',
            date: dateInput?.value || ''
        });
        if (loading) loading.textContent = 'Loading trips…';
        try {
            const response = await fetch(`${window.tripSearchApiUrl}?${params}`, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin',
                signal: activeRequest.signal
            });
            const payload = await response.json();
            if (!response.ok || payload.status !== 'success') {
                throw new Error(payload.message || `Search failed (${response.status})`);
            }
            renderTrips(Array.isArray(payload.data) ? payload.data : []);
            if (loading) loading.textContent = '';
        } catch (error) {
            if (error.name !== 'AbortError') {
                if (loading) loading.textContent = error.message;
                console.error(error);
            }
        }
    }

    function scheduleLoad() {
        window.clearTimeout(debounceId);
        debounceId = window.setTimeout(loadTrips, 300);
    }

    routeInput?.addEventListener('change', loadTrips);
    dateInput?.addEventListener('change', loadTrips);
    liveFilter?.addEventListener('input', () => {
        // Filter the currently rendered rows immediately; server data is refreshed by route/date.
        const query = liveFilter.value.trim().toLowerCase();
        const rows = Array.from(results.querySelectorAll('tr[data-search]'));
        if (rows.length) {
            let visible = 0;
            rows.forEach((row) => {
                const show = row.dataset.search.includes(query);
                row.hidden = !show;
                if (show) visible += 1;
            });
            if (count) count.textContent = `${visible} trip(s) shown`;
        } else {
            scheduleLoad();
        }
    });
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        loadTrips();
    });

    // Fetch initial results asynchronously; normal GET form remains a fallback if JS is unavailable.
    loadTrips();
});
