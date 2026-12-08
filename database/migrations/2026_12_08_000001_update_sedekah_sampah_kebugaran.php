<?php

use App\Models\Program;
use Illuminate\Database\Migrations\Migration;

/**
 * Sedekah Sampah buka kembali setiap Ahad dengan layanan baru Pemeriksaan Kebugaran gratis.
 * Sumber: poster dan keterangan resmi yang diterima 8 Desember 2026.
 */
return new class extends Migration
{
    public function up(): void
    {
        Program::where('slug', 'sedekah-sampah')->first()?->update([
            'tagline' => 'Pilah, bawa, sedekahkan. Kini ada pemeriksaan kebugaran gratis.',
            'schedule' => 'Setiap Ahad, 08.00 sampai 11.00 WITA',
            'location' => "Halaman Masjid Imam Syafi'i Banjarmasin, Jl. AMD XII, Pemurus Dalam, Banjarmasin Selatan",
            'body' => '<h3>Layanan baru: Pemeriksaan Kebugaran gratis</h3>'
                .'<ul><li>Pukul 09.00 sampai 11.00 WITA, bersamaan dengan stand Sedekah Sampah.</li>'
                .'<li>Memakai alat timbang <em>inner scan</em>.</li>'
                .'<li>Usia minimal 18 tahun.</li>'
                .'<li>Untuk laki-laki dan perempuan, tempatnya terpisah.</li></ul>'
                .'<p>Manfaatnya: menjaga lingkungan, mendukung kegiatan masjid, dan meningkatkan kesadaran kesehatan.</p>',
            'poster' => 'programs/sedekah-sampah-kebugaran.jpg',
            'poster_alt' => "Poster Masjid Imam Syafi'i Banjarmasin: Buka stand kembali setiap Ahad, Sedekah Sampah (pilah, bawa, sedekahkan) dan layanan baru Pemeriksaan Kebugaran pukul 09.00 sampai 11.00. Setiap Ahad 08.00 sampai 11.00 WITA di halaman masjid. Pusat informasi 0811 500 822.",
            'source' => 'Poster resmi Sedekah Sampah dan Pemeriksaan Kebugaran, diterima 8 Des 2026',
        ]);
    }

    public function down(): void {}
};
