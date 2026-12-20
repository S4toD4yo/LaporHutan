// Halaman Peta (Alpine component "reportMap"):
// pin per laporan, filter kategori, pop-up saat pin diketuk, dan jarak dari lokasi pengguna.

import { loadLeaflet, TILE_URL, TILE_OPTIONS, distanceInMeters } from './leaflet';

const KALIMANTAN = [-1.0, 114.0];

export default (config) => {
    // Objek Leaflet sengaja TIDAK disimpan di state Alpine: proxy reaktif Alpine
    // bisa merusak Leaflet. Disimpan di closure ini, satu set per komponen.
    let L = null;
    let map = null;
    let userMarker = null;
    const markers = []; // [{ point, marker }] memakai data mentah (bukan proxy)

    return {
        points: config.points, // [{ code, title, category, status, statusLabel, lat, lng, place, time, photo, url }]
        category: '',
        selected: null,
        userPosition: null,
        locating: false,
        locationError: '',

        async init() {
            L = await loadLeaflet();

            map = L.map(this.$refs.map, { zoomControl: false }).setView(KALIMANTAN, 6);
            L.tileLayer(TILE_URL, TILE_OPTIONS).addTo(map);
            map.on('click', () => this.close());

            for (const point of config.points) {
                const icon = L.divIcon({
                    className: '',
                    html: `<span class="map-marker category-${point.category}"><i class="ph-fill ph-${config.icons[point.category]}"></i></span>`,
                    iconSize: [36, 36],
                    iconAnchor: [18, 18],
                });
                const marker = L.marker([point.lat, point.lng], { icon, title: point.title, keyboard: true })
                    .on('click', (event) => {
                        L.DomEvent.stopPropagation(event);
                        this.select(point);
                    })
                    .addTo(map);
                markers.push({ point, marker });
            }

            const focus = config.points.find((p) => p.code === config.focus);
            if (focus) {
                map.setView([focus.lat, focus.lng], 15);
                this.select(focus);
            } else if (config.points.length) {
                map.fitBounds(L.latLngBounds(config.points.map((p) => [p.lat, p.lng])), { padding: [48, 48], maxZoom: 13 });
            }
        },

        // ---------- Pop-up ----------

        select(point) {
            this.selected = point;
            for (const { point: p, marker } of markers) {
                marker.getElement()?.querySelector('.map-marker')?.classList.toggle('is-selected', p === point);
            }
            // Geser peta seperlunya supaya pin tidak tertutup filter di atas atau pop-up di bawah.
            this.$nextTick(() => {
                const sheet = this.$refs.sheet?.offsetHeight || 260;
                map.panInside([point.lat, point.lng], { paddingTopLeft: [24, 96], paddingBottomRight: [24, sheet + 32] });
            });
        },

        close() {
            this.selected = null;
            for (const { marker } of markers) {
                marker.getElement()?.querySelector('.map-marker')?.classList.remove('is-selected');
            }
        },

        // Jarak dari pengguna kalau lokasinya sudah diketahui; kalau belum, nama kota.
        placeLabel(point) {
            if (!point) return '';
            if (!this.userPosition) return point.place;

            const meters = distanceInMeters(this.userPosition, point);
            if (meters < 1000) return `${Math.max(10, Math.round(meters / 10) * 10)} m dari kamu`;
            const km = (meters / 1000).toLocaleString('id-ID', { maximumFractionDigits: meters < 100000 ? 1 : 0 });
            return `${km} km dari kamu`;
        },

        // ---------- Filter (ketuk sekali untuk memfilter, ketuk lagi untuk membatalkan) ----------

        toggleCategory(value) {
            this.category = this.category === value ? '' : value;
            for (const { point, marker } of markers) {
                if (!this.category || point.category === this.category) marker.addTo(map);
                else marker.remove();
            }
            if (this.selected && this.category && this.selected.category !== this.category) this.close();
        },

        // ---------- Lokasi saya ----------

        locate() {
            if (!navigator.geolocation) {
                this.locationError = 'Perangkat ini tidak mendukung GPS.';
                return;
            }
            this.locating = true;
            this.locationError = '';
            navigator.geolocation.getCurrentPosition(
                ({ coords }) => {
                    this.locating = false;
                    this.userPosition = { lat: coords.latitude, lng: coords.longitude };
                    const latLng = [coords.latitude, coords.longitude];
                    if (userMarker) userMarker.setLatLng(latLng);
                    else userMarker = L.circleMarker(latLng, { radius: 8, color: '#F8F8FF', weight: 3, fillColor: '#2B55F7', fillOpacity: 1 }).addTo(map);
                    map.setView(latLng, Math.max(map.getZoom(), 12));
                },
                () => {
                    this.locating = false;
                    this.locationError = 'Lokasi tidak bisa diambil. Izinkan akses lokasi di browser.';
                    setTimeout(() => (this.locationError = ''), 4000);
                },
                { enableHighAccuracy: true, timeout: 10000 },
            );
        },
    };
};
