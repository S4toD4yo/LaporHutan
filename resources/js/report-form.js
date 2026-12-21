import { loadLeaflet, TILE_URL, TILE_OPTIONS } from './leaflet';

// Form laporan 2 langkah (Alpine component "reportForm").
// Langkah 1: isi data. Langkah 2: tinjau, centang pernyataan, kirim.
// Semua data dikirim sekaligus dalam satu POST multipart di langkah 2.

const MAX_PHOTOS = 5;
const MAX_SIDE = 1600; // px, sisi terpanjang foto setelah dikecilkan
const JPEG_QUALITY = 0.82;
const DEFAULT_CENTER = [-2.2096, 113.9213]; // Palangka Raya


// Foto kamera HP bisa 3-8 MB, sedangkan PHP bawaan menolak file > 2 MB.
// Jadi foto dikecilkan dulu di browser: maks 1600px, JPEG.
async function compressImage(file) {
    const bitmap = await createImageBitmap(file, { imageOrientation: 'from-image' });
    const scale = Math.min(1, MAX_SIDE / Math.max(bitmap.width, bitmap.height));
    const canvas = document.createElement('canvas');
    canvas.width = Math.round(bitmap.width * scale);
    canvas.height = Math.round(bitmap.height * scale);
    canvas.getContext('2d').drawImage(bitmap, 0, 0, canvas.width, canvas.height);
    bitmap.close();

    const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', JPEG_QUALITY));
    if (!blob) throw new Error('Gagal memproses foto');

    const name = file.name.replace(/\.[^.]+$/, '') + '.jpg';
    return new File([blob], name, { type: 'image/jpeg' });
}

