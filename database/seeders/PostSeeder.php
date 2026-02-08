<?php

namespace Database\Seeders;

use App\Models\CategoryPost;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get users (admin and guru)
        $users = User::whereIn('role', ['admin', 'guru'])->get();
        
        if ($users->isEmpty()) {
            $this->command->warn('No admin/guru users found. Please run UserSeeder first.');
            return;
        }

        // Get categories
        $categories = CategoryPost::all();
        
        if ($categories->isEmpty()) {
            $this->command->warn('No categories found. Please run CategoryPostSeeder first.');
            return;
        }

        $posts = [
            [
                'title' => 'Siswa SMK Raih Juara 1 Lomba Kompetensi Siswa Tingkat Nasional',
                'excerpt' => 'Tim siswa program keahlian RPL berhasil membawa pulang medali emas dalam ajang LKS Nasional.',
                'content' => 'Tim siswa program keahlian Rekayasa Perangkat Lunak (RPL) SMK kita berhasil meraih prestasi membanggakan dengan membawa pulang medali emas dalam ajang Lomba Kompetensi Siswa (LKS) tingkat Nasional yang diselenggarakan di Jakarta.

Keberhasilan ini merupakan hasil dari kerja keras dan dedikasi tinggi dari para siswa serta bimbingan intensif dari guru-guru pembimbing. Persiapan yang matang selama berbulan-bulan akhirnya membuahkan hasil yang manis.

Kepala sekolah menyampaikan apresiasi yang setinggi-tingginya kepada seluruh tim yang telah berjuang keras demi mengharumkan nama sekolah di kancah nasional.',
                'status' => 'published',
                'days_ago' => 1,
            ],
            [
                'title' => 'Pendaftaran Siswa Baru Tahun Ajaran 2024/2025 Telah Dibuka',
                'excerpt' => 'Informasi lengkap mengenai persyaratan dan jadwal pendaftaran siswa baru.',
                'content' => 'Pendaftaran siswa baru untuk Tahun Ajaran 2024/2025 telah resmi dibuka. Calon siswa dapat mendaftar secara online melalui website resmi sekolah atau datang langsung ke kampus.

Persyaratan pendaftaran:
1. Fotokopi ijazah SMP/sederajat
2. Fotokopi SKHUN
3. Fotokopi kartu keluarga
4. Pas foto 3x4 sebanyak 4 lembar
5. Mengisi formulir pendaftaran

Jadwal pendaftaran dibuka mulai tanggal 1 Mei hingga 30 Juni 2024. Tes seleksi akan dilaksanakan pada minggu pertama bulan Juli.',
                'status' => 'published',
                'days_ago' => 3,
            ],
            [
                'title' => 'Pelaksanaan Ujian Praktik Kejuruan untuk Kelas XII',
                'excerpt' => 'Jadwal dan ketentuan pelaksanaan UPK untuk siswa kelas XII semua jurusan.',
                'content' => 'Ujian Praktik Kejuruan (UPK) untuk siswa kelas XII akan dilaksanakan pada bulan Februari 2024. Ujian ini merupakan salah satu syarat kelulusan yang wajib diikuti oleh seluruh siswa kelas XII.

Jadwal pelaksanaan:
- Jurusan RPL: 5-7 Februari 2024
- Jurusan TKJ: 8-10 Februari 2024
- Jurusan Multimedia: 12-14 Februari 2024

Siswa diwajibkan hadir 30 menit sebelum ujian dimulai dengan membawa kartu peserta ujian dan alat tulis.',
                'status' => 'published',
                'days_ago' => 5,
            ],
            [
                'title' => 'Kunjungan Industri ke PT. Tech Indonesia',
                'excerpt' => 'Siswa berkesempatan melihat langsung proses produksi dan operasional perusahaan teknologi.',
                'content' => 'Dalam rangka meningkatkan wawasan dan pengetahuan siswa tentang dunia industri, sekolah mengadakan program kunjungan industri ke PT. Tech Indonesia yang berlokasi di kawasan industri Cikarang.

Kunjungan ini diikuti oleh 120 siswa dari jurusan RPL dan TKJ. Selama kunjungan, siswa mendapat kesempatan untuk melihat langsung proses pengembangan software dan infrastruktur IT yang digunakan oleh perusahaan.

Program ini diharapkan dapat memberikan gambaran nyata tentang dunia kerja dan memotivasi siswa untuk terus meningkatkan kompetensi mereka.',
                'status' => 'published',
                'days_ago' => 7,
            ],
            [
                'title' => 'Workshop Pengembangan Web Modern untuk Guru',
                'excerpt' => 'Pelatihan pengembangan web menggunakan teknologi terkini untuk para guru.',
                'content' => 'Sekolah mengadakan workshop pengembangan web modern untuk para guru, khususnya guru produktif jurusan teknologi informasi. Workshop ini bertujuan untuk meningkatkan kompetensi guru dalam mengajarkan materi yang relevan dengan kebutuhan industri saat ini.

Materi yang dibahas meliputi:
- HTML5 dan CSS3 Modern
- JavaScript ES6+
- Framework Laravel
- Deployment dan DevOps dasar

Workshop berlangsung selama 3 hari dengan instruktur dari praktisi industri.',
                'status' => 'published',
                'days_ago' => 10,
            ],
            [
                'title' => 'Pengumuman Libur Semester Genap',
                'excerpt' => 'Informasi jadwal libur semester genap tahun ajaran 2023/2024.',
                'content' => 'Diberitahukan kepada seluruh siswa, orang tua/wali, dan civitas akademika bahwa libur semester genap tahun ajaran 2023/2024 akan berlangsung mulai tanggal 15 Juni hingga 14 Juli 2024.

Kegiatan belajar mengajar akan dimulai kembali pada tanggal 15 Juli 2024. Siswa diwajibkan hadir untuk mengikuti Masa Pengenalan Lingkungan Sekolah (MPLS) bagi kelas X dan orientasi tahun ajaran baru untuk kelas XI dan XII.

Selama masa libur, kantor sekolah tetap buka pada hari kerja dengan jam operasional terbatas.',
                'status' => 'published',
                'days_ago' => 12,
            ],
            [
                'title' => 'Prestasi Gemilang Tim Futsal di Turnamen Antar SMK',
                'excerpt' => 'Tim futsal sekolah berhasil meraih posisi runner-up dalam turnamen tingkat kota.',
                'content' => 'Tim futsal SMK kita berhasil menorehkan prestasi membanggakan dengan meraih posisi runner-up dalam Turnamen Futsal Antar SMK tingkat Kota. Pertandingan final berlangsung sengit dengan skor akhir 3-4.

Meskipun tidak berhasil menjadi juara, pencapaian ini menunjukkan semangat sportivitas dan kerja sama tim yang baik. Seluruh pemain mendapatkan apresiasi dari sekolah atas dedikasi dan kerja keras mereka selama turnamen.

Pembina ekstrakurikuler futsal menyampaikan bahwa tim akan terus berlatih untuk persiapan turnamen mendatang.',
                'status' => 'published',
                'days_ago' => 14,
            ],
            [
                'title' => 'Peluncuran Sistem E-Learning Baru',
                'excerpt' => 'Sekolah meluncurkan platform pembelajaran online yang lebih modern dan interaktif.',
                'content' => 'Dalam upaya meningkatkan kualitas pembelajaran, sekolah meluncurkan sistem e-learning baru yang lebih modern dan interaktif. Platform ini dapat diakses melalui website sekolah atau aplikasi mobile.

Fitur-fitur unggulan:
- Video pembelajaran interaktif
- Kuis online dengan feedback langsung
- Forum diskusi per mata pelajaran
- Sistem pengumpulan tugas terintegrasi
- Notifikasi jadwal dan pengumuman

Siswa dapat mengakses platform menggunakan NIS sebagai username.',
                'status' => 'published',
                'days_ago' => 16,
            ],
            [
                'title' => 'Seminar Karir dan Prospek Kerja di Era Digital',
                'excerpt' => 'Seminar motivasi dan pengenalan karir untuk siswa kelas XII.',
                'content' => 'Dalam rangka mempersiapkan siswa menghadapi dunia kerja, sekolah mengadakan seminar karir dengan tema "Prospek Kerja di Era Digital". Seminar ini menghadirkan pembicara dari berbagai perusahaan teknologi terkemuka.

Materi yang disampaikan meliputi:
- Tren pekerjaan di bidang IT
- Skill yang dibutuhkan industry
- Tips mempersiapkan CV dan portfolio
- Pengalaman interview kerja

Acara diikuti oleh seluruh siswa kelas XII dan berjalan dengan sangat antusias.',
                'status' => 'published',
                'days_ago' => 18,
            ],
            [
                'title' => 'Penyerahan Beasiswa Prestasi Akademik',
                'excerpt' => '25 siswa berprestasi menerima beasiswa untuk mendukung pendidikan mereka.',
                'content' => 'Sebanyak 25 siswa berprestasi menerima beasiswa prestasi akademik dari yayasan pendidikan. Beasiswa ini diberikan kepada siswa dengan prestasi akademik dan non-akademik terbaik.

Beasiswa meliputi:
- Biaya SPP selama satu semester
- Perlengkapan sekolah
- Buku pelajaran

Kepala sekolah berharap para penerima beasiswa dapat terus mempertahankan prestasi dan menjadi teladan bagi siswa lainnya.',
                'status' => 'published',
                'days_ago' => 20,
            ],
            [
                'title' => 'Peringatan Hari Guru Nasional',
                'excerpt' => 'Rangkaian kegiatan memperingati Hari Guru Nasional dengan berbagai acara.',
                'content' => 'Dalam rangka memperingati Hari Guru Nasional, sekolah mengadakan berbagai rangkaian kegiatan untuk mengapresiasi dedikasi para guru. Acara dimulai dengan upacara bendera dan dilanjutkan dengan pemberian penghargaan kepada guru teladan.

Rangkaian kegiatan:
- Upacara peringatan Hari Guru
- Penghargaan guru teladan
- Pentas seni dari siswa
- Lomba menulis surat untuk guru
- Makan bersama

Seluruh siswa dan guru terlibat aktif dalam memeriahkan acara ini.',
                'status' => 'published',
                'days_ago' => 22,
            ],
            [
                'title' => 'Renovasi Laboratorium Komputer Selesai',
                'excerpt' => 'Laboratorium komputer telah direnovasi dengan peralatan terbaru.',
                'content' => 'Proyek renovasi laboratorium komputer akhirnya selesai setelah proses pengerjaan selama dua bulan. Laboratorium kini dilengkapi dengan 40 unit komputer terbaru dengan spesifikasi tinggi.

Fasilitas baru meliputi:
- 40 unit PC dengan processor Core i7
- Monitor 24 inch Full HD
- Meja dan kursi ergonomis
- AC sentral
- Proyektor interaktif
- Jaringan internet fiber optik

Laboratorium siap digunakan untuk menunjang kegiatan praktikum siswa.',
                'status' => 'published',
                'days_ago' => 24,
            ],
            [
                'title' => 'Kerja Sama dengan Industri untuk Program Magang',
                'excerpt' => 'Penandatanganan MoU dengan 10 perusahaan untuk program magang siswa.',
                'content' => 'Sekolah menandatangani nota kesepahaman (MoU) dengan 10 perusahaan teknologi untuk program magang siswa. Program ini memberikan kesempatan kepada siswa kelas XI dan XII untuk mendapatkan pengalaman kerja nyata di industri.

Perusahaan mitra:
- PT Tech Indonesia
- Startup Digital Nusantara
- CV Solusi Teknologi
- PT Data Prima
- Dan 6 perusahaan lainnya

Program magang berlangsung selama 3 bulan dengan mentor dari masing-masing perusahaan.',
                'status' => 'published',
                'days_ago' => 26,
            ],
            [
                'title' => 'Olimpiade Sains Nasional Tingkat Kabupaten',
                'excerpt' => '5 siswa lolos seleksi OSN tingkat kabupaten untuk bidang komputer dan matematika.',
                'content' => 'Lima siswa SMK kita berhasil lolos seleksi Olimpiade Sains Nasional (OSN) tingkat kabupaten. Para siswa akan mewakili kabupaten dalam seleksi tingkat provinsi untuk bidang komputer dan matematika.

Siswa yang lolos:
1. Ahmad Reza - Bidang Komputer
2. Siti Fatimah - Bidang Komputer
3. Budi Santoso - Bidang Matematika
4. Dewi Lestari - Bidang Matematika
5. Rizky Pratama - Bidang Komputer

Sekolah menyediakan program pembinaan khusus untuk mempersiapkan para siswa menghadapi OSN tingkat provinsi.',
                'status' => 'published',
                'days_ago' => 28,
            ],
            [
                'title' => 'Pengumuman Jadwal UTS Semester Genap',
                'excerpt' => 'Jadwal pelaksanaan Ujian Tengah Semester Genap telah dirilis.',
                'content' => 'Diberitahukan kepada seluruh siswa bahwa Ujian Tengah Semester (UTS) Genap akan dilaksanakan mulai tanggal 10 Maret 2024. Berikut jadwal lengkap pelaksanaan UTS.

Minggu I (10-14 Maret):
- Mata pelajaran umum

Minggu II (17-21 Maret):
- Mata pelajaran produktif

Siswa diwajibkan membawa kartu peserta ujian dan alat tulis lengkap. Keterlambatan tidak ditoleransi.',
                'status' => 'published',
                'days_ago' => 30,
            ],
            [
                'title' => 'Pelaksanaan Class Meeting Semester Ganjil',
                'excerpt' => 'Berbagai lomba digelar dalam rangka class meeting akhir semester.',
                'content' => 'Class meeting semester ganjil digelar dengan berbagai perlombaan menarik. Kegiatan ini bertujuan untuk mempererat hubungan antar siswa dan mengembangkan bakat non-akademik.

Daftar lomba:
- Futsal antar kelas
- Basket 3 on 3
- E-sport Mobile Legends
- Lomba menyanyi solo
- Fashion show
- Cerdas cermat

Seluruh kelas berpartisipasi aktif dan suasana sangat meriah.',
                'status' => 'published',
                'days_ago' => 32,
            ],
            [
                'title' => 'Sosialisasi Keselamatan Berkendara untuk Siswa',
                'excerpt' => 'Kepolisian memberikan edukasi tentang keselamatan berkendara.',
                'content' => 'Bekerjasama dengan Kepolisian Resort setempat, sekolah mengadakan sosialisasi keselamatan berkendara untuk siswa. Kegiatan ini bertujuan untuk meningkatkan kesadaran siswa akan pentingnya keselamatan di jalan raya.

Materi yang disampaikan:
- Aturan lalu lintas
- Pentingnya menggunakan helm
- Bahaya berkendara sambil menggunakan HP
- Prosedur jika terjadi kecelakaan

Diharapkan siswa dapat menerapkan ilmu yang didapat dalam berkendara sehari-hari.',
                'status' => 'published',
                'days_ago' => 34,
            ],
            [
                'title' => 'Launching Majalah Sekolah Edisi Perdana',
                'excerpt' => 'Majalah sekolah "Generasi Digital" resmi diluncurkan.',
                'content' => 'Majalah sekolah dengan nama "Generasi Digital" resmi diluncurkan. Majalah ini dikelola oleh tim jurnalistik siswa dengan bimbingan guru pembina.

Konten majalah meliputi:
- Berita seputar sekolah
- Profil siswa berprestasi
- Tips dan tutorial teknologi
- Karya sastra siswa
- Info entertainment

Majalah terbit setiap bulan dan dapat diakses secara digital maupun cetak.',
                'status' => 'published',
                'days_ago' => 36,
            ],
            [
                'title' => 'Pelatihan Desain Grafis untuk Siswa Multimedia',
                'excerpt' => 'Workshop intensif desain grafis menggunakan Adobe Creative Suite.',
                'content' => 'Jurusan Multimedia mengadakan pelatihan intensif desain grafis menggunakan Adobe Creative Suite. Pelatihan berlangsung selama satu minggu dengan instruktur profesional.

Materi pelatihan:
- Adobe Photoshop tingkat lanjut
- Adobe Illustrator untuk vector art
- Adobe InDesign untuk layout
- Prinsip desain dan teori warna

Peserta mendapatkan sertifikat setelah menyelesaikan project akhir.',
                'status' => 'published',
                'days_ago' => 38,
            ],
            [
                'title' => 'Penerapan Sistem Absensi Digital',
                'excerpt' => 'Sekolah mulai menerapkan sistem absensi menggunakan QR code.',
                'content' => 'Mulai semester ini, sekolah menerapkan sistem absensi digital menggunakan QR code. Setiap siswa akan mendapatkan kartu dengan QR code unik yang harus di-scan saat masuk dan pulang sekolah.

Keunggulan sistem baru:
- Akurasi data kehadiran
- Notifikasi real-time ke orang tua
- Rekap otomatis per bulan
- Mencegah titip absen

Orang tua dapat memantau kehadiran anak melalui aplikasi mobile.',
                'status' => 'published',
                'days_ago' => 40,
            ],
            [
                'title' => 'Bakti Sosial ke Panti Asuhan',
                'excerpt' => 'Siswa mengunjungi dan memberikan bantuan ke panti asuhan.',
                'content' => 'Dalam rangka memupuk jiwa sosial, siswa mengadakan kegiatan bakti sosial ke Panti Asuhan Kasih Ibu. Kegiatan ini diikuti oleh 50 siswa dari berbagai jurusan.

Kegiatan yang dilakukan:
- Penyerahan bantuan sembako
- Membersihkan lingkungan panti
- Bermain bersama anak-anak panti
- Memberikan les pelajaran

Kegiatan berlangsung dengan penuh kehangatan dan makna.',
                'status' => 'published',
                'days_ago' => 42,
            ],
            [
                'title' => 'Kompetisi Hackathon Internal Sekolah',
                'excerpt' => '15 tim berpartisipasi dalam kompetisi coding 24 jam non-stop.',
                'content' => 'Sebanyak 15 tim berpartisipasi dalam Hackathon internal sekolah dengan tema "Solusi Digital untuk Pendidikan". Kompetisi berlangsung selama 24 jam non-stop di laboratorium komputer.

Pemenang kompetisi:
- Juara 1: Tim EduTech dengan aplikasi pembelajaran interaktif
- Juara 2: Tim SmartClass dengan sistem manajemen kelas
- Juara 3: Tim LearnHub dengan platform berbagi materi

Semua peserta mendapatkan sertifikat dan merchandise sekolah.',
                'status' => 'published',
                'days_ago' => 44,
            ],
            [
                'title' => 'Penanaman Pohon di Lingkungan Sekolah',
                'excerpt' => 'Kegiatan penghijauan dalam rangka Hari Lingkungan Hidup.',
                'content' => 'Dalam rangka memperingati Hari Lingkungan Hidup, sekolah mengadakan kegiatan penanaman pohon di area sekolah. Sebanyak 100 bibit pohon produktif ditanam oleh siswa dan guru.

Jenis pohon yang ditanam:
- Pohon mangga
- Pohon jambu
- Pohon rambutan
- Pohon ketapang

Kegiatan ini diharapkan dapat meningkatkan kesadaran siswa akan pentingnya menjaga lingkungan.',
                'status' => 'published',
                'days_ago' => 46,
            ],
            [
                'title' => 'Kunjungan Pejabat Dinas Pendidikan',
                'excerpt' => 'Kepala Dinas Pendidikan melakukan kunjungan kerja ke sekolah.',
                'content' => 'Kepala Dinas Pendidikan Kabupaten melakukan kunjungan kerja ke sekolah dalam rangka monitoring pelaksanaan kurikulum merdeka. Kunjungan berlangsung selama satu hari penuh.

Agenda kunjungan:
- Presentasi profil sekolah
- Kunjungan ke laboratorium
- Dialog dengan guru dan siswa
- Penandatanganan buku tamu

Kepala Dinas memberikan apresiasi atas prestasi dan inovasi pembelajaran yang dilakukan sekolah.',
                'status' => 'published',
                'days_ago' => 48,
            ],
            [
                'title' => 'Festival Budaya Nusantara',
                'excerpt' => 'Siswa menampilkan keberagaman budaya Indonesia melalui berbagai pertunjukan.',
                'content' => 'Festival Budaya Nusantara digelar meriah di halaman sekolah. Siswa dari berbagai daerah menampilkan kebudayaan masing-masing melalui tarian, musik, dan kuliner tradisional.

Highlight acara:
- Tari Saman dari Aceh
- Tari Jaipong dari Jawa Barat
- Musik Angklung
- Pameran batik
- Bazar kuliner nusantara

Festival ini bertujuan untuk melestarikan budaya dan mempererat persatuan.',
                'status' => 'published',
                'days_ago' => 50,
            ],
            [
                'title' => 'Webinar Literasi Digital untuk Orang Tua',
                'excerpt' => 'Edukasi tentang pengawasan penggunaan gadget anak di era digital.',
                'content' => 'Sekolah mengadakan webinar untuk orang tua siswa dengan tema "Literasi Digital: Peran Orang Tua dalam Mengawasi Penggunaan Gadget Anak". Webinar diikuti oleh lebih dari 200 orang tua.

Materi yang dibahas:
- Bahaya konten negatif di internet
- Pengaturan parental control
- Tanda-tanda kecanduan gadget
- Komunikasi efektif dengan anak
- Aplikasi edukasi yang direkomendasikan

Narasumber adalah psikolog anak dan praktisi pendidikan digital.',
                'status' => 'published',
                'days_ago' => 52,
            ],
            [
                'title' => 'Try Out UNBK untuk Kelas XII',
                'excerpt' => 'Pelaksanaan try out UNBK sebagai persiapan ujian nasional.',
                'content' => 'Sekolah mengadakan try out Ujian Nasional Berbasis Komputer (UNBK) untuk siswa kelas XII. Try out ini bertujuan untuk mengukur kesiapan siswa menghadapi ujian nasional sesungguhnya.

Jadwal try out:
- Bahasa Indonesia: Senin
- Matematika: Selasa
- Bahasa Inggris: Rabu
- Mata Pelajaran Produktif: Kamis

Hasil try out akan digunakan sebagai bahan evaluasi dan pendalaman materi.',
                'status' => 'published',
                'days_ago' => 54,
            ],
            [
                'title' => 'Pembentukan Tim Robotika Sekolah',
                'excerpt' => 'Ekstrakurikuler robotika resmi dibentuk dengan target olimpiade nasional.',
                'content' => 'Sekolah resmi membentuk tim robotika sebagai bagian dari program pengembangan bakat siswa di bidang teknologi. Tim ini akan dibina untuk mengikuti berbagai kompetisi robotika.

Program kerja tim:
- Pelatihan dasar elektronika
- Pemrograman Arduino dan Raspberry Pi
- Desain dan konstruksi robot
- Persiapan kompetisi
- Proyek inovasi

Pendaftaran anggota tim dibuka untuk siswa kelas X dan XI semua jurusan.',
                'status' => 'published',
                'days_ago' => 56,
            ],
            [
                'title' => 'Penghargaan Sekolah Adiwiyata',
                'excerpt' => 'Sekolah meraih penghargaan Adiwiyata tingkat kabupaten.',
                'content' => 'Atas komitmen dalam pengelolaan lingkungan hidup, sekolah berhasil meraih penghargaan Adiwiyata tingkat Kabupaten. Penghargaan diserahkan langsung oleh Bupati dalam acara peringatan Hari Lingkungan Hidup.

Program unggulan yang dinilai:
- Bank sampah sekolah
- Taman toga
- Pengelolaan air hujan
- Kampanye bebas plastik
- Komposting

Penghargaan ini menjadi motivasi untuk terus meningkatkan kesadaran lingkungan.',
                'status' => 'published',
                'days_ago' => 58,
            ],
            [
                'title' => 'Penyuluhan Kesehatan Reproduksi Remaja',
                'excerpt' => 'Puskesmas memberikan edukasi kesehatan reproduksi untuk siswa.',
                'content' => 'Bekerjasama dengan Puskesmas setempat, sekolah mengadakan penyuluhan kesehatan reproduksi untuk siswa kelas XI. Materi disampaikan oleh dokter dan bidan terlatih.

Topik yang dibahas:
- Perubahan fisik masa remaja
- Kesehatan reproduksi
- Bahaya pergaulan bebas
- HIV/AIDS dan penyakit menular
- Konsultasi kesehatan

Siswa sangat antusias mengikuti sesi tanya jawab dengan narasumber.',
                'status' => 'published',
                'days_ago' => 60,
            ],
        ];

        foreach ($posts as $postData) {
            $category = $categories->random();
            $user = $users->random();
            
            Post::create([
                'user_id' => $user->id,
                'category_post_id' => $category->id,
                'title' => $postData['title'],
                'slug' => Str::slug($postData['title']),
                'excerpt' => $postData['excerpt'],
                'content' => $postData['content'],
                'status' => $postData['status'],
                'published_at' => now()->subDays($postData['days_ago']),
                'created_at' => now()->subDays($postData['days_ago']),
                'updated_at' => now()->subDays($postData['days_ago']),
            ]);
        }
    }
}
