// Leaflet + OpenStreetMap, dipakai bersama oleh form laporan dan halaman Peta.
// Leaflet dimuat hanya saat dibutuhkan, jadi halaman tanpa peta tidak ikut berat.

export const TILE_URL = 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
export const TILE_OPTIONS = {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
};

let leafletPromise;

export function loadLeaflet() {
    leafletPromise ??= Promise.all([import('leaflet'), import('leaflet/dist/leaflet.css')]).then(([m]) => m.default);
    return leafletPromise;
}

/** Jarak dua titik dalam meter (rumus haversine). */
export function distanceInMeters(a, b) {
    const R = 6371000;
    const rad = (deg) => (deg * Math.PI) / 180;
    const dLat = rad(b.lat - a.lat);
    const dLng = rad(b.lng - a.lng);
    const h = Math.sin(dLat / 2) ** 2 + Math.cos(rad(a.lat)) * Math.cos(rad(b.lat)) * Math.sin(dLng / 2) ** 2;
    return 2 * R * Math.asin(Math.sqrt(h));
}