export default (config) => ({
    step: 1,
    photos: [], // [{ file, url }]
    processingPhotos: false,
    category: config.old.category ?? '',
    title: config.old.title ?? '',
    description: config.old.description ?? '',
    latitude: config.old.latitude ?? null,
    longitude: config.old.longitude ?? null,
    location: null, // { address, city, province }
    locating: false,
    locationError: '',
    agreement: false,
    submitting: false,
    errors: config.errors ?? {},

    map: null,
    reviewMap: null,
    userMovedMap: false,
    lookupTimer: null,
    lookupController: null,

    init() {
        this.initMap();
        if (this.latitude !== null) this.lookup();
    },

    // ---------- Foto ----------

    async addPhotos(event) {
        const files = [...event.target.files];
        event.target.value = '';
        this.clearError('photos');

        const space = MAX_PHOTOS - this.photos.length;
        if (files.length > space) this.errors.photos = `Maksimal ${MAX_PHOTOS} foto.`;

        this.processingPhotos = true;
        for (const file of files.slice(0, space)) {
            if (!['image/jpeg', 'image/png'].includes(file.type)) {
                this.errors.photos = 'Foto harus berformat JPG atau PNG.';
                continue;
            }
            try {
                const compressed = await compressImage(file);
                this.photos.push({ file: compressed, url: URL.createObjectURL(compressed) });
            } catch {
                this.errors.photos = `Foto "${file.name}" tidak bisa dibaca. Coba foto lain.`;
            }
        }
        this.processingPhotos = false;
        this.syncPhotos();
    },

    removePhoto(index) {
        URL.revokeObjectURL(this.photos[index].url);
        this.photos.splice(index, 1);
        this.syncPhotos();
    },

    // Input file yang benar-benar dikirim (name="photos[]") diisi dari daftar foto di atas.
    syncPhotos() {
        const transfer = new DataTransfer();
        this.photos.forEach((photo) => transfer.items.add(photo.file));
        this.$refs.photoField.files = transfer.files;
    },

    // ---------- Lokasi ----------

    async initMap() {
        const L = await loadLeaflet();
        const start = this.latitude !== null ? [this.latitude, this.longitude] : DEFAULT_CENTER;

        this.map = L.map(this.$refs.map, { zoomControl: false, attributionControl: true }).setView(start, this.latitude !== null ? 16 : 12);
        L.tileLayer(TILE_URL, TILE_OPTIONS).addTo(this.map);

        // Pin selalu di tengah peta; pengguna menggeser peta, bukan pin.
        this.map.on('dragstart zoomstart', () => (this.userMovedMap = true));
        this.map.on('moveend', () => {
            if (!this.userMovedMap) return;
            this.userMovedMap = false;
            const center = this.map.getCenter();
            this.setLocation(center.lat, center.lng);
        });
    },

    useGps() {
        if (!navigator.geolocation) {
            this.locationError = 'Perangkat ini tidak mendukung GPS. Geser peta secara manual.';
            return;
        }
        this.locating = true;
        this.locationError = '';
        navigator.geolocation.getCurrentPosition(
            ({ coords }) => {
                this.map?.setView([coords.latitude, coords.longitude], 17);
                this.setLocation(coords.latitude, coords.longitude);
            },
            () => {
                this.locating = false;
                this.locationError = 'Lokasi tidak bisa diambil. Izinkan akses lokasi, atau geser peta secara manual.';
            },
            { enableHighAccuracy: true, timeout: 10000 },
        );
    },

    setLocation(lat, lng) {
        this.latitude = Number(lat.toFixed(6));
        this.longitude = Number(lng.toFixed(6));
        this.location = null;
        this.clearError('location');

        // Tunggu peta berhenti digeser sebentar sebelum mencari alamat.
        clearTimeout(this.lookupTimer);
        this.locating = true;
        this.lookupTimer = setTimeout(() => this.lookup(), 600);
    },

    // Lokasi tidak wajib: kosongkan pin dan alamat.
    clearLocation() {
        clearTimeout(this.lookupTimer);
        this.lookupController?.abort();
        this.latitude = null;
        this.longitude = null;
        this.location = null;
        this.locating = false;
        this.locationError = '';
        this.clearError('location');
    },

    async lookup() {
        this.lookupController?.abort();
        this.lookupController = new AbortController();
        this.locating = true;
        this.locationError = '';

        try {
            const url = `${config.geocodeUrl}?lat=${this.latitude}&lng=${this.longitude}`;
            const response = await fetch(url, { headers: { Accept: 'application/json' }, signal: this.lookupController.signal });
            const data = await response.json().catch(() => ({}));

            if (response.ok) {
                this.location = data;
            } else if (response.status === 429) {
                this.locationError = 'Terlalu sering menggeser peta. Tunggu sebentar lalu coba lagi.';
            } else {
                this.locationError = data.message ?? 'Alamat tidak ditemukan. Coba geser pin sedikit.';
            }
        } catch (error) {
            if (error.name === 'AbortError') return;
            this.locationError = 'Gagal mengambil alamat. Periksa koneksi internet.';
        }
        this.locating = false;
    },

    // Lokasi ikut dikirim hanya kalau pin dipasang DAN alamatnya ketemu.
    get hasLocation() {
        return this.latitude !== null && this.location !== null;
    },

    get coordinates() {
        return this.latitude === null ? '' : `${this.latitude}, ${this.longitude}`;
    },

    // ---------- Langkah & validasi ----------

    clearError(key) {
        const { [key]: _removed, ...rest } = this.errors;
        this.errors = rest;
    },

    validateStep1() {
        const errors = {};
        if (this.processingPhotos) errors.photos = 'Tunggu, foto sedang diproses.';
        else if (this.photos.length === 0) errors.photos = 'Tambahkan minimal 1 foto kejadian.';
        if (!this.category) errors.category = 'Pilih jenis masalah.';
        // Lokasi tidak wajib. Kalau alamat pin tidak ketemu, laporan tetap lanjut tanpa lokasi
        // (koordinat hanya dikirim kalau alamatnya ketemu, lihat hasLocation).
        if (this.latitude !== null && this.locating) errors.location = 'Tunggu, alamat sedang dicari.';
        if (!this.title.trim()) errors.title = 'Judul laporan wajib diisi.';
        if (this.description.trim().length < 20) errors.description = 'Deskripsi minimal 20 karakter.';
        this.errors = errors;
        return Object.keys(errors).length === 0;
    },

    next() {
        if (!this.validateStep1()) {
            this.$nextTick(() => document.querySelector('.is-invalid')?.scrollIntoView({ behavior: 'smooth', block: 'center' }));
            return;
        }
        this.step = 2;
        window.scrollTo({ top: 0 });
        this.$nextTick(() => this.initReviewMap());
    },

    back() {
        this.step = 1;
        window.scrollTo({ top: 0 });
        this.$nextTick(() => this.map?.invalidateSize());
    },

    async initReviewMap() {
        if (!this.hasLocation) return; // tanpa lokasi, peta pratinjau disembunyikan
        const L = await loadLeaflet();
        const point = [this.latitude, this.longitude];
        // Langkah 2 baru saja tampil; tunggu browser selesai menghitung ukurannya,
        // kalau tidak Leaflet mengira petanya sempit dan cuma memuat sebagian tile.
        await new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve)));
        if (!this.reviewMap) {
            // Peta pratinjau saja: tidak bisa digeser atau di-zoom.
            this.reviewMap = L.map(this.$refs.reviewMap, {
                zoomControl: false, dragging: false, touchZoom: false, scrollWheelZoom: false,
                doubleClickZoom: false, boxZoom: false, keyboard: false,
            });
            L.tileLayer(TILE_URL, TILE_OPTIONS).addTo(this.reviewMap);
        }
        this.reviewMap.invalidateSize();
        this.reviewMap.setView(point, 16);
    },

    submit(event) {
        if (this.submitting) {
            event.preventDefault();
            return;
        }
        if (!this.agreement) {
            event.preventDefault();
            this.errors = { ...this.errors, agreement: 'Centang pernyataan bahwa laporan ini benar.' };
            return;
        }
        this.submitting = true; // form dikirim secara normal (bukan fetch)
    },
});
