<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf_token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css"
        integrity="sha512-Zcn6bjR/8RZbLEpLIeOwNtzREBAJnUKESxces60Mpoj+2okopSAcSUIUOseddDm0cxnGQzxIR7vJgsLZbdLE3w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    @livewireStyles
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
    <title>{{ __('ui.location.title') }}</title>
</head>
<style>
    body,
    html {
        height: 100vh;
        width: 100%;
        margin: 0;
    }

    #map {
        height: calc(100% - 60px);
    }

    header {
        padding: 15px;
        background: #f0f0f0;
        font-size: 1.2rem;
    }

    .info {
        position: absolute;
        top: 70px;
        right: 10px;
        background: #fff;
        padding: 10px;
        border-radius: 6px
    }
</style>

<body>



    <div id="error"></div>
    <div id="map"></div>
    <div class="info">
        <strong>{{ __('ui.location.active') }}</strong><span id="active-users"> </span><br>
        <strong>{{ __('ui.location.you') }}</strong><span id="your-location"> </span><br>
        <strong>{{ __('ui.location.status') }}</strong><span id="status"> </span><br>

    </div>
    <div class="loading">
        <div class="spinner"></div>
        <div>{{ __('ui.location.initializing') }}</div>
    </div>




    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"
        integrity="sha512-BwHfrr4c9kmRkLw6iXFdzcdWV/PGkVgiIyIWLLlTSXzWQzxuSg4DiQUCpauz/EWjgk5TYQqX/kvn9pG1NpYfqg=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>



    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const map = L.map('map').setView([30.0444, 31.2357], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(map);

            const markers = new Map();
            const roomId = @js((int) $orderId);
            const userId = @js((string) auth()->id());
            const updateUrl = @js(route('location.update'));
            const pollUrl = @js(route('location.poll', ['orderId' => $orderId]));
            const csrfToken = document.querySelector('meta[name="csrf_token"]')?.content ?? '';
            const status = document.getElementById('status');
            const activeUsers = document.getElementById('active-users');
            const yourLocation = document.getElementById('your-location');
            const errorElement = document.getElementById('error');
            const loading = document.querySelector('.loading');

            let lastSentAt = 0;
            let lastSentPosition = null;
            let pollInFlight = false;
            let watchId = null;

            const showError = (message) => {
                errorElement.textContent = message;
                errorElement.classList.add('show');
                window.setTimeout(() => errorElement.classList.remove('show'), 5000);
            };

            const distanceInMeters = (first, second) => {
                const toRadians = (degrees) => degrees * Math.PI / 180;
                const earthRadius = 6371000;
                const latitudeDelta = toRadians(second.latitude - first.latitude);
                const longitudeDelta = toRadians(second.longitude - first.longitude);
                const a = Math.sin(latitudeDelta / 2) ** 2
                    + Math.cos(toRadians(first.latitude))
                    * Math.cos(toRadians(second.latitude))
                    * Math.sin(longitudeDelta / 2) ** 2;

                return earthRadius * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            };

            const updateMarker = (id, latitude, longitude) => {
                const isMe = String(id) === userId;
                const position = [latitude, longitude];
                let marker = markers.get(String(id));

                if (!marker) {
                    const icon = L.divIcon({
                        html: `<div style="background:${isMe ? '#667eea' : '#10b981'};width:18px;height:18px;border:2px solid #fff;border-radius:50%;box-shadow:0 1px 4px #000"></div>`,
                        iconSize: [18, 18],
                        iconAnchor: [9, 9],
                    });

                    marker = L.marker(position, { icon }).addTo(map);
                    markers.set(String(id), marker);
                } else {
                    marker.setLatLng(position);
                }

                marker.bindPopup(`${isMe ? @js(__('ui.location.you')) : @js(__('ui.location.user'))}<br>${latitude.toFixed(5)}, ${longitude.toFixed(5)}`);
                activeUsers.textContent = String(markers.size);

                if (isMe) {
                    yourLocation.textContent = `${latitude.toFixed(5)}, ${longitude.toFixed(5)}`;
                    if (!map.__hasCenteredOnUser) {
                        map.setView(position, 16);
                        map.__hasCenteredOnUser = true;
                    }
                }
            };

            const sendLocation = async (latitude, longitude) => {
                const now = Date.now();
                const currentPosition = { latitude, longitude };
                const movedMeters = lastSentPosition
                    ? distanceInMeters(lastSentPosition, currentPosition)
                    : Number.POSITIVE_INFINITY;

                // Save no more often than every 15 seconds unless the user moved 20m.
                if (lastSentPosition && now - lastSentAt < 15000 && movedMeters < 20) return;
                lastSentAt = now;
                lastSentPosition = currentPosition;

                try {
                    const response = await fetch(updateUrl, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ latitude, longitude, room_id: roomId }),
                    });

                    if (!response.ok) throw new Error('Location update failed');
                } catch {
                    showError(@js(__('ui.location.send_failed')));
                }
            };

            const pollLocations = async () => {
                if (document.hidden || pollInFlight) return;
                pollInFlight = true;

                try {
                    const response = await fetch(pollUrl, {
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    if (!response.ok) throw new Error('Location polling failed');
                    const payload = await response.json();
                    (payload.locations ?? []).forEach((location) => {
                        updateMarker(location.user_id, Number(location.latitude), Number(location.longitude));
                    });
                } catch {
                    showError(@js(__('ui.location.poll_failed')));
                } finally {
                    pollInFlight = false;
                    loading?.classList.add('is-hidden');
                    if (loading) loading.style.display = 'none';
                    map.invalidateSize();
                }
            };

            if (navigator.geolocation) {
                status.textContent = @js(__('ui.location.getting'));
                watchId = navigator.geolocation.watchPosition(
                    (position) => {
                        void sendLocation(position.coords.latitude, position.coords.longitude);
                        status.textContent = @js(__('ui.location.tracking'));
                    },
                    () => {
                        showError(@js(__('ui.location.denied')));
                        status.textContent = @js(__('ui.location.denied'));
                    },
                    { enableHighAccuracy: false, timeout: 20000, maximumAge: 10000 },
                );
            } else {
                showError(@js(__('ui.location.unsupported')));
                status.textContent = @js(__('ui.location.unsupported'));
            }

            void pollLocations();
            const pollInterval = window.setInterval(pollLocations, 5000);
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) void pollLocations();
            });
            window.addEventListener('pagehide', () => {
                window.clearInterval(pollInterval);
                if (watchId !== null && navigator.geolocation) {
                    navigator.geolocation.clearWatch(watchId);
                }
            }, { once: true });

            window.setTimeout(() => map.invalidateSize(), 300);
        });
    </script>

</body>

</html>