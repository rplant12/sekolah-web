<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jurusan', function (Blueprint $table) {
            $table->string('slug', 100)->nullable()->unique()->after('singkatan');
            $table->longText('deskripsi_lengkap')->nullable()->after('deskripsi');
            $table->json('kompetensi')->nullable()->after('deskripsi_lengkap');
            $table->json('prospek_karier')->nullable()->after('kompetensi');
        });

        // Konten awal agar /jurusan/rpl, /jurusan/tjkt, /jurusan/dkv dan
        // /jurusan/pspt langsung bisa dibuka. Bisa diedit lewat Panel Admin.
        $konten = [
            'RPL' => [
                'slug' => 'rpl',
                'deskripsi_lengkap' => 'Program Keahlian Rekayasa Perangkat Lunak (RPL) membekali siswa dengan kemampuan merancang, membangun, menguji, dan memelihara perangkat lunak. Pembelajaran difokuskan pada pengembangan web modern, aplikasi mobile, basis data, algoritma, serta kolaborasi tim menggunakan praktik industri seperti Git dan DevOps.',
                'kompetensi' => [
                    'Membangun aplikasi web responsif dengan HTML, CSS, JavaScript, dan framework modern',
                    'Mengembangkan aplikasi mobile Android/iOS menggunakan Flutter atau Kotlin',
                    'Merancang dan mengelola basis data relasional maupun NoSQL',
                    'Menerapkan Object-Oriented Programming dan pola desain perangkat lunak',
                    'Menggunakan Git untuk kontrol versi dan kolaborasi pengembangan tim',
                    'Melakukan pengujian perangkat lunak (unit test, integrasi, dan QA)',
                    'Memahami dasar DevOps, CI/CD, dan deployment aplikasi ke cloud',
                ],
                'prospek_karier' => [
                    'Frontend / Backend Web Developer',
                    'Mobile Application Developer',
                    'Software Engineer / Programmer',
                    'Database Administrator',
                    'UI/UX Implementer',
                    'QA Engineer & Software Tester',
                    'DevOps Engineer (junior)',
                    'Freelance developer & wirausaha digital',
                ],
            ],
            'TJKT' => [
                'slug' => 'tjkt',
                'deskripsi_lengkap' => 'Program Keahlian Teknik Jaringan Komputer & Telekomunikasi (TJKT) menyiapkan siswa menjadi tenaga ahli di bidang infrastruktur jaringan dan sistem. Siswa mempelajari instalasi jaringan, administrasi server, routing dan switching, fiber optik, virtualisasi, cloud computing, serta keamanan jaringan.',
                'kompetensi' => [
                    'Instalasi, konfigurasi, dan troubleshooting jaringan komputer (LAN/WAN)',
                    'Administrasi server Windows dan Linux',
                    'Konfigurasi routing & switching menggunakan Cisco dan MikroTik',
                    'Instalasi dan pengukuran jaringan fiber optik',
                    'Virtualisasi server dan pemanfaatan layanan cloud',
                    'Implementasi keamanan jaringan, firewall, dan VPN',
                    'Monitoring performa jaringan dan dokumentasi infrastruktur',
                ],
                'prospek_karier' => [
                    'Network Administrator',
                    'System Administrator',
                    'Network Engineer',
                    'MikroTik Certified Technician',
                    'Cloud Support Engineer',
                    'IT Support / Helpdesk',
                    'Cyber Security Analyst (junior)',
                    'Fiber Optic Technician',
                ],
            ],
            'DKV' => [
                'slug' => 'dkv',
                'deskripsi_lengkap' => 'Program Keahlian Desain Komunikasi Visual (DKV) mengembangkan kreativitas siswa dalam menyampaikan pesan visual. Materi mencakup desain grafis, tipografi, ilustrasi digital, identitas merek, desain kemasan, UI/UX, motion graphic, dan produksi konten kreatif untuk media cetak maupun digital.',
                'kompetensi' => [
                    'Menguasai prinsip desain grafis, warna, dan tipografi',
                    'Menggunakan Adobe Photoshop, Illustrator, dan InDesign',
                    'Membuat ilustrasi vektor dan desain 3D dasar',
                    'Merancang identitas visual dan sistem branding',
                    'Mendesain kemasan produk dan materi promosi',
                    'Merancang antarmuka aplikasi (UI/UX design)',
                    'Memproduksi motion graphic dan konten media sosial',
                ],
                'prospek_karier' => [
                    'Graphic Designer',
                    'Brand Identity Designer',
                    'UI/UX Designer',
                    'Illustrator Digital',
                    'Packaging Designer',
                    'Motion Graphic Designer',
                    'Content Creator',
                    'Art Director (junior)',
                ],
            ],
            'PSPT' => [
                'slug' => 'pspt',
                'deskripsi_lengkap' => 'Program Keahlian Penyiaran dan Perfilman Televisi (PSPT) membekali siswa dengan keterampilan produksi audio visual. Siswa belajar sinematografi, penulisan skenario, editing video, produksi audio, teknik siaran, dan manajemen produksi acara, termasuk live streaming.',
                'kompetensi' => [
                    'Memproduksi program siaran televisi, radio, dan platform digital',
                    'Menguasai teknik sinematografi, framing, dan pencahayaan',
                    'Menulis skenario, storyboard, dan naskah siaran',
                    'Mengedit video dengan Adobe Premiere dan After Effects',
                    'Melakukan produksi audio, mixing, dan mastering dasar',
                    'Menguasai teknik presentasi, broadcasting, dan MC',
                    'Menangani produksi live streaming dan manajemen acara',
                ],
                'prospek_karier' => [
                    'Video Editor',
                    'Cinematographer / Kameramen',
                    'Broadcast Technician',
                    'Content Producer',
                    'Presenter / Master of Ceremony',
                    'Live Streaming Operator',
                    'Sound Engineer',
                    'Production Assistant',
                ],
            ],
        ];

        foreach ($konten as $singkatan => $data) {
            DB::table('jurusan')
                ->where('singkatan', $singkatan)
                ->update([
                    'slug' => $data['slug'],
                    'deskripsi_lengkap' => $data['deskripsi_lengkap'],
                    'kompetensi' => json_encode($data['kompetensi'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'prospek_karier' => json_encode($data['prospek_karier'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'updated_at' => now(),
                ]);
        }

        // Jika ada jurusan lain yang dibuat sebelumnya, tetap beri slug unik.
        $rows = DB::table('jurusan')->whereNull('slug')->orderBy('id')->get();

        foreach ($rows as $row) {
            DB::table('jurusan')->where('id', $row->id)->update([
                'slug' => Str::slug($row->nama_jurusan) . '-' . $row->id,
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('jurusan', function (Blueprint $table) {
            $table->dropColumn([
                'slug',
                'deskripsi_lengkap',
                'kompetensi',
                'prospek_karier',
            ]);
        });
    }
};
