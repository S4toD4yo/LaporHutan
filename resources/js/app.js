// Ikon Phosphor (sama dengan yang dipakai di Figma).
// Pakai: <i class="ph ph-fire"></i> (regular) atau <i class="ph-fill ph-house"></i> (fill).
import '@phosphor-icons/web/regular';
import '@phosphor-icons/web/fill';

import Alpine from 'alpinejs';
import reportForm from './report-form';
import reportMap from './report-map';

Alpine.data('reportForm', reportForm);
Alpine.data('reportMap', reportMap);
window.Alpine = Alpine;
Alpine.start();

// Halaman Laporan: geser chip kategori yang aktif ke tengah supaya terlihat.
document.querySelector('.filter-chip.active')?.scrollIntoView({ inline: 'center', block: 'nearest' });
