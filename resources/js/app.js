// Ikon Phosphor (sama dengan yang dipakai di Figma).
// Pakai: <i class="ph ph-fire"></i> (regular) atau <i class="ph-fill ph-house"></i> (fill).
import '@phosphor-icons/web/regular';
import '@phosphor-icons/web/fill';

// Halaman Laporan: geser chip kategori yang aktif ke tengah supaya terlihat.
document.querySelector('.filter-chip.active')?.scrollIntoView({ inline: 'center', block: 'nearest' });
