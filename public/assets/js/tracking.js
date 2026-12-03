document.addEventListener('DOMContentLoaded', () => {
    const mapElement = document.getElementById('map');
    if (!mapElement || typeof L === 'undefined') return;

    const map = L.map('map').setView([-1.9441, 30.0619], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    const markers = new Map();
    const statusElement = document.getElementById('live-status');
    let requestController = null;
    let timerId = null;

    function currentUrl() {
        if (window.isAdminMap) return window.apiUrl;
        const selector = document.getElementById('bus-selector');
        return selector ? `${window.apiBaseUrl}${encodeURIComponent(selector.value)}` : window.apiUrl;
    }

    function setStatus(message, isError = false) {
        if (!statusElement) return;
        statusElement.textContent = message;
        statusElement.classList.toggle('bg-danger', isError);
        statusElement.classList.toggle('bg-success', !isError);
    }

    function makePopup(bus) {
        // Use textContent rather than interpolating database values into HTML.
        const wrapper = document.createElement('div');
        const title = document.createElement('strong');
        title.textContent = String(bus.plate_number || 'Bus');
        const speed = document.createElement('div');
        speed.textContent = `Speed: ${Number(bus.speed_kmh || 0)} km/h`;
        wrapper.append(title, speed);
        return wrapper;
    }

    function updateMarkers(buses) {
        const visibleIds = new Set();
        buses.forEach((bus) => {
            const lat = Number(bus.latitude);
            const lng = Number(bus.longitude);
            const id = String(bus.bus_id);
            if (!Number.isFinite(lat) || !Number.isFinite(lng) || lat < -90 || lat > 90 || lng < -180 || lng > 180) return;
            visibleIds.add(id);
            const popup = makePopup(bus);
            if (markers.has(id)) {
                markers.get(id).setLatLng([lat, lng]).setPopupContent(popup);
            } else {
                markers.set(id, L.marker([lat, lng]).addTo(map).bindPopup(popup));
            }
        });

        // Remove markers that are no longer part of the permitted result set.
        for (const [id, marker] of markers.entries()) {
            if (!visibleIds.has(id)) {
                map.removeLayer(marker);
                markers.delete(id);
            }
        }
    }

    async function fetchLocations() {
        if (requestController) requestController.abort();
        requestController = new AbortController();
        try {
            const response = await fetch(currentUrl(), {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin',
                signal: requestController.signal
            });
            const result = await response.json();
            if (!response.ok || result.status !== 'success') {
                throw new Error(result.message || `Request failed (${response.status})`);
            }
            updateMarkers(Array.isArray(result.data) ? result.data : []);
            setStatus('● Live');
        } catch (error) {
            if (error.name !== 'AbortError') {
                console.error('Tracking request failed:', error);
                setStatus('● Connection issue', true);
            }
        }
    }

    function scheduleNextPoll() {
        timerId = window.setTimeout(async () => {
            await fetchLocations();
            scheduleNextPoll();
        }, 5000);
    }

    const selector = document.getElementById('bus-selector');
    if (selector) selector.addEventListener('change', fetchLocations);
    fetchLocations().finally(scheduleNextPoll);

    window.addEventListener('beforeunload', () => {
        if (requestController) requestController.abort();
        if (timerId) window.clearTimeout(timerId);
    });
});
