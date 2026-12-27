<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Pengguna;
use App\Models\Pesan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Ulasan;
use App\Models\Umkm;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Administrator Platform
        Pengguna::create([
            'nama' => 'Administrator JajanRia',
            'email' => 'admin@jajanria.test',
            'password' => 'password',
            'role' => 'admin',
            'status_verifikasi' => 'terverifikasi',
        ]);

        // 2. Akun Pengunjung (Mahasiswa / Sivitas Akademika)
        $pengunjung1 = Pengguna::create([
            'nama' => "Muhammad Rifa'a",
            'email' => 'pengunjung1@jajanria.test',
            'password' => 'password',
            'role' => 'pengunjung',
            'status_verifikasi' => 'terverifikasi',
        ]);

        $pengunjung2 = Pengguna::create([
            'nama' => 'Nadira Ramadhani',
            'email' => 'pengunjung2@jajanria.test',
            'password' => 'password',
            'role' => 'pengunjung',
            'status_verifikasi' => 'terverifikasi',
        ]);

        $pengunjung3 = Pengguna::create([
            'nama' => 'Karin Azrika',
            'email' => 'pengunjung3@jajanria.test',
            'password' => 'password',
            'role' => 'pengunjung',
            'status_verifikasi' => 'terverifikasi',
        ]);

        // 3. Kategori Menu Kuliner
        $kategoriList = [
            'Makanan Berat',
            'Camilan',
            'Minuman',
            'Kopi',
            'Tradisional',
        ];

        $kat = [];
        foreach ($kategoriList as $nama) {
            $k = Kategori::create([
                'nama_kategori' => $nama,
            ]);
            $kat[$nama] = $k->id_kategori;
        }

        $u = fn (string $id) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w=800&q=80";
        $buktiDemo = 'img/bukti-transfer-demo.png';

        // 4. Data Mitra UMKM & Katalog Menu (Deskripsi Logis, Akademis, dan Berbasis Value Marketing)
        $lapakData = [
            [
                'nama' => 'Warung Bu Tris',
                'area' => 'Kantin Gedung Utama',
                'lokasi' => 'Kantin Gedung Utama Lt. 1, Polibatam',
                'kontak' => '081270019283',
                'foto' => 'img/nasi-goreng.jpg',
                'status' => 'terverifikasi',
                'deskripsi' => 'Penyedia hidangan rumahan dan paket nasi hangat dengan cita rasa gurih seimbang, porsi mengenyangkan, serta harga ramah mahasiswa untuk menunjang kebutuhan makan harian di sela jadwal perkuliahan.',
                'menu' => [
                    [
                        'Ayam Geprek Sambal Korek',
                        'Makanan Berat',
                        15000,
                        'Potongan ayam goreng tepung bertekstur renyah di luar dan empuk di dalam, dipadukan dengan sambal korek cabai rawit segar beraroma bawang putih yang menggugah selera. Disajikan bersama nasi putih hangat dan lalapan sebagai pilihan makan siang praktis sekaligus mengenyangkan.',
                        $u('1626082927389-6cd097cdc6ec'),
                        true,
                        10,
                    ],
                    [
                        'Nasi Goreng Spesial',
                        'Makanan Berat',
                        13000,
                        'Nasi putih pulen yang ditumis bersama racikan bumbu gurih khas rumahan, dilengkapi suwiran daging ayam, telur goreng, acar timun segar, dan kerupuk renyah. Solusi santapan hangat yang cepat disajikan dengan keseimbangan karbohidrat dan protein untuk mengisi energi kuliah.',
                        'img/nasi-goreng.jpg',
                        true,
                        10,
                    ],
                    [
                        'Paket Ayam Bakar Madu',
                        'Makanan Berat',
                        18000,
                        'Potongan paha atau dada ayam yang diungkep bumbu rempah lalu dibakar dengan olesan madu dan kecap manis hingga beraroma smokey, disajikan bersama nasi hangat, sambal terasi segar, dan lalapan. Pilihan hidangan berprotein tinggi dengan rasa manis gurih yang meresap sempurna.',
                        $u('1598515214211-89d3c73ae83b'),
                        false, // Sampel menu Habis untuk pengujian toggle ketersediaan (UC-07)
                        8,
                    ],
                    [
                        'Tahu & Tempe Crispy',
                        'Camilan',
                        6000,
                        'Paket empat potong tahu dan tempe pilihan berbalut adonan tepung berbumbu yang digoreng hingga renyah keemasan. Cocok sebagai lauk pendamping maupun camilan ringan berprotein nabati saat berdiskusi atau istirahat di kantin.',
                        $u('1541592106381-b31e9677c0e5'),
                        true,
                        null,
                    ],
                    [
                        'Es Teh Manis Jumbo',
                        'Minuman',
                        4000,
                        'Seduhan daun teh melati beraroma harum dengan takaran manis seimbang dan es batu higienis dalam gelas porsi jumbo. Memberikan kesegaran optimal untuk melepas dahaga di tengah aktivitas kampus yang padat.',
                        $u('1556679343-c7306c1976bc'),
                        true,
                        null,
                    ],
                ],
            ],
            [
                'nama' => 'Mie Aceh Bang Din',
                'area' => 'Gerbang Utama',
                'lokasi' => 'Pujasera Gerbang Utama Polibatam Kav. 3',
                'kontak' => '082199881122',
                'foto' => 'img/mie-aceh.jpg',
                'status' => 'terverifikasi',
                'deskripsi' => 'Kedai kuliner khas Aceh yang menyajikan olahan mie kuning tebal dengan racikan rempah Nusantara autentik dalam pilihan tumis, goreng, maupun kuah, cocok bagi penikmat hidangan bercita rasa kuat dan hangat.',
                'menu' => [
                    [
                        'Mie Aceh Daging Tumis',
                        'Makanan Berat',
                        22000,
                        'Mie kuning tebal bertekstur kenyal yang ditumis dalam kuah nyemek kaya rempah kapulaga, jintan, dan kari bersama irisan daging sapi empuk serta sayuran segar. Dilengkapi emping melinjo dan acar bawang merah untuk pengalaman bersantap yang hangat, beraroma tajam, dan bernilai gizi tinggi.',
                        'img/mie-aceh.jpg',
                        true,
                        8,
                    ],
                    [
                        'Mie Aceh Telur Rebus',
                        'Makanan Berat',
                        16000,
                        'Olahan mie kuning berbumbu rempah khas Aceh dengan kuah gurih beraroma harum, disajikan bersama telur rebus utuh, irisan kol segar, dan taburan bawang goreng. Pilihan ekonomis bercita rasa autentik yang pas dinikmati saat makan siang maupun sore hari.',
                        'img/mie-aceh.jpg',
                        true,
                        10,
                    ],
                    [
                        'Teh Tarik Panas / Dingin',
                        'Minuman',
                        8000,
                        'Perpaduan teh hitam pekat dan susu kental manis yang ditarik hingga menghasilkan tekstur lembut berbusa halus dengan rasa manis legit seimbang. Tersedia dalam penyajian panas maupun dingin untuk menetralkan rasa rempah setelah bersantap.',
                        $u('1576092768241-dec231879fc3'),
                        true,
                        null,
                    ],
                ],
            ],
            [
                'nama' => 'Kedai Pisang Madu Bu Siti',
                'area' => 'Tower A',
                'lokasi' => 'Koridor Tower A samping gazebo Polibatam',
                'kontak' => '081364223311',
                'foto' => 'img/pisang-goreng.jpg',
                'status' => 'terverifikasi',
                'deskripsi' => 'Spesialis camilan tradisional dan gorengan hangat berkualitas yang diolah secara berkala sepanjang hari, menghadirkan perpaduan tekstur renyah dan rasa manis gurih untuk menemani waktu istirahat maupun diskusi kelompok.',
                'menu' => [
                    [
                        'Pisang Goreng Madu Wijen',
                        'Tradisional',
                        10000,
                        'Tiga potong pisang raja matang alami yang dibalut adonan madu dan taburan wijen sangrai, lalu digoreng hingga terbentuk lapisan karamel renyah keemasan. Menawarkan rasa manis alami dengan aroma harum yang cocok sebagai camilan sore pengisi energi.',
                        'img/pisang-goreng.jpg',
                        true,
                        10,
                    ],
                    [
                        'Risoles Smoked Beef Mayo',
                        'Camilan',
                        12000,
                        'Tiga buah risoles berkulit lembut dengan lapisan tepung panir renyah berisi irisan daging sapi asap, telur rebus, dan saus mayones lembut yang gurih. Camilan praktis berprotein tinggi yang mengenyangkan dan mudah disantap di sela jam kuliah.',
                        $u('1608039829572-78524f79c4c7'),
                        true,
                        8,
                    ],
                    [
                        'Es Cincau Susu Gula Aren',
                        'Minuman',
                        7000,
                        'Potongan cincau hitam bertekstur kenyal yang dipadukan dengan susu cair segar dan sirup gula aren murni beraroma khas. Minuman dingin menyegarkan dengan rasa manis alami yang ringan dinikmati pada siang hari.',
                        $u('1513558161293-cdaf765ed2fd'),
                        true,
                        null,
                    ],
                ],
            ],
            [
                'nama' => 'Kedai Kopi Sudut',
                'area' => 'Ruko KDA',
                'lokasi' => 'Ruko KDA Blok B No. 5, Batam Center',
                'kontak' => '087733119002',
                'foto' => 'img/kopi.jpg',
                'status' => 'terverifikasi',
                'deskripsi' => 'Kedai kopi lokal yang meracik minuman berbasis espresso, teh hijau Jepang, dan kudapan panggang dengan bahan terpilih, dirancang sebagai pendamping produktif bagi mahasiswa saat mengerjakan tugas maupun berdiskusi.',
                'menu' => [
                    [
                        'Kopi Susu Gula Aren',
                        'Kopi',
                        12000,
                        'Racikan espresso double shot dari biji kopi lokal pilihan yang dipadukan dengan susu segar bertekstur lembut dan gula aren organik beraroma karamel. Memberikan dorongan fokus yang nyaman di lambung dengan harga terjangkau untuk aktivitas akademik harian.',
                        'img/kopi.jpg',
                        true,
                        null,
                    ],
                    [
                        'Iced Americano',
                        'Kopi',
                        10000,
                        'Ekstraksi espresso murni yang disajikan bersama air mineral dingin dan es batu tanpa tambahan gula, menonjolkan karakter kopi yang bersih, segar, dan rendah kalori. Pilihan tepat untuk menjaga konsentrasi saat belajar maupun bekerja.',
                        $u('1517701604599-bb29b565090c'),
                        true,
                        null,
                    ],
                    [
                        'Matcha Latte Ice',
                        'Minuman',
                        15000,
                        'Bubuk teh hijau matcha grade kuliner yang diseduh halus dan dipadukan bersama susu segar dingin sehingga menghasilkan rasa lembut dengan sentuhan pahit alami yang seimbang. Alternatif minuman non-kopi yang menenangkan sekaligus menyegarkan.',
                        $u('1536256263959-770b48d82b0a'),
                        true,
                        null,
                    ],
                    [
                        'Roti Toast Cokelat Keju',
                        'Camilan',
                        12000,
                        'Dua lembar roti brioche lembut yang dipanggang hingga keemasan garing di sisi luar, diisi olesan cokelat pekat dan parutan keju cheddar gurih. Kudapan hangat bertekstur renyah lembut yang ideal dipadukan bersama kopi maupun matcha.',
                        $u('1528735602780-2552fd46c7af'),
                        true,
                        8,
                    ],
                ],
            ],
            [
                'nama' => 'Martabak Bangka Mahasiswa',
                'area' => 'Halte Kampus',
                'lokasi' => 'Depan Halte Bus Kampus Polibatam',
                'kontak' => '085219823401',
                'foto' => $u('1567620905732-2d1ec7ab7445'),
                'status' => 'terverifikasi',
                'deskripsi' => 'Lapak martabak khas Bangka yang menyajikan martabak manis bersarang lembut serta martabak telur bebek renyah dengan porsi ideal untuk dinikmati bersama teman kos, keluarga, maupun kegiatan organisasi kampus.',
                'menu' => [
                    [
                        'Martabak Manis Cokelat Keju',
                        'Camilan',
                        20000,
                        'Adonan martabak Bangka matang merata bertekstur lembut dan bersarang, dioles mentega harum lalu ditaburi meses cokelat melimpah, parutan keju cheddar, serta susu kental manis. Satu loyang terpotong rapi yang ekonomis untuk dinikmati bersama rekan belajar.',
                        $u('1567620905732-2d1ec7ab7445'),
                        true,
                        6,
                    ],
                    [
                        'Martabak Telur Bebek 3 Butir',
                        'Makanan Berat',
                        28000,
                        'Kulit martabak tipis yang digoreng garing keemasan dengan isian padat tiga butir telur bebek, daging sapi cincang berbumbu kari ringan, dan irisan daun bawang segar. Disajikan bersama kuah cuko asam manis dan acar timun sebagai hidangan malam yang gurih serta mengenyangkan.',
                        $u('1626082927389-6cd097cdc6ec'),
                        true,
                        6,
                    ],
                ],
            ],
            [
                'nama' => 'Burger Kampus Polibatam',
                'area' => 'Pujasera',
                'lokasi' => 'Pujasera Mahasiswa, gerbang barat Polibatam',
                'kontak' => '082281190099',
                'foto' => $u('1568901346375-23c9450c58cd'),
                'status' => 'terverifikasi',
                'deskripsi' => 'Gerai makanan cepat saji rumahan yang menghadirkan burger daging sapi olahan sendiri, kentang goreng renyah, dan milkshake kental dengan standar penyajian hangat untuk gaya hidup mahasiswa yang dinamis.',
                'menu' => [
                    [
                        'Double Beef Cheese Burger',
                        'Makanan Berat',
                        22000,
                        'Dua lapis patty daging sapi olahan sendiri yang dipanggang hingga matang juicy, dilengkapi lembaran keju cheddar lumer, selada segar, irisan tomat, dan saus mayones gurih dalam roti bun lembut. Sumber protein tinggi dalam satu genggaman praktis untuk santap siang maupun sore.',
                        $u('1568901346375-23c9450c58cd'),
                        true,
                        8,
                    ],
                    [
                        'Paket Combo Double Burger & Fries',
                        'Makanan Berat',
                        32000,
                        'Paket bundling hemat yang memadukan satu porsi Double Beef Cheese Burger hangat dengan satu porsi French Fries Curly renyah berbumbu keju. Dirancang untuk memberikan nilai ekonomis lebih baik dibandingkan pembelian satuan bagi mahasiswa yang menginginkan santapan lengkap.',
                        $u('1550547660-d9450f859349'),
                        true,
                        6,
                    ],
                    [
                        'French Fries Curly',
                        'Camilan',
                        12000,
                        'Kentang goreng potong keriting yang dimasak hingga renyah merata dengan taburan bumbu keju gurih dan disajikan bersama saus sambal serta tomat. Camilan renyah yang praktis dinikmati sendiri maupun dibagikan saat berkumpul.',
                        $u('1576107232684-1279f3908594'),
                        true,
                        null,
                    ],
                    [
                        'Milkshake Chocolate Float',
                        'Minuman',
                        10000,
                        'Minuman susu kocok rasa cokelat kental yang disajikan dingin bersama satu scoop es krim vanila lembut di bagian atas. Memadukan sensasi manis lembut dan dingin menyegarkan sebagai pelengkap menu burger maupun kentang goreng.',
                        $u('1572490122747-3968b75cc699'),
                        true,
                        null,
                    ],
                ],
            ],
            [
                // Terverifikasi tetapi berada di luar area sekitar kampus (muncul saat dicari)
                'nama' => 'Warung Sate Cak Har',
                'area' => 'Nagoya',
                'lokasi' => 'Jl. Imam Bonjol No. 12, Nagoya, Batam',
                'kontak' => '081377224455',
                'foto' => $u('1555939594-58d7cb561ad1'),
                'status' => 'terverifikasi',
                'deskripsi' => 'Rumah makan sate dan gulai khas Madura di kawasan Nagoya yang mengutamakan pembakaran arang merata, racikan bumbu kacang lembut, serta kuah rempah tradisional untuk cita rasa kuliner Nusantara yang konsisten.',
                'menu' => [
                    [
                        'Sate Ayam Bumbu Kacang',
                        'Makanan Berat',
                        20000,
                        'Sepuluh tusuk potongan daging ayam empuk yang dibakar di atas arang hingga beraroma smokey, disiram saus kacang tanah sangrai bertekstur lembut dengan kecap manis, irisan bawang merah, dan potongan lontong. Paket lengkap yang gurih dan mengenyangkan untuk makan siang maupun makan malam.',
                        $u('1555939594-58d7cb561ad1'),
                        true,
                        8,
                    ],
                    [
                        'Gule Kambing Rempah',
                        'Makanan Berat',
                        22000,
                        'Potongan daging kambing empuk yang dimasak perlahan dalam kuah santan berbumbu rempah khas Jawa Timur hingga harum dan bebas aroma prengus. Disajikan panas bersama taburan bawang goreng dan jeruk nipis untuk kenikmatan rasa gurih hangat.',
                        $u('1547592166-23ac45744acd'),
                        true,
                        6,
                    ],
                ],
            ],
            [
                // Status menunggu verifikasi Administrator (pengujian alur verifikasi mitra baru)
                'nama' => 'Seblak Teh Rani',
                'area' => 'Ruko KDA',
                'lokasi' => 'Ruko KDA Blok B No. 4, Batam Center',
                'kontak' => '081200000004',
                'foto' => $u('1617093727343-374698b1b08d'),
                'status' => 'menunggu',
                'deskripsi' => 'Kedai kuliner khas Bandung yang menyajikan aneka seblak kuah kencur segar dengan tingkat kepedasan terukur dan ragam isian lengkap bagi penggemar jajanan pedas hangat.',
                'menu' => [
                    [
                        'Seblak Komplit Ceker Sosis',
                        'Camilan',
                        14000,
                        'Perpaduan kerupuk aci kenyal, ceker ayam empuk, potongan sosis sapi, bakso, telur orak-arik, dan sawi segar dalam kuah rempah kencur pedas gurih yang dimasak langsung saat dipesan. Menyajikan sensasi hangat pedas dengan porsi padat dan harga terjangkau.',
                        $u('1617093727343-374698b1b08d'),
                        true,
                        8,
                    ],
                ],
            ],
        ];

        $umkmMap = [];
        $produkMap = [];
        foreach ($lapakData as $i => $l) {
            $seller = Pengguna::create([
                'nama' => 'Pemilik ' . $l['nama'],
                'email' => 'seller' . ($i + 1) . '@jajanria.test',
                'password' => 'password',
                'role' => 'seller',
                'status_verifikasi' => $l['status'],
            ]);

            $umkm = Umkm::create([
                'id_user' => $seller->id_user,
                'nama_usaha' => $l['nama'],
                'deskripsi' => $l['deskripsi'],
                'lokasi' => $l['lokasi'],
                'area' => $l['area'],
                'kontak' => $l['kontak'],
                'foto_usaha' => $l['foto'],
            ]);
            $umkmMap[$l['nama']] = $umkm;

            foreach ($l['menu'] as [$namaM, $katM, $hrgM, $deskM, $fotoM, $tersediaM, $maksM]) {
                $produk = Produk::create([
                    'id_umkm' => $umkm->id_umkm,
                    'id_kategori' => $kat[$katM],
                    'nama_produk' => $namaM,
                    'deskripsi' => $deskM,
                    'harga' => $hrgM,
                    'maks_pesanan' => $maksM,
                    'foto_produk' => $fotoM,
                    'tersedia' => $tersediaM,
                ]);
                $produkMap[$namaM] = $produk;
            }
        }

        // Helper penyusun item transaksi JSON agar konsisten dengan struktur checkout
        $itemLine = function (Produk $produk, int $qty): array {
            $harga = (int) round($produk->harga);
            return [
                'id_produk' => $produk->id_produk,
                'nama_produk' => $produk->nama_produk,
                'harga' => $harga,
                'qty' => $qty,
                'subtotal' => $harga * $qty,
            ];
        };

        // 5. Riwayat Pesanan Lengkap untuk Seluruh Skenario Pengujian (F006-F009, Ulasan, Moderasi, Support)
        $wTris = $umkmMap['Warung Bu Tris'];
        $wMie = $umkmMap['Mie Aceh Bang Din'];
        $wPisang = $umkmMap['Kedai Pisang Madu Bu Siti'];
        $wKopi = $umkmMap['Kedai Kopi Sudut'];
        $wBurger = $umkmMap['Burger Kampus Polibatam'];

        // Pesanan 1: Lunas + Selesai + Sudah Diulas (Warung Bu Tris)
        $p1Items = [
            $itemLine($produkMap['Ayam Geprek Sambal Korek'], 1),
            $itemLine($produkMap['Es Teh Manis Jumbo'], 1),
        ];
        $p1 = Pesanan::create([
            'id_pengunjung' => $pengunjung1->id_user,
            'id_umkm' => $wTris->id_umkm,
            'items_detail' => $p1Items,
            'catatan_pembeli' => 'Sambal korek tingkat pedas sedang, nasi dipisah.',
            'total_harga' => array_sum(array_column($p1Items, 'subtotal')),
            'bukti_pembayaran' => $buktiDemo,
            'status_pembayaran' => 'lunas',
            'waktu_pembayaran' => Carbon::now()->subHours(4),
            'status' => 'selesai',
            'waktu_selesai' => Carbon::now()->subHours(3),
        ]);

        Pesan::create([
            'id_pengunjung' => $pengunjung1->id_user,
            'id_umkm' => $wTris->id_umkm,
            'pengirim' => 'pengunjung',
            'isi_pesan' => 'Selamat siang Bu Tris, apakah menu Ayam Geprek Sambal Korek masih tersedia?',
            'waktu' => Carbon::now()->subHours(4),
        ]);
        Pesan::create([
            'id_pengunjung' => $pengunjung1->id_user,
            'id_umkm' => $wTris->id_umkm,
            'pengirim' => 'seller',
            'isi_pesan' => 'Selamat siang Kak Rifa, masih tersedia. Silakan cantumkan tingkat kepedasan yang diinginkan.',
            'waktu' => Carbon::now()->subHours(3)->subMinutes(50),
        ]);
        Pesan::create([
            'id_pengunjung' => $pengunjung1->id_user,
            'id_umkm' => $wTris->id_umkm,
            'pengirim' => 'pengunjung',
            'isi_pesan' => 'Baik Bu, saya pilih tingkat pedas sedang dan akan saya ambil langsung 10 menit lagi di kantin.',
            'waktu' => Carbon::now()->subHours(3)->subMinutes(40),
        ]);
        Pesan::create([
            'id_pengunjung' => $pengunjung1->id_user,
            'id_umkm' => $wTris->id_umkm,
            'pengirim' => 'seller',
            'isi_pesan' => 'Baik Kak, pesanan sudah selesai disiapkan dan siap diambil di lapak.',
            'waktu' => Carbon::now()->subHours(3),
        ]);

        Ulasan::create([
            'id_pesanan' => $p1->id_pesanan,
            'id_pengunjung' => $pengunjung1->id_user,
            'id_umkm' => $wTris->id_umkm,
            'rating' => 5,
            'komentar' => 'Ayam geprek disajikan hangat dengan tekstur renyah, sambal koreknya segar, dan porsinya pas untuk makan siang di kantin.',
            'balasan_seller' => 'Terima kasih atas ulasannya, Kak Rifa. Kami nantikan pesanan berikutnya di Warung Bu Tris.',
            'disembunyikan' => false,
        ]);

        // Pesanan 2: Lunas + Diproses di Warung Bu Tris (Siap diuji Seller1 untuk klik "Tandai Selesai")
        $p2Items = [
            $itemLine($produkMap['Nasi Goreng Spesial'], 2),
            $itemLine($produkMap['Tahu & Tempe Crispy'], 1),
        ];
        Pesanan::create([
            'id_pengunjung' => $pengunjung1->id_user,
            'id_umkm' => $wTris->id_umkm,
            'items_detail' => $p2Items,
            'catatan_pembeli' => 'Telur ceplok setengah matang, diambil jam 12.30 WIB.',
            'total_harga' => array_sum(array_column($p2Items, 'subtotal')),
            'bukti_pembayaran' => $buktiDemo,
            'status_pembayaran' => 'lunas',
            'waktu_pembayaran' => Carbon::now()->subMinutes(45),
            'status' => 'diproses',
            'waktu_selesai' => null,
        ]);

        // Pesanan 3: Belum Bayar di Warung Bu Tris (Siap diuji Pengunjung1 untuk Upload Bukti Bayar)
        $p3Items = [
            $itemLine($produkMap['Ayam Geprek Sambal Korek'], 1),
            $itemLine($produkMap['Tahu & Tempe Crispy'], 1),
        ];
        Pesanan::create([
            'id_pengunjung' => $pengunjung1->id_user,
            'id_umkm' => $wTris->id_umkm,
            'items_detail' => $p3Items,
            'catatan_pembeli' => 'Sambal dipisah, saya segera lakukan transfer QRIS.',
            'total_harga' => array_sum(array_column($p3Items, 'subtotal')),
            'bukti_pembayaran' => null,
            'status_pembayaran' => 'belum_bayar',
            'waktu_pembayaran' => null,
            'status' => 'diproses',
            'waktu_selesai' => null,
        ]);

        // Pesanan 4: Menunggu Verifikasi dengan Foto Struk (Siap diuji Admin & Seller2 untuk Setujui/Tolak)
        $p4Items = [
            $itemLine($produkMap['Mie Aceh Daging Tumis'], 1),
            $itemLine($produkMap['Teh Tarik Panas / Dingin'], 1),
        ];
        Pesanan::create([
            'id_pengunjung' => $pengunjung1->id_user,
            'id_umkm' => $wMie->id_umkm,
            'items_detail' => $p4Items,
            'catatan_pembeli' => 'Teh tarik disajikan dingin, rencana ambil pukul 12.15 WIB.',
            'total_harga' => array_sum(array_column($p4Items, 'subtotal')),
            'bukti_pembayaran' => $buktiDemo,
            'status_pembayaran' => 'menunggu_verifikasi',
            'waktu_pembayaran' => Carbon::now()->subMinutes(20),
            'status' => 'diproses',
            'waktu_selesai' => null,
        ]);

        Pesan::create([
            'id_pengunjung' => $pengunjung1->id_user,
            'id_umkm' => $wMie->id_umkm,
            'pengirim' => 'pengunjung',
            'isi_pesan' => 'Halo Bang Din, saya sudah melakukan pemesanan Mie Aceh Daging Tumis dan Teh Tarik Dingin serta mengunggah bukti transfer.',
            'waktu' => Carbon::now()->subMinutes(25),
        ]);
        Pesan::create([
            'id_pengunjung' => $pengunjung1->id_user,
            'id_umkm' => $wMie->id_umkm,
            'pengirim' => 'seller',
            'isi_pesan' => 'Pesanan sudah kami terima. Sedang kami siapkan hangat sesuai catatan, silakan datang sesuai jadwal pengambilan.',
            'waktu' => Carbon::now()->subMinutes(18),
        ]);

        // Pesanan 5: Lunas + Selesai BELUM Diulas (Siap diuji Pengunjung1 klik tombol "Beri Penilaian")
        $p5Items = [
            $itemLine($produkMap['Pisang Goreng Madu Wijen'], 1),
            $itemLine($produkMap['Es Cincau Susu Gula Aren'], 1),
        ];
        Pesanan::create([
            'id_pengunjung' => $pengunjung1->id_user,
            'id_umkm' => $wPisang->id_umkm,
            'items_detail' => $p5Items,
            'catatan_pembeli' => 'Pisang goreng disajikan hangat, es cincau manis sedang.',
            'total_harga' => array_sum(array_column($p5Items, 'subtotal')),
            'bukti_pembayaran' => $buktiDemo,
            'status_pembayaran' => 'lunas',
            'waktu_pembayaran' => Carbon::now()->subHours(5),
            'status' => 'selesai',
            'waktu_selesai' => Carbon::now()->subHours(4),
        ]);

        // Pesanan 6: Menunggu Verifikasi di Warung Bu Tris (Siap diuji Seller1 & Admin untuk Verifikasi Bayar)
        $p6Items = [
            $itemLine($produkMap['Nasi Goreng Spesial'], 1),
            $itemLine($produkMap['Es Teh Manis Jumbo'], 1),
        ];
        Pesanan::create([
            'id_pengunjung' => $pengunjung2->id_user,
            'id_umkm' => $wTris->id_umkm,
            'items_detail' => $p6Items,
            'catatan_pembeli' => 'Tidak pakai acar, mohon dipercepat untuk istirahat kelas.',
            'total_harga' => array_sum(array_column($p6Items, 'subtotal')),
            'bukti_pembayaran' => $buktiDemo,
            'status_pembayaran' => 'menunggu_verifikasi',
            'waktu_pembayaran' => Carbon::now()->subMinutes(15),
            'status' => 'diproses',
            'waktu_selesai' => null,
        ]);

        // Pesanan 7: Pembayaran Ditolak dengan Catatan Admin (Siap diuji Pengunjung2 untuk Upload Ulang Bukti)
        $p7Items = [
            $itemLine($produkMap['Risoles Smoked Beef Mayo'], 2),
        ];
        Pesanan::create([
            'id_pengunjung' => $pengunjung2->id_user,
            'id_umkm' => $wPisang->id_umkm,
            'items_detail' => $p7Items,
            'catatan_pembeli' => 'Diambil pukul 15.00 WIB di koridor Tower A.',
            'total_harga' => array_sum(array_column($p7Items, 'subtotal')),
            'bukti_pembayaran' => $buktiDemo,
            'status_pembayaran' => 'ditolak',
            'catatan_admin' => 'Foto struk terpotong pada bagian nominal transfer, mohon unggah ulang bukti pembayaran yang jelas.',
            'waktu_pembayaran' => Carbon::now()->subHours(2),
            'status' => 'diproses',
            'waktu_selesai' => null,
        ]);

        // Pesanan 8: Lunas + Selesai + Ulasan 5 Bintang di Kedai Kopi Sudut
        $p8Items = [
            $itemLine($produkMap['Kopi Susu Gula Aren'], 1),
            $itemLine($produkMap['Roti Toast Cokelat Keju'], 1),
        ];
        $p8 = Pesanan::create([
            'id_pengunjung' => $pengunjung2->id_user,
            'id_umkm' => $wKopi->id_umkm,
            'items_detail' => $p8Items,
            'catatan_pembeli' => 'Es batu normal dan roti dipotong dua bagian.',
            'total_harga' => array_sum(array_column($p8Items, 'subtotal')),
            'bukti_pembayaran' => $buktiDemo,
            'status_pembayaran' => 'lunas',
            'waktu_pembayaran' => Carbon::now()->subDays(1)->subMinutes(45),
            'status' => 'selesai',
            'waktu_selesai' => Carbon::now()->subDays(1),
        ]);

        Ulasan::create([
            'id_pesanan' => $p8->id_pesanan,
            'id_pengunjung' => $pengunjung2->id_user,
            'id_umkm' => $wKopi->id_umkm,
            'rating' => 5,
            'komentar' => 'Kopi susu gula arennya seimbang antara rasa kopi dan manis alami, sangat cocok dipadukan dengan roti toast hangat.',
            'balasan_seller' => 'Terima kasih banyak atas apresiasinya, Kak Nadira. Semoga produktif terus kuliahnya.',
            'disembunyikan' => false,
        ]);

        // Pesanan 9: Lunas + Selesai + Ulasan 4 Bintang Belum Dibalas Seller di Burger Kampus
        $p9Items = [
            $itemLine($produkMap['Paket Combo Double Burger & Fries'], 1),
        ];
        $p9 = Pesanan::create([
            'id_pengunjung' => $pengunjung3->id_user,
            'id_umkm' => $wBurger->id_umkm,
            'items_detail' => $p9Items,
            'catatan_pembeli' => 'Saus sambal dan saus tomat dipisah.',
            'total_harga' => array_sum(array_column($p9Items, 'subtotal')),
            'bukti_pembayaran' => $buktiDemo,
            'status_pembayaran' => 'lunas',
            'waktu_pembayaran' => Carbon::now()->subDays(2)->subMinutes(30),
            'status' => 'selesai',
            'waktu_selesai' => Carbon::now()->subDays(2),
        ]);

        Ulasan::create([
            'id_pesanan' => $p9->id_pesanan,
            'id_pengunjung' => $pengunjung3->id_user,
            'id_umkm' => $wBurger->id_umkm,
            'rating' => 4,
            'komentar' => 'Patty dagingnya tebal dengan keju yang lumer serta kentang tetap renyah saat diambil. Sangat mengenyangkan untuk santap sore.',
            'balasan_seller' => null,
            'disembunyikan' => false,
        ]);

        // Pesanan 10: Lunas + Selesai + Contoh Ulasan Termoderasi (Disembunyikan Admin) di Warung Bu Tris
        $p10Items = [
            $itemLine($produkMap['Nasi Goreng Spesial'], 1),
        ];
        $p10 = Pesanan::create([
            'id_pengunjung' => $pengunjung3->id_user,
            'id_umkm' => $wTris->id_umkm,
            'items_detail' => $p10Items,
            'catatan_pembeli' => 'Pedas sedang.',
            'total_harga' => array_sum(array_column($p10Items, 'subtotal')),
            'bukti_pembayaran' => $buktiDemo,
            'status_pembayaran' => 'lunas',
            'waktu_pembayaran' => Carbon::now()->subDays(3)->subMinutes(30),
            'status' => 'selesai',
            'waktu_selesai' => Carbon::now()->subDays(3),
        ]);

        Ulasan::create([
            'id_pesanan' => $p10->id_pesanan,
            'id_pengunjung' => $pengunjung3->id_user,
            'id_umkm' => $wTris->id_umkm,
            'rating' => 2,
            'komentar' => 'Contoh ulasan uji coba yang disembunyikan melalui fitur moderasi Administrator.',
            'balasan_seller' => null,
            'disembunyikan' => true,
        ]);

        // 6. Contoh Tiket Customer Support (1 Terjawab & 1 Terbuka Menunggu Balasan Admin)
        Pesan::create([
            'id_pengunjung' => $pengunjung2->id_user,
            'id_umkm' => null,
            'pengirim' => 'pengunjung',
            'isi_pesan' => 'Halo Admin JajanRia, berapa lama estimasi verifikasi bukti transfer setelah saya mengunggah struk pembayaran?',
            'tipe_pesan' => 'support',
            'waktu' => Carbon::now()->subHours(6),
        ]);
        Pesan::create([
            'id_pengunjung' => $pengunjung2->id_user,
            'id_umkm' => null,
            'pengirim' => 'seller',
            'isi_pesan' => 'Halo Kak Nadira, verifikasi bukti pembayaran dilakukan pada jam operasional kampus maksimal dalam 5 hingga 15 menit setelah unggahan diterima.',
            'tipe_pesan' => 'support',
            'waktu' => Carbon::now()->subHours(5)->subMinutes(52),
        ]);
        Pesan::create([
            'id_pengunjung' => $pengunjung1->id_user,
            'id_umkm' => null,
            'pengirim' => 'pengunjung',
            'isi_pesan' => 'Selamat siang Admin, mohon bantuan pengecekan verifikasi pembayaran pesanan saya di Mie Aceh Bang Din.',
            'tipe_pesan' => 'support',
            'waktu' => Carbon::now()->subMinutes(10),
        ]);
    }
}
