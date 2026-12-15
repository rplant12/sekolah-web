<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Data contoh (placeholder). Semua bisa diubah/dihapus lewat Panel Admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $ts = ['created_at' => $now, 'updated_at' => $now];

        DB::table('jadwal_pelajaran')->insert([
            ['hari' => 'Senin', 'jam_mulai' => '07:30', 'jam_selesai' => '09:00', 'mata_pelajaran' => 'Pemrograman Web & Mobile', 'guru' => 'Rian Hidayat, S.Kom', 'kelas' => 'X RPL 1', 'jurusan' => 'RPL', 'ruangan' => 'Lab Komputer 1'] + $ts,
            ['hari' => 'Senin', 'jam_mulai' => '09:15', 'jam_selesai' => '10:45', 'mata_pelajaran' => 'Basis Data', 'guru' => 'Rian Hidayat, S.Kom', 'kelas' => 'X RPL 1', 'jurusan' => 'RPL', 'ruangan' => 'Lab Komputer 1'] + $ts,
            ['hari' => 'Selasa', 'jam_mulai' => '07:30', 'jam_selesai' => '09:30', 'mata_pelajaran' => 'Administrasi Infrastruktur Jaringan', 'guru' => 'Deni Prasetyo, M.T', 'kelas' => 'XI TJKT 1', 'jurusan' => 'TJKT', 'ruangan' => 'Lab Jaringan'] + $ts,
            ['hari' => 'Rabu', 'jam_mulai' => '07:30', 'jam_selesai' => '09:30', 'mata_pelajaran' => 'Desain Komposisi & Vektor', 'guru' => 'Maya Indah, S.Sn', 'kelas' => 'X DKV 1', 'jurusan' => 'DKV', 'ruangan' => 'Studio Multimedia'] + $ts,
            ['hari' => 'Kamis', 'jam_mulai' => '09:45', 'jam_selesai' => '11:45', 'mata_pelajaran' => 'Teknik Kamera & Tata Suara', 'guru' => 'Fajar Pratama, S.Tr.Sn', 'kelas' => 'X PSPT 1', 'jurusan' => 'PSPT', 'ruangan' => 'Studio Broadcast'] + $ts,
        ]);

        DB::table('pkl_mitra')->insert([
            ['nama_mitra' => 'Contoh Mitra Jaringan & Telekomunikasi', 'bidang' => 'Telekomunikasi & Jaringan', 'deskripsi' => 'Data contoh. Tambahkan mitra asli melalui panel admin.', 'jurusan' => 'TJKT', 'lokasi' => 'Kota Bogor'] + $ts,
            ['nama_mitra' => 'Contoh Mitra Software House', 'bidang' => 'Teknologi Informasi & Software', 'deskripsi' => 'Data contoh. Tambahkan mitra asli melalui panel admin.', 'jurusan' => 'RPL', 'lokasi' => 'Kota Bogor'] + $ts,
            ['nama_mitra' => 'Contoh Mitra Kreatif & Media', 'bidang' => 'Industri Kreatif & Desain', 'deskripsi' => 'Data contoh. Tambahkan mitra asli melalui panel admin.', 'jurusan' => 'DKV, PSPT', 'lokasi' => 'Kabupaten Bogor'] + $ts,
        ]);

        DB::table('bk_konselor')->insert([
            ['nama' => 'Konselor 1, S.Pd', 'jabatan' => 'Koordinator Layanan BK', 'urutan' => 1] + $ts,
            ['nama' => 'Konselor 2, S.Pd', 'jabatan' => 'Guru BK Bidang Karir', 'urutan' => 2] + $ts,
            ['nama' => 'Konselor 3, S.Psi', 'jabatan' => 'Guru BK Bidang Akademik & Karakter', 'urutan' => 3] + $ts,
        ]);

        DB::table('bk_layanan')->insert([
            ['judul' => 'Konseling Individu', 'kategori' => 'Layanan', 'deskripsi' => 'Konsultasi pribadi dengan Guru BK secara rahasia untuk masalah belajar, karir, maupun pribadi.', 'urutan' => 1] + $ts,
            ['judul' => 'Bimbingan Karir', 'kategori' => 'Bimbingan', 'deskripsi' => 'Pemetaan minat, bakat, dan arahan karir atau studi lanjut sesuai program keahlian.', 'urutan' => 2] + $ts,
            ['judul' => 'Bimbingan Kelompok', 'kategori' => 'Program', 'deskripsi' => 'Kegiatan kelompok untuk membangun kepercayaan diri, komunikasi, dan kerja sama.', 'urutan' => 3] + $ts,
        ]);

        DB::table('bkk_lowongan')->insert([
            ['posisi' => 'Junior Web Programmer', 'perusahaan' => 'PT Contoh Digital', 'tipe' => 'Full Time', 'lokasi' => 'Bogor / Hybrid', 'deskripsi' => 'Menguasai PHP, MySQL, dan JavaScript. Terbuka untuk fresh graduate.', 'batas_akhir' => now()->addDays(30)->toDateString(), 'aktif' => true] + $ts,
            ['posisi' => 'Network & Helpdesk Support', 'perusahaan' => 'PT Contoh Jaringan', 'tipe' => 'Full Time', 'lokasi' => 'Jakarta Selatan', 'deskripsi' => 'Troubleshooting jaringan LAN, konfigurasi router MikroTik, dan instalasi OS.', 'batas_akhir' => now()->addDays(45)->toDateString(), 'aktif' => true] + $ts,
            ['posisi' => 'Graphic Designer & Video Creator', 'perusahaan' => 'Contoh Creative Studio', 'tipe' => 'Kontrak', 'lokasi' => 'Kota Bogor', 'deskripsi' => 'Menguasai Adobe Photoshop, Illustrator, dan Premiere Pro.', 'batas_akhir' => now()->addDays(20)->toDateString(), 'aktif' => true] + $ts,
        ]);

        DB::table('bkk_agenda')->insert([
            ['judul' => 'Campus Hiring (contoh)', 'tanggal' => now()->addDays(25)->toDateString(), 'tempat' => 'Aula Sekolah', 'keterangan' => 'Khusus jurusan RPL & TJKT.'] + $ts,
            ['judul' => 'Walk-in Interview (contoh)', 'tanggal' => now()->addDays(32)->toDateString(), 'tempat' => 'Ruang BKK', 'keterangan' => 'Khusus jurusan DKV & PSPT.'] + $ts,
        ]);

        DB::table('bkk_testimoni')->insert([
            ['nama' => 'Alumni Contoh 1', 'keterangan' => 'Alumni RPL - Web Developer', 'kutipan' => 'Bimbingan BKK dan kurikulum yang relevan membantu saya diterima bekerja sebelum wisuda.'] + $ts,
            ['nama' => 'Alumni Contoh 2', 'keterangan' => 'Alumni TJKT - Network Specialist', 'kutipan' => 'Sertifikasi kompetensi dari sekolah sangat dihargai oleh perusahaan tempat saya bekerja.'] + $ts,
        ]);

        DB::table('program_jepang')->insert([
            'judul' => 'Program Tokutei Ginou & Magang Industri Jepang',
            'deskripsi_hero' => 'Jembatan karir global bagi siswa dan alumni untuk bekerja di industri teknologi dan manufaktur Jepang dengan visa resmi dan perlindungan ketenagakerjaan.',
            'durasi' => '3 s/d 5 Tahun',
            'jurusan_terbuka' => 'RPL, TJKT, DKV, PSPT',
            'gaji' => 'Sesuai standar industri Jepang',
            'lokasi' => 'Tokyo & Kanagawa',
            'tentang' => 'Program akselerasi karir internasional bekerja sama dengan Lembaga Pengirim berizin Kemenaker RI dan perusahaan di Jepang. (Data contoh, ubah lewat panel admin.)',
            'tujuan' => "Menyiapkan lulusan vokasi yang berdaya saing internasional.\nMemberikan pengalaman kerja nyata dengan teknologi mutakhir.\nMembangun kemandirian finansial dan transfer teknologi ke tanah air.",
            'persyaratan' => "Siswa tingkat akhir atau alumni.\nUsia minimal 18 tahun saat keberangkatan.\nSehat jasmani dan rohani.\nKomitmen mempelajari bahasa dan budaya Jepang.\nSurat izin dari orang tua/wali.",
            'pelatihan' => 'Pelatihan intensif 4-6 bulan meliputi bahasa Jepang dasar, percakapan harian, budaya disiplin kerja Jepang, dan simulasi wawancara.',
            'tahapan' => "Pendaftaran berkas & wawancara awal\nMedical Check Up\nPelatihan bahasa Jepang\nWawancara dengan perusahaan Jepang\nPengurusan COE & visa kerja\nKeberangkatan",
            'perusahaan_tujuan' => 'Konsorsium perusahaan IT & otomasi di Jepang (isi dengan data resmi).',
            'faq' => "Apakah ada potongan biaya bagi siswa berprestasi? | Isi sesuai kebijakan sekolah.\nBerapa perkiraan penghasilan bulanan? | Isi sesuai informasi resmi dari lembaga pengirim.",
            'whatsapp' => '6281200000000',
        ] + $ts);

        DB::table('ppdb_gelombang')->insert([
            ['nama' => 'Gelombang 1', 'tahun_ajaran' => '2027/2028', 'tanggal_mulai' => now()->toDateString(), 'tanggal_selesai' => now()->addMonths(2)->toDateString(), 'kuota' => 150, 'keterangan' => 'Pendaftaran gelombang pertama.', 'aktif' => true] + $ts,
        ]);
    }

    public function down(): void
    {
        foreach (['jadwal_pelajaran', 'pkl_mitra', 'bk_konselor', 'bk_layanan', 'bkk_lowongan', 'bkk_agenda', 'bkk_testimoni', 'program_jepang', 'ppdb_gelombang'] as $t) {
            DB::table($t)->truncate();
        }
    }
};
