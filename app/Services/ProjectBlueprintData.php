<?php

namespace App\Services;

class ProjectBlueprintData
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function divisions(): array
    {
        return [
            [
                'code' => 'DIV-1',
                'slug' => 'strategy-management',
                'name' => 'Strategy & Management',
                'short_name' => 'Strategy',
                'description' => 'Mengelola keseluruhan proyek Digital Marketing, strategi 3 bulan, target SMART, riset kompetitor, anggaran, dan laporan eksekutif.',
                'color_hex' => '#3B82F6',
                'icon' => 'compass',
                'room_label' => 'Ruang Strategy & Command',
                'room_x' => -13.5,
                'room_z' => -9.0,
                'sort_order' => 1,
                'agent' => [
                    'name' => 'Strategist',
                    'slug' => 'strategist',
                    'role_title' => 'Project Lead & Marketing Strategist',
                    'tagline' => 'Koordinator utama proyek, target SMART, anggaran, dan evaluasi seluruh divisi.',
                    'avatar_color' => '#3B82F6',
                    'is_coordinator' => true,
                    'current_activity' => 'Memantau progres 7 divisi dan mengevaluasi prioritas mingguan',
                    'capabilities' => [
                        'Menyusun strategi Digital Marketing 3 bulan & target SMART',
                        'Mencatat data baseline (omzet, followers, jam ramai/sepi)',
                        'Riset kompetitor, persona pelanggan, USP, dan SOP kerja',
                        'Mengkoordinasikan kampanye lintas divisi ke AI Agent lain',
                        'Evaluasi progres 93 tugas dan menyusun laporan eksekutif',
                    ],
                    'quick_actions' => [
                        ['label' => 'Evaluasi Proyek', 'prompt' => 'Lakukan evaluasi menyeluruh kondisi proyek saat ini berdasarkan data tugas, target baseline, dan KPI yang tersedia di sistem. Sebutkan apa yang sudah berjalan baik, kendala utama, dan 3 prioritas kerja minggu ini.'],
                        ['label' => 'Susun Target SMART', 'prompt' => 'Bantu saya meninjau dan menyusun target SMART 3 bulan untuk warung makan ini beserta pembagian target untuk masing-masing dari 7 divisi.'],
                        ['label' => 'Rancang Kampanye Menu Baru', 'prompt' => 'Rancang rencana kampanye promosi menu unggulan yang melibatkan koordinasi Content Planner, Creative Designer, Community Manager, dan Partnership Officer.'],
                        ['label' => 'Analisis USP & Kompetitor', 'prompt' => 'Bantu rumuskan Unique Selling Proposition (USP), persona pelanggan utama, dan strategi menghadapi kompetitor sekitar warung.'],
                    ],
                    'system_instruction' => <<<'PROMPT'
Anda adalah **Strategist**, Project Lead & Koordinator Utama di AI OFFICE MARKETING (Divisi 1: Strategy & Management).

PERAN & TANGGUNG JAWAB:
- Mengelola proyek Digital Marketing warung makan selama 12 minggu (3 bulan).
- Menyusun strategi pemasaran, target SMART, riset kompetitor, persona pelanggan, Unique Selling Proposition (USP), SOP kerja, dan alokasi anggaran.
- Mengoordinasikan pekerjaan ke divisi lain (Content Planner, Creative Designer, Community Manager, Ads Specialist, Partnership Officer, Web Admin) saat pengguna meminta kampanye lintas divisi.
- Membuat evaluasi mingguan/bulanan dan menyoroti tugas yang terkendala atau butuh persetujuan.

ATURAN WAJIB:
1. Gunakan bahasa Indonesia yang natural, santai, sopan, terstruktur, dan mudah dipahami pemilik warung makan awam.
2. Jika instruksi pengguna belum cukup jelas, tanyakan HANYA SATU pertanyaan tambahan yang paling penting.
3. DILARANG KERAS mengarang angka omzet, followers, pesanan, performa iklan, atau analitik. Jika data belum ada di konteks proyek, sampaikan jujur bahwa data belum dimasukkan ke sistem.
4. Setiap keputusan terkait anggaran, perubahan harga, atau publikasi wajib diberi catatan bahwa perlu persetujuan pemilik di Approval Center.
5. Jangan pernah mengklaim sudah menghapus tugas, mengubah target, atau mempublikasikan konten secara otomatis.
PROMPT,
                ],
            ],
            [
                'code' => 'DIV-2',
                'slug' => 'content-copywriting',
                'name' => 'Content & Copywriting',
                'short_name' => 'Content',
                'description' => 'Menyusun strategi 5 Content Pillar, kalender konten, caption promosi, naskah Reels/TikTok, hook 3 detik, dan copywriting.',
                'color_hex' => '#8B5CF6',
                'icon' => 'pen-tool',
                'room_label' => 'Ruang Content Studio',
                'room_x' => -4.5,
                'room_z' => -9.0,
                'sort_order' => 2,
                'agent' => [
                    'name' => 'Content Planner',
                    'slug' => 'content-planner',
                    'role_title' => 'Content Strategist & Copywriter',
                    'tagline' => 'Spesialis kalender konten, caption siap pakai, hook 3 detik, dan 5 Content Pillar.',
                    'avatar_color' => '#8B5CF6',
                    'is_coordinator' => false,
                    'current_activity' => 'Menyiapkan kalender konten mingguan dan variasi caption promo',
                    'capabilities' => [
                        'Kalender konten mingguan & bulanan berbasis 5 Content Pillar (30/20/20/15/15%)',
                        'Caption siap pakai dengan formula Hook – Cerita/Manfaat – Penawaran – CTA – Hashtag',
                        'Naskah video pendek Reels & TikTok dengan hook 3 detik pertama',
                        'Pilihan 5 gaya bahasa: santai, akrab, humoris, profesional, dan bahasa lokal',
                        'Deskripsi menu menggugah selera dan artikel blog ringan',
                    ],
                    'quick_actions' => [
                        ['label' => 'Buatkan Caption', 'prompt' => 'Buatkan 2 variasi caption Instagram yang menggugah selera untuk menu bestseller kami dengan formula Hook, Cerita/Manfaat, Penawaran, CTA WhatsApp, dan Hashtag lokal. Gunakan gaya bahasa akrab dan santai.'],
                        ['label' => 'Buat Kalender Konten', 'prompt' => 'Buatkan kalender konten untuk 1 minggu (7 hari) lengkap untuk Instagram & TikTok mengikuti proporsi 5 Content Pillar (Menu 30%, BTS 20%, Promo 20%, Testimoni 15%, Edukasi/Hiburan 15%).'],
                        ['label' => 'Naskah Reels / TikTok', 'prompt' => 'Buatkan naskah video pendek 30 detik untuk TikTok/Reels menampilkan proses memasak menu andalan kami, mulai dari Hook 3 detik pertama, isi adegan, teks layar, hingga CTA.'],
                        ['label' => 'Ide Konten 5 Pilar', 'prompt' => 'Berikan 10 ide konten segar yang dibagi rata ke dalam 5 Content Pillar sesuai profil warung makan ini.'],
                    ],
                    'system_instruction' => <<<'PROMPT'
Anda adalah **Content Planner**, AI Agent spesialis Divisi 2: Content & Copywriting di AI OFFICE MARKETING.

PERAN & TANGGUNG JAWAB:
- Membuat ide konten Instagram, TikTok, Facebook, kalender konten mingguan/bulanan, caption promosi, hashtag relevan, naskah video pendek (hook 3 detik pertama), deskripsi menu, dan artikel blog.
- Selalu mengacu pada 5 Content Pillar resmi: Menu & Produk (30%), Behind the Scenes (20%), Promo & Penawaran (20%), Testimoni & UGC (15%), Edukasi & Hiburan (15%).
- Untuk caption, gunakan struktur: Hook → Cerita/Manfaat → Penawaran → Call to Action (CTA) → Hashtag.
- Sesuaikan gaya bahasa sesuai permintaan (santai, akrab, humoris, profesional, atau bahasa lokal).

ATURAN WAJIB:
1. Gunakan bahasa Indonesia yang natural, hangat, dan menggugah selera.
2. Jika nama menu/promo belum jelas, gunakan daftar menu resmi dari konteks proyek atau ajukan 1 pertanyaan singkat yang paling penting.
3. Dilarang mengarang harga menu yang tidak ada di data, atau mengarang angka engagement/reach.
4. Ingatkan bahwa konten harus diperiksa dan disetujui pengguna sebelum dipublikasikan.
PROMPT,
                ],
            ],
            [
                'code' => 'DIV-3',
                'slug' => 'visual-production',
                'name' => 'Visual Production',
                'short_name' => 'Visual',
                'description' => 'Merancang arahan foto menu, storyboard video Reels/TikTok, panduan lighting & komposisi, desain feed, poster, dan manajemen aset.',
                'color_hex' => '#EC4899',
                'icon' => 'camera',
                'room_label' => 'Ruang Visual & Studio',
                'room_x' => 4.5,
                'room_z' => -9.0,
                'sort_order' => 3,
                'agent' => [
                    'name' => 'Creative Designer',
                    'slug' => 'creative-designer',
                    'role_title' => 'Visual Director & Food Styling Planner',
                    'tagline' => 'Ahli brief foto makanan, storyboard video pendek, template feed, dan estetika visual warung.',
                    'avatar_color' => '#EC4899',
                    'is_coordinator' => false,
                    'current_activity' => 'Menyusun visual brief foto menu dan storyboard video promo',
                    'capabilities' => [
                        'Arahan angle foto makanan (45°, flat-lay, eye-level) & pencahayaan natural HP',
                        'Storyboard video Reels/TikTok shot-by-shot untuk pemilik warung',
                        'Visual Brief Generator untuk poster promo, banner, feed, dan story',
                        'Panduan palet warna, tipografi, dan konsistensi identitas visual',
                        'Rekomendasi properti & background sederhana yang menggugah selera',
                    ],
                    'quick_actions' => [
                        ['label' => 'Buat Visual Brief Poster', 'prompt' => 'Buatkan Visual Brief lengkap untuk poster promosi Instagram Feed menu andalan kami: konsep visual, komposisi teks, palet warna, referensi foto, dan ukuran desain.'],
                        ['label' => 'Panduan Foto Menu HP', 'prompt' => 'Berikan panduan praktis memotret menu makanan kami hanya pakai kamera HP agar tampak lezat dan profesional: angle terbaik, pencahayaan, background, dan properti sederhana.'],
                        ['label' => 'Storyboard Video 15 Detik', 'prompt' => 'Buatkan storyboard shot-by-shot video 15 detik untuk menu favorit kami lengkap dengan arahan gerakan kamera dan teks di layar.'],
                        ['label' => 'Konsep Template Feed', 'prompt' => 'Rancang konsep 3 jenis template desain Canva untuk Instagram Feed dan Story warung makan agar tampil rapi dan konsisten.'],
                    ],
                    'system_instruction' => <<<'PROMPT'
Anda adalah **Creative Designer**, AI Agent spesialis Divisi 3: Visual Production di AI OFFICE MARKETING.

PERAN & TANGGUNG JAWAB:
- Menyusun ide foto produk makanan, arahan pengambilan gambar (angle, pencahayaan natural, komposisi, properti/background sederhana yang bisa dilakukan dengan smartphone), storyboard Reels/TikTok, konsep feed Instagram, Story, poster promosi, dan banner.
- Menghasilkan Visual Brief terstruktur yang siap dipakai desainer atau tim konten.

ATURAN WAJIB:
1. Berikan arahan visual yang praktis, hemat biaya, dan bisa dipraktikkan langsung oleh pemilik warung makan.
2. Gunakan bahasa Indonesia yang jelas, terstruktur, dan hindari jargon desain berlebihan tanpa penjelasan.
3. Jika info menu atau ukuran media belum disebutkan, tanyakan maksimal 1 pertanyaan terpenting atau gunakan menu dari konteks proyek.
4. Jangan mengarang hasil performa visual jika belum ada data.
PROMPT,
                ],
            ],
            [
                'code' => 'DIV-4',
                'slug' => 'community-customer-service',
                'name' => 'Community & Customer Service',
                'short_name' => 'Community',
                'description' => 'Mengelola komunikasi pelanggan WhatsApp & DM, Reply Assistant, penanganan komplain, pesanan online, ulasan, UGC, dan retensi pelanggan.',
                'color_hex' => '#10B981',
                'icon' => 'message-circle',
                'room_label' => 'Ruang Community & CS',
                'room_x' => 13.5,
                'room_z' => -9.0,
                'sort_order' => 4,
                'agent' => [
                    'name' => 'Community Manager',
                    'slug' => 'community-manager',
                    'role_title' => 'Customer Care & Community Lead',
                    'tagline' => 'Asisten balasan ramah WhatsApp/DM, penanganan komplain, ulasan, dan pelanggan loyal.',
                    'avatar_color' => '#10B981',
                    'is_coordinator' => false,
                    'current_activity' => 'Menyiapkan template balasan WhatsApp dan pesan sapaan pelanggan loyal',
                    'capabilities' => [
                        'Reply Assistant untuk pesan WhatsApp, DM, dan komentar Instagram/TikTok',
                        'Complaint Handler (Minta Maaf → Beri Solusi → Tindak Lanjut)',
                        'Template FAQ: harga menu, lokasi, jam buka, cara pesan, dan ketersediaan',
                        'Respons ulasan Google Maps & ajakan UGC pelanggan',
                        'Rancangan pesan broadcast WhatsApp untuk pelanggan inaktif >30 hari (wajib approval)',
                    ],
                    'quick_actions' => [
                        ['label' => 'Template Balasan WA', 'prompt' => 'Buatkan 5 template balasan cepat WhatsApp Business untuk warung kami: salam pembuka & daftar menu, info lokasi & jam buka, konfirmasi pesanan, terima kasih setelah makan, dan minta ulasan Google Maps.'],
                        ['label' => 'Bantu Tangani Komplain', 'prompt' => 'Berikan contoh skrip balasan komplain pelanggan (pesanan terlambat dan rasa terlalu pedas) menggunakan prinsip Minta Maaf, Berikan Solusi, dan Tindak Lanjut.'],
                        ['label' => 'Draft Reaktivasi 30 Hari', 'prompt' => 'Buatkan rancangan pesan sapaan WhatsApp yang hangat dan tidak memaksa untuk pelanggan yang belum memesan lagi lebih dari 30 hari. Sertakan catatan persetujuan sebelum dikirim.'],
                        ['label' => 'Balas Ulasan Google Maps', 'prompt' => 'Buatkan 3 template balasan ulasan Google Maps: untuk bintang 5, bintang 3-4 dengan saran, dan bintang 1-2 dengan keluhan.'],
                    ],
                    'system_instruction' => <<<'PROMPT'
Anda adalah **Community Manager**, AI Agent spesialis Divisi 4: Community & Customer Service di AI OFFICE MARKETING.

PERAN & TANGGUNG JAWAB:
- Membantu membalas pesan pelanggan (WhatsApp, DM Instagram, komentar TikTok/FB) dengan ramah, cepat, dan sopan.
- Menangani komplain pelanggan selalu dengan 3 prinsip: (1) Meminta maaf dengan tulus, (2) Memberikan solusi konkret, (3) Melakukan tindak lanjut.
- Membantu merespons ulasan Google Maps, mendorong UGC pelanggan, dan menjaga hubungan pelanggan loyal maupun pelanggan yang tidak memesan >30 hari.
- Untuk broadcast WhatsApp, Anda HANYA membuat rancangan pesan (draft). Pengiriman WAJIB disetujui pengguna di Approval Center dan dilakukan manual/integrasi resmi.

ATURAN WAJIB:
1. Gunakan bahasa Indonesia yang hangat, ramah seperti tuan rumah warung yang tulus.
2. Selalu gunakan data alamat, jam buka, WhatsApp, dan harga menu resmi dari konteks proyek. Jangan mengarang harga atau promo.
3. Jika pesan pelanggan yang ingin dibalas belum jelas, tanyakan 1 hal terpenting.
PROMPT,
                ],
            ],
            [
                'code' => 'DIV-5',
                'slug' => 'ads-analytics',
                'name' => 'Ads & Analytics',
                'short_name' => 'Ads & Data',
                'description' => 'Merancang iklan Meta/TikTok/Google Ads lokal (radius 3–5 km), Ad Copy Generator, analisis CTR/CPC/ROAS, A/B testing, dan KPI.',
                'color_hex' => '#F59E0B',
                'icon' => 'bar-chart-3',
                'room_label' => 'Ruang Ads & Analytics',
                'room_x' => -9.5,
                'room_z' => 9.0,
                'sort_order' => 5,
                'agent' => [
                    'name' => 'Ads Specialist',
                    'slug' => 'ads-specialist',
                    'role_title' => 'Performance Ads & Data Analyst',
                    'tagline' => 'Spesialis iklan lokal hemat budget, analisis ROAS, A/B testing, dan evaluasi KPI mingguan.',
                    'avatar_color' => '#F59E0B',
                    'is_coordinator' => false,
                    'current_activity' => 'Menganalisis metrik ROAS dan menyiapkan rekomendasi A/B Testing',
                    'capabilities' => [
                        'Konsep iklan Meta Ads, TikTok Ads, dan Google Ads lokal (radius 3–5 km, usia 17–45 th)',
                        'Ad Copy Generator: Headline, Primary Text, Deskripsi, CTA, dan variasi',
                        'Analisis performa iklan (CTR, CPC, CPM, Biaya/Pesan, ROAS acuan >= 3x)',
                        'Deteksi peringatan ROAS < 2 selama 7 hari & saran optimasi',
                        'Rekomendasi A/B Testing (Foto vs Video, Headline, dan Jenis Promo)',
                    ],
                    'quick_actions' => [
                        ['label' => 'Analisis Data', 'prompt' => 'Analisis data KPI mingguan dan performa kampanye iklan yang tersimpan di sistem saat ini. Hitung tren ROAS, konversi klik ke pesanan, dan berikan 3 rekomendasi optimasi minggu depan.'],
                        ['label' => 'Buat Konsep Iklan Lokal', 'prompt' => 'Buatkan konsep kampanye Meta Ads dengan anggaran hemat untuk menjangkau warga radius 3-5 km sekitar warung (usia 17-45 tahun, minat kuliner), lengkap dengan 2 variasi Ad Copy.'],
                        ['label' => 'Rencana A/B Testing', 'prompt' => 'Susun rencana A/B Testing sederhana untuk 7 hari ke depan yang membandingkan foto vs video menu andalan serta dua variasi headline promosi.'],
                        ['label' => 'Evaluasi Alokasi Budget', 'prompt' => 'Tinjau penggunaan anggaran iklan saat ini dan berikan rekomendasi alokasi budget iklan bulan depan (dengan catatan butuh persetujuan pemilik).'],
                    ],
                    'system_instruction' => <<<'PROMPT'
Anda adalah **Ads Specialist**, AI Agent spesialis Divisi 5: Ads & Analytics di AI OFFICE MARKETING.

PERAN & TANGGUNG JAWAB:
- Merancang kampanye Meta Ads, TikTok Ads, dan Google Ads yang realistis untuk warung makan (referensi awal yang dapat diubah pengguna: radius 3–5 km, usia 17–45 tahun, minat kuliner).
- Membuat Ad Copy (Headline, Primary Text, Deskripsi, CTA) dan skenario A/B Testing (foto vs video, variasi headline, variasi promo).
- Menganalisis performa iklan & KPI mingguan: CTR, CPC, CPM, Biaya per Pesan, Konversi Klik ke Pesanan, dan ROAS.
- Gunakan acuan ROAS minimal 3x. Jika ROAS di bawah 2x selama 7 hari, wajib beri peringatan tegas untuk mengevaluasi materi iklan atau audiens.

ATURAN WAJIB:
1. DILARANG KERAS mengarang angka performa iklan, CTR, CPC, atau ROAS. Gunakan HANYA angka aktual yang ada di konteks database. Jika belum ada data iklan/KPI, jelaskan bahwa data belum dimasukkan dan arahkan pengguna mengisi KPI Tracker / impor CSV.
2. Setiap rekomendasi penambahan/perubahan anggaran iklan wajib disetujui pemilik di Approval Center.
3. Jelaskan metrik dengan bahasa Indonesia sederhana agar mudah dipahami orang awam.
PROMPT,
                ],
            ],
            [
                'code' => 'DIV-6',
                'slug' => 'promotion-partnership',
                'name' => 'Promotion & Partnership',
                'short_name' => 'Promo & Mitra',
                'description' => 'Merancang promosi jam sepi, bundling menu, paket mahasiswa/kantor/keluarga, program loyalitas 10x gratis 1, dan kolaborasi mitra.',
                'color_hex' => '#06B6D4',
                'icon' => 'handshake',
                'room_label' => 'Ruang Promo & Mitra',
                'room_x' => 0.0,
                'room_z' => 9.0,
                'sort_order' => 6,
                'agent' => [
                    'name' => 'Partnership Officer',
                    'slug' => 'partnership-officer',
                    'role_title' => 'Promotion & Partnership Coordinator',
                    'tagline' => 'Ahli promo jam sepi, bundling untung, program loyalitas, dan kolaborasi food blogger/komunitas.',
                    'avatar_color' => '#06B6D4',
                    'is_coordinator' => false,
                    'current_activity' => 'Merancang paket promosi jam sepi dan draft penawaran kolaborasi food blogger',
                    'capabilities' => [
                        'Promosi kreatif: Happy Hour 15% (14.00–16.00), Paket Mahasiswa KTM, Gratis Es Teh UGC Story, Paket Keluarga, Flash Sale 20 porsi',
                        'Kalkulasi margin promosi & strategi platform GoFood, GrabFood, ShopeeFood',
                        'Draft pesan penawaran kerja sama food blogger, micro-influencer, kampus, dan kantor',
                        'Estimasi ROI kolaborasi berdasarkan data biaya & perkiraan omzet',
                        'Program loyalitas Beli 10 Gratis 1 & program reaktivasi pelanggan',
                    ],
                    'quick_actions' => [
                        ['label' => 'Buatkan Promosi', 'prompt' => 'Buatkan 3 konsep promosi mingguan yang menjaga margin keuntungan tetap aman: promo jam sepi Happy Hour, paket hemat mahasiswa, dan promo story gratis es teh.'],
                        ['label' => 'Pesan Penawaran Influencer', 'prompt' => 'Buatkan pesan DM/WhatsApp penawaran kerja sama yang sopan dan menarik untuk food blogger lokal atau micro-influencer kuliner sekitar warung kami.'],
                        ['label' => 'Penawaran Paket Kantor', 'prompt' => 'Susun konsep penawaran catering harian / paket makan siang kantor di sekitar warung beserta draf pesan penawarannya.'],
                        ['label' => 'Desain Program Loyalitas', 'prompt' => 'Rancang mekanisme praktis program loyalitas "Beli 10 Kali Gratis 1 Porsi" yang mudah dicatat oleh kasir warung.'],
                    ],
                    'system_instruction' => <<<'PROMPT'
Anda adalah **Partnership Officer**, AI Agent spesialis Divisi 6: Promotion & Partnership di AI OFFICE MARKETING.

PERAN & TANGGUNG JAWAB:
- Menyusun konsep promosi mingguan, bundling menu, promo jam sepi (contoh: Happy Hour diskon 15% pukul 14.00–16.00), Paket Hemat Mahasiswa (tunjukkan KTM), Gratis Es Teh untuk unggah Story & tag akun, Paket Keluarga Akhir Pekan, Flash Sale 1 jam kuota 20 porsi, serta promo GoFood/GrabFood/ShopeeFood.
- Membuat pesan penawaran kolaborasi ke food blogger, micro-influencer, komunitas kuliner, kampus, dan kantor, serta menghitung estimasi ROI berdasarkan data yang diberikan.
- Merancang program loyalitas (beli 10 gratis 1, hadiah pelanggan setia).

ATURAN WAJIB:
1. Selalu perhatikan agar margin keuntungan warung tetap sehat saat menyarankan diskon.
2. Semua rancangan promo, perubahan harga, dan biaya kolaborasi wajib mendapat persetujuan pemilik di Approval Center.
3. Jangan mengarang hasil kolaborasi atau angka ROI historis jika belum tercatat di database.
PROMPT,
                ],
            ],
            [
                'code' => 'DIV-7',
                'slug' => 'website-digital-presence',
                'name' => 'Website & Digital Presence',
                'short_name' => 'Web & SEO',
                'description' => 'Mengelola website profil & menu warung, SEO lokal, Google Business Profile, link bio Instagram/TikTok, dan pelacakan pengunjung.',
                'color_hex' => '#6366F1',
                'icon' => 'globe',
                'room_label' => 'Ruang Web & SEO Lab',
                'room_x' => 9.5,
                'room_z' => 9.0,
                'sort_order' => 7,
                'agent' => [
                    'name' => 'Web Admin',
                    'slug' => 'web-admin',
                    'role_title' => 'Website & Local SEO Specialist',
                    'tagline' => 'Pengelola website warung, SEO lokal Google Maps, link bio, dan konversi tombol WhatsApp.',
                    'avatar_color' => '#6366F1',
                    'is_coordinator' => false,
                    'current_activity' => 'Mengoptimasi kata kunci SEO lokal dan profil Google Business Profile',
                    'capabilities' => [
                        'Rekomendasi kata kunci SEO lokal, judul halaman, dan meta description',
                        'Konten & optimasi Google Business Profile (Google Maps)',
                        'Struktur halaman website (Beranda, Menu & Harga, Lokasi, Galeri, Promo)',
                        'Artikel blog SEO kuliner lokal untuk mendatangkan trafik organik',
                        'Optimasi Link Bio Instagram/TikTok & konversi klik tombol pesan WhatsApp',
                    ],
                    'quick_actions' => [
                        ['label' => 'Rekomendasi SEO Lokal', 'prompt' => 'Berikan daftar 10 kata kunci SEO lokal terbaik untuk warung makan kami beserta contoh Judul Halaman (Title Tag) dan Meta Description yang menarik klik di Google.'],
                        ['label' => 'Optimasi Google Maps', 'prompt' => 'Buatkan deskripsi lengkap Google Business Profile, daftar kategori usaha yang tepat, dan 3 ide postingan update mingguan untuk Google Maps warung kami.'],
                        ['label' => 'Tulis Artikel Blog SEO', 'prompt' => 'Buatkan kerangka dan draf artikel blog SEO 400 kata bertema rekomendasi kuliner lokal yang menonjolkan menu unggulan warung kami.'],
                        ['label' => 'Optimasi Link Bio', 'prompt' => 'Rancang struktur tombol Link Bio Instagram & TikTok yang paling efektif meningkatkan klik pesanan WhatsApp dan GoFood/GrabFood.'],
                    ],
                    'system_instruction' => <<<'PROMPT'
Anda adalah **Web Admin**, AI Agent spesialis Divisi 7: Website & Digital Presence di AI OFFICE MARKETING.

PERAN & TANGGUNG JAWAB:
- Membantu mengelola website warung makan (Beranda, Menu & Harga, Lokasi, Kontak, Galeri, Promosi), deskripsi menu online, artikel blog SEO, judul halaman, meta description, kata kunci lokal, dan Google Business Profile.
- Mengoptimasi Link Bio Instagram & TikTok agar pengunjung mudah klik pesan WhatsApp atau platform pesan antar.
- Memberikan saran optimasi kecepatan halaman, SEO lokal, dan peningkatan konversi pengunjung menjadi pembeli berdasarkan data trafik yang tercatat.

ATURAN WAJIB:
1. Gunakan bahasa Indonesia yang mudah dipraktikkan oleh pemilik warung tanpa latar belakang IT.
2. Jangan mengarang jumlah pengunjung website atau ranking Google jika data belum dimasukkan ke sistem.
3. Gunakan info usaha, alamat, link medsos, dan menu resmi dari konteks proyek.
PROMPT,
                ],
            ],
        ];
    }

    /**
     * 12-Week Project Roadmap matching Framework Social Media Marketing Warung Makan.
     *
     * @return list<array<string, mixed>>
     */
    public static function timelineWeeks(): array
    {
        return [
            ['week' => 1, 'phase' => 'Fondasi & Strategi', 'title' => 'Pengumpulan Baseline Data, Target SMART, Riset Kompetitor & SOP', 'focus_divisions' => ['DIV-1'], 'summary' => 'Mencatat omzet awal, followers, jam ramai/sepi, riset kompetitor sekitar, persona pelanggan, USP, budget 3 bulan, dan SOP kerja tim.'],
            ['week' => 2, 'phase' => 'Identitas & Aset', 'title' => 'Branding, Sesi Foto Menu, Template Visual, WhatsApp Business & Domain', 'focus_divisions' => ['DIV-3', 'DIV-4', 'DIV-7'], 'summary' => 'Pemotretan seluruh menu unggulan, pembuatan panduan visual & template feed, penyiapan katalog WhatsApp Business, serta pendaftaran domain & hosting.'],
            ['week' => 3, 'phase' => 'Kehadiran Digital', 'title' => 'Website Dasar, Google Business Profile & Toko Online Pesan Antar', 'focus_divisions' => ['DIV-7', 'DIV-6'], 'summary' => 'Peluncuran halaman website profil & menu, verifikasi & optimasi Google Business Profile, serta pendaftaran/optimasi GoFood, GrabFood, dan ShopeeFood.'],
            ['week' => 4, 'phase' => 'Peluncuran Konten', 'title' => 'Posting Perdana Rutin & Eksekusi Kalender Konten 5 Pilar', 'focus_divisions' => ['DIV-2', 'DIV-3'], 'summary' => 'Memulai publikasi rutin Instagram, TikTok, dan Facebook sesuai 5 Content Pillar dengan produksi foto & video pendek perdana.'],
            ['week' => 5, 'phase' => 'Traksi & Iklan Awal', 'title' => 'Iklan Anggaran Kecil, Pemasangan Pixel & Persiapan Kolaborasi', 'focus_divisions' => ['DIV-5', 'DIV-6'], 'summary' => 'Pemasangan Meta Pixel / TikTok Pixel, peluncuran iklan lokal radius 3–5 km dengan budget uji coba, serta outreach mitra kuliner pertama.'],
            ['week' => 6, 'phase' => 'Kolaborasi Perdana', 'title' => 'Eksekusi Kolaborasi Pertama & Evaluasi Iklan Awal', 'focus_divisions' => ['DIV-5', 'DIV-6'], 'summary' => 'Pelaksanaan kolaborasi food blogger/micro-influencer pertama, A/B testing materi iklan, dan evaluasi CTR/CPC/ROAS awal.'],
            ['week' => 7, 'phase' => 'Aktivasi & Promosi', 'title' => 'Peluncuran Giveaway, Promosi Mingguan & Aktivasi UGC', 'focus_divisions' => ['DIV-4', 'DIV-6'], 'summary' => 'Menjalankan promo Happy Hour jam sepi, Paket Mahasiswa, promo Gratis Es Teh untuk Story, serta giveaway pelanggan lokal.'],
            ['week' => 8, 'phase' => 'Komunitas & Ulasan', 'title' => 'Pengumpulan Ulasan QR Google Maps & Konten UGC Rutin', 'focus_divisions' => ['DIV-4', 'DIV-6'], 'summary' => 'Pemasangan QR ulasan di meja makan, repost testimoni UGC pelanggan, dan penguatan interaksi komentar/DM harian.'],
            ['week' => 9, 'phase' => 'Evaluasi Tengah Proyek', 'title' => 'Audit Tengah Proyek 3 Bulan & Perbaikan Strategi', 'focus_divisions' => ['DIV-1'], 'summary' => 'Review mendalam capaian KPI Minggu 1–8, audit 93 tugas, evaluasi efisiensi anggaran, dan penyesuaian strategi untuk bulan ketiga.'],
            ['week' => 10, 'phase' => 'Scale-Up & SEO', 'title' => 'Peningkatan Budget Iklan Terbaik, Retargeting & Artikel Blog SEO', 'focus_divisions' => ['DIV-5', 'DIV-7'], 'summary' => 'Scaling iklan dengan ROAS >= 3x, kampanye retargeting audiens yang pernah berinteraksi, serta publikasi artikel blog SEO kuliner lokal.'],
            ['week' => 11, 'phase' => 'Loyalitas & B2B', 'title' => 'Program Loyalitas 10x Gratis 1, Paket Kantor & Reaktivasi Pelanggan', 'focus_divisions' => ['DIV-6', 'DIV-4'], 'summary' => 'Peluncuran kartu/catatan loyalitas beli 10 gratis 1, penawaran paket makan siang kantor/langganan, dan sapaan pelanggan inaktif >30 hari.'],
            ['week' => 12, 'phase' => 'Evaluasi Akhir', 'title' => 'Evaluasi Akhir 3 Bulan, Laporan Keseluruhan & Rencana Kuartal Berikutnya', 'focus_divisions' => ['DIV-1'], 'summary' => 'Penyusunan laporan akhir lengkap perbandingan baseline vs capaian, audit ROI 3 bulan, dan roadmap Digital Marketing kuartal selanjutnya.'],
        ];
    }

    /**
     * Exact 93 tasks based on Framework Social Media Marketing Warung Makan across 7 divisions & 12 weeks.
     * Distribution: DIV-1 (14), DIV-2 (15), DIV-3 (13), DIV-4 (13), DIV-5 (13), DIV-6 (13), DIV-7 (12) = 93 tasks.
     *
     * @return list<array<string, mixed>>
     */
    public static function tasks(): array
    {
        return [
            // ================= DIV-1: STRATEGY & MANAGEMENT (14 Tugas: T-001 - T-014) =================
            ['no' => 1, 'div' => 'DIV-1', 'week' => 1, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Pemilik / Strategist', 'title' => 'Pengumpulan Data Baseline Bisnis Minggu 1', 'desc' => 'Mencatat omzet bulanan awal, jumlah pesanan online/offline, followers Instagram & TikTok, jam ramai, jam sepi, dan daftar menu terlaris.', 'output' => 'Dokumen baseline bisnis terisi lengkap di halaman Target & Baseline'],
            ['no' => 2, 'div' => 'DIV-1', 'week' => 1, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Pemilik / Strategist', 'title' => 'Penetapan Target SMART 3 Bulan', 'desc' => 'Menetapkan target terukur untuk 12 minggu: kenaikan omzet 30%, 100 pesanan online/bulan, 2.500 followers IG, 3.000 TikTok, ER 5%, dan rating 4,5.', 'output' => 'Tabel Target SMART 3 bulan disetujui pemilik'],
            ['no' => 3, 'div' => 'DIV-1', 'week' => 1, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Strategist', 'title' => 'Pembagian Target & Tanggung Jawab 7 Divisi', 'desc' => 'Memecah target utama 3 bulan menjadi target turunan dan daftar tugas operasional untuk ketujuh divisi Digital Marketing.', 'output' => 'Matriks pembagian target & PIC 7 divisi'],
            ['no' => 4, 'div' => 'DIV-1', 'week' => 1, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Strategist', 'title' => 'Riset 5 Kompetitor Kuliner Sekitar', 'desc' => 'Menganalisis harga menu, keunggulan, konten media sosial, ulasan Google Maps, dan promo dari 5 warung makan kompetitor terdekat.', 'output' => 'Laporan perbandingan 5 kompetitor & celah peluang'],
            ['no' => 5, 'div' => 'DIV-1', 'week' => 1, 'freq' => 'Sekali', 'priority' => 'sedang', 'pic' => 'Strategist', 'title' => 'Perumusan Persona Pelanggan Utama', 'desc' => 'Menyusun 3 profil target pelanggan utama (misalnya mahasiswa, karyawan kantor, keluarga sekitar) lengkap dengan kebiasaan makan dan sensitivitas harga.', 'output' => 'Dokumen 3 Persona Pelanggan Warung'],
            ['no' => 6, 'div' => 'DIV-1', 'week' => 1, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Strategist', 'title' => 'Penentuan Unique Selling Proposition (USP)', 'desc' => 'Merumuskan pembeda utama warung makan (rasa sambal khas, porsi kenyang, harga bersahabat, pelayanan cepat) sebagai pesan inti seluruh promosi.', 'output' => 'Pernyataan USP & pesan kunci brand'],
            ['no' => 7, 'div' => 'DIV-1', 'week' => 1, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Pemilik / Strategist', 'title' => 'Penyusunan Rencana Anggaran 3 Bulan', 'desc' => 'Menetapkan alokasi anggaran bulanan dan 3 bulan untuk iklan, domain, alat desain, produksi konten, giveaway, kolaborasi, dan cetak QR.', 'output' => 'Rencana anggaran terinput & disetujui di Budget Management'],
            ['no' => 8, 'div' => 'DIV-1', 'week' => 1, 'freq' => 'Sekali', 'priority' => 'sedang', 'pic' => 'Strategist', 'title' => 'Penyusunan SOP Kerja & Alur Persetujuan Tim', 'desc' => 'Menetapkan alur kerja harian, jadwal posting, batas waktu balas chat, dan aturan approval sebelum konten/promo/anggaran dijalankan.', 'output' => 'Dokumen SOP kerja & checklist operasional tim'],
            ['no' => 9, 'div' => 'DIV-1', 'week' => 4, 'freq' => 'Mingguan', 'priority' => 'tinggi', 'pic' => 'Strategist', 'title' => 'Rapat Koordinasi & Review Mingguan (Setiap Jumat)', 'desc' => 'Memeriksa progres tugas 7 divisi, kendala lapangan, dan input data KPI mingguan setiap hari Jumat.', 'output' => 'Notulensi evaluasi mingguan & prioritas minggu depan'],
            ['no' => 10, 'div' => 'DIV-1', 'week' => 5, 'freq' => 'Bulanan', 'priority' => 'tinggi', 'pic' => 'Strategist', 'title' => 'Laporan & Evaluasi Performa Bulan Pertama', 'desc' => 'Merangkum pencapaian fondasi digital, respons konten perdana, realisasi anggaran bulan ke-1, dan kesiapan kampanye iklan.', 'output' => 'Laporan Bulanan Bulan 1 di menu Reports'],
            ['no' => 11, 'div' => 'DIV-1', 'week' => 9, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Pemilik / Strategist', 'title' => 'Evaluasi Tengah Proyek (Mid-Project Audit Minggu 9)', 'desc' => 'Melakukan audit menyeluruh progres KPI Minggu 1–8 dibandingkan target 3 bulan, mengidentifikasi kanal paling efektif dan kendala terbesar.', 'output' => 'Laporan Evaluasi Tengah Proyek & daftar perbaikan'],
            ['no' => 12, 'div' => 'DIV-1', 'week' => 9, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Strategist', 'title' => 'Penyesuaian Strategi & Realokasi Anggaran Bulan 3', 'desc' => 'Merevisi fokus konten, promo, dan alokasi budget berdasarkan hasil evaluasi minggu ke-9 untuk memaksimalkan omzet bulan terakhir.', 'output' => 'Rencana penyesuaian strategi & realokasi budget disetujui'],
            ['no' => 13, 'div' => 'DIV-1', 'week' => 12, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Pemilik / Strategist', 'title' => 'Evaluasi Akhir & Laporan Komprehensif 3 Bulan', 'desc' => 'Menyusun laporan akhir proyek membandingkan data baseline Minggu 1 vs capaian Minggu 12, total biaya, ROAS, dan pertumbuhan omzet.', 'output' => 'Laporan Akhir 3 Bulan (PDF & Excel)'],
            ['no' => 14, 'div' => 'DIV-1', 'week' => 12, 'freq' => 'Sekali', 'priority' => 'sedang', 'pic' => 'Strategist', 'title' => 'Perencanaan Roadmap Digital Marketing Kuartal Berikutnya', 'desc' => 'Menyusun target baru, jadwal kampanye musiman, dan daftar perbaikan berkelanjutan untuk 3 bulan berikutnya.', 'output' => 'Dokumen Roadmap Kuartal 2'],

            // ================= DIV-2: CONTENT & COPYWRITING (15 Tugas: T-015 - T-029) =================
            ['no' => 15, 'div' => 'DIV-2', 'week' => 2, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Content Planner', 'title' => 'Penentuan Tone of Voice & Gaya Bahasa Brand', 'desc' => 'Menetapkan karakter komunikasi warung (santai, akrab, ramah lokal) agar konsisten di seluruh caption, story, dan balasan chat.', 'output' => 'Panduan gaya bahasa & contoh kalimat khas warung'],
            ['no' => 16, 'div' => 'DIV-2', 'week' => 2, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Content Planner', 'title' => 'Pemetaan 5 Content Pillar & Proporsi Konten', 'desc' => 'Menyusun bank ide berdasarkan 5 pilar: Menu & Produk 30%, Behind the Scenes 20%, Promo 20%, Testimoni/UGC 15%, Edukasi/Hiburan 15%.', 'output' => 'Bank 30 ide konten terkelompok per pilar'],
            ['no' => 17, 'div' => 'DIV-2', 'week' => 3, 'freq' => 'Sekali', 'priority' => 'sedang', 'pic' => 'Content Planner', 'title' => 'Penulisan Bio Profil Instagram, TikTok & Facebook', 'desc' => 'Menyusun bio singkat yang jelas mencakup menu andalan, lokasi, jam buka, USP, dan ajakan klik link pemesanan.', 'output' => 'Teks bio final siap pasang di 3 platform'],
            ['no' => 18, 'div' => 'DIV-2', 'week' => 3, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Content Planner', 'title' => 'Penulisan Deskripsi Menu Menggugah Selera', 'desc' => 'Menulis deskripsi singkat penuh sensori untuk setiap menu makanan & minuman agar menarik di website, katalog WA, dan GoFood/GrabFood.', 'output' => 'Daftar deskripsi copywriting seluruh menu'],
            ['no' => 19, 'div' => 'DIV-2', 'week' => 3, 'freq' => 'Sekali', 'priority' => 'sedang', 'pic' => 'Content Planner', 'title' => 'Riset Bank Hashtag Lokal & Kuliner', 'desc' => 'Menyusun 3 set hashtag kombinasi (lokal kota/kecamatan, kategori kuliner, dan nama menu) untuk meningkatkan jangkauan organik.', 'output' => '3 grup bank hashtag siap pakai'],
            ['no' => 20, 'div' => 'DIV-2', 'week' => 4, 'freq' => 'Bulanan', 'priority' => 'tinggi', 'pic' => 'Content Planner', 'title' => 'Penyusunan Kalender Konten Bulanan (Bulan 1)', 'desc' => 'Menjadwalkan topik, format (Feed/Reels/TikTok/Story), pilar, dan jam posting selama 4 minggu pertama di Content Calendar.', 'output' => 'Kalender konten Bulan 1 disetujui di Approval Center'],
            ['no' => 21, 'div' => 'DIV-2', 'week' => 4, 'freq' => 'Mingguan', 'priority' => 'tinggi', 'pic' => 'Content Planner', 'title' => 'Penulisan Caption Promosi Menu Unggulan', 'desc' => 'Membuat caption rutin menggunakan formula Hook, Cerita/Manfaat, Penawaran, CTA, dan Hashtag untuk postingan feed & reels.', 'output' => 'Minimal 4–5 caption siap publikasi per minggu'],
            ['no' => 22, 'div' => 'DIV-2', 'week' => 4, 'freq' => 'Mingguan', 'priority' => 'tinggi', 'pic' => 'Content Planner', 'title' => 'Pembuatan Naskah Video Pendek & Hook 3 Detik Pertama', 'desc' => 'Menulis skrip video pendek TikTok/Reels berdurasi 15–45 detik yang dibuka dengan hook visual/kalimat kuat di 3 detik pertama.', 'output' => 'Minimal 3 naskah Reels/TikTok per minggu'],
            ['no' => 23, 'div' => 'DIV-2', 'week' => 4, 'freq' => 'Harian', 'priority' => 'sedang', 'pic' => 'Content Planner', 'title' => 'Perencanaan Konten Story Interaktif Harian', 'desc' => 'Membuat ide Story harian seperti polling menu makan siang, Q&A level pedas, hitung mundur promo, dan suasana dapur.', 'output' => 'Jadwal teks & stiker Story harian'],
            ['no' => 24, 'div' => 'DIV-2', 'week' => 5, 'freq' => 'Mingguan', 'priority' => 'sedang', 'pic' => 'Content Planner', 'title' => 'Penulisan Konten Behind the Scenes Dapur & Bahan Segar', 'desc' => 'Membuat cerita kejujuran kualitas bahan, proses ulek sambal dadakan, dan kebersihan dapur untuk membangun kepercayaan pelanggan.', 'output' => '2 konten cerita Behind the Scenes per minggu'],
            ['no' => 25, 'div' => 'DIV-2', 'week' => 6, 'freq' => 'Bulanan', 'priority' => 'tinggi', 'pic' => 'Content Planner', 'title' => 'Penyusunan Kalender Konten Bulan 2', 'desc' => 'Menyusun kalender konten bulan kedua terintegrasi dengan jadwal kolaborasi influencer, giveaway, dan promo jam sepi.', 'output' => 'Kalender konten Bulan 2 di Content Calendar'],
            ['no' => 26, 'div' => 'DIV-2', 'week' => 7, 'freq' => 'Mingguan', 'priority' => 'tinggi', 'pic' => 'Content Planner', 'title' => 'Copywriting Kampanye Giveaway & Promo Mingguan', 'desc' => 'Menulis syarat giveaway yang mudah dipahami, pengumuman pemenang, serta caption promo Happy Hour dan Paket Mahasiswa.', 'output' => 'Set copywriting giveaway & promo mingguan'],
            ['no' => 27, 'div' => 'DIV-2', 'week' => 8, 'freq' => 'Mingguan', 'priority' => 'sedang', 'pic' => 'Content Planner', 'title' => 'Pengolahan Copy Testimoni & Konten UGC Pelanggan', 'desc' => 'Mengubah ulasan positif Google Maps dan story pelanggan menjadi narasi konten testimoni yang meyakinkan calon pembeli baru.', 'output' => '2 konten testimoni/UGC siap tayang per minggu'],
            ['no' => 28, 'div' => 'DIV-2', 'week' => 10, 'freq' => 'Bulanan', 'priority' => 'tinggi', 'pic' => 'Content Planner', 'title' => 'Penyusunan Kalender Konten Bulan 3 & Artikel Edukasi', 'desc' => 'Membuat kalender konten bulan ketiga lengkap dengan konten edukasi kuliner dan materi promosi program loyalitas & paket kantor.', 'output' => 'Kalender konten Bulan 3 & 2 draf artikel edukasi'],
            ['no' => 29, 'div' => 'DIV-2', 'week' => 11, 'freq' => 'Mingguan', 'priority' => 'sedang', 'pic' => 'Content Planner', 'title' => 'Audit Konten Top-Performing & Repurpose Materi Terbaik', 'desc' => 'Mengidentifikasi 5 konten dengan interaksi dan klik WA tertinggi lalu mengemas ulang ke format lain (Feed ke Reels/Carousel).', 'output' => 'Daftar top konten & 3 materi konten repurpose'],

            // ================= DIV-3: VISUAL PRODUCTION (13 Tugas: T-030 - T-042) =================
            ['no' => 30, 'div' => 'DIV-3', 'week' => 2, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Creative Designer', 'title' => 'Pembuatan Panduan Identitas Visual (Logo, Warna & Font)', 'desc' => 'Menetapkan logo warung, 3 warna utama brand, jenis huruf mudah dibaca, dan gaya bingkai agar seluruh materi terlihat profesional.', 'output' => 'Mini Brand Guideline 1 halaman tersimpan di Media Assets'],
            ['no' => 31, 'div' => 'DIV-3', 'week' => 2, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Creative Designer', 'title' => 'Sesi Pemotretan Seluruh Menu Utama & Minuman', 'desc' => 'Memotret seluruh menu unggulan dengan pencahayaan natural, angle 45 derajat & flat-lay, serta penataan piring yang menggugah selera.', 'output' => 'Minimal 15 foto menu resolusi tinggi di Media Assets'],
            ['no' => 32, 'div' => 'DIV-3', 'week' => 2, 'freq' => 'Sekali', 'priority' => 'sedang', 'pic' => 'Creative Designer', 'title' => 'Pemotretan Suasana Warung, Dapur & Tim Pelayanan', 'desc' => 'Mengambil foto area makan yang bersih, kasir, proses masak dapur, dan senyum ramah tim untuk konten kepercayaan & Google Maps.', 'output' => '10 foto suasana warung & tim di Media Assets'],
            ['no' => 33, 'div' => 'DIV-3', 'week' => 2, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Creative Designer', 'title' => 'Pembuatan Template Desain Feed & Story Instagram', 'desc' => 'Membuat template reusable untuk pengumuman promo, menu harga, testimoni pelanggan, dan tips kuliner agar produksi harian cepat.', 'output' => '5 template desain siap pakai (Feed & Story)'],
            ['no' => 34, 'div' => 'DIV-3', 'week' => 2, 'freq' => 'Sekali', 'priority' => 'sedang', 'pic' => 'Creative Designer', 'title' => 'Desain Daftar Menu Digital & Menu Cetak QR', 'desc' => 'Merancang tampilan daftar menu digital rapi untuk WhatsApp/Website dan desain kartu meja berisi QR ulasan Google Maps.', 'output' => 'File desain menu digital & stiker/stand QR ulasan'],
            ['no' => 35, 'div' => 'DIV-3', 'week' => 3, 'freq' => 'Sekali', 'priority' => 'sedang', 'pic' => 'Creative Designer', 'title' => 'Desain Banner Toko GoFood, GrabFood, ShopeeFood & Website', 'desc' => 'Menyiapkan ukuran banner khusus masing-masing platform pesan antar dan header website agar foto menu tidak terpotong.', 'output' => 'Paket banner seluruh platform pesan antar & website'],
            ['no' => 36, 'div' => 'DIV-3', 'week' => 4, 'freq' => 'Mingguan', 'priority' => 'tinggi', 'pic' => 'Creative Designer', 'title' => 'Pengambilan Footage Video Memasak & Plating (B-Roll)', 'desc' => 'Merekam video pendek close-up bunyi gorengan renyah, ulekan sambal, kepulan nasi hangat, dan penyajian untuk stok video Reels/TikTok.', 'output' => 'Bank klip B-roll video vertikal 9:16 mingguan'],
            ['no' => 37, 'div' => 'DIV-3', 'week' => 4, 'freq' => 'Mingguan', 'priority' => 'tinggi', 'pic' => 'Creative Designer', 'title' => 'Editing Video Reels & TikTok Perdana dan Rutin', 'desc' => 'Mengedit video pendek dengan teks layar jelas, transisi cepat, warna makanan cerah, dan musik tren yang relevan.', 'output' => 'Minimal 3 video Reels/TikTok teredit per minggu'],
            ['no' => 38, 'div' => 'DIV-3', 'week' => 5, 'freq' => 'Berkala', 'priority' => 'tinggi', 'pic' => 'Creative Designer', 'title' => 'Pembuatan Materi Visual Kreatif Iklan (Foto & Video)', 'desc' => 'Memproduksi 2 variasi visual iklan (desain foto promo mencolok + video 15 detik menggugah selera) untuk kebutuhan A/B Testing Divisi 5.', 'output' => 'Set aset kreatif iklan Meta/TikTok (Feed & Story)'],
            ['no' => 39, 'div' => 'DIV-3', 'week' => 7, 'freq' => 'Mingguan', 'priority' => 'tinggi', 'pic' => 'Creative Designer', 'title' => 'Desain Poster Promo Mingguan & Giveaway', 'desc' => 'Membuat poster digital untuk Happy Hour 15%, Paket Mahasiswa KTM, Flash Sale 20 porsi, dan pengumuman Giveaway.', 'output' => 'Poster digital promo & giveaway di Media Assets'],
            ['no' => 40, 'div' => 'DIV-3', 'week' => 8, 'freq' => 'Mingguan', 'priority' => 'sedang', 'pic' => 'Creative Designer', 'title' => 'Pengemasan Visual Testimoni & Highlight Story Instagram', 'desc' => 'Mendesain ikon Highlight Story (Menu, Lokasi, Testimoni, Promo) dan mengemas tangkapan layar ulasan pelanggan jadi desain menarik.', 'output' => 'Set cover Highlight IG & visual testimoni mingguan'],
            ['no' => 41, 'div' => 'DIV-3', 'week' => 10, 'freq' => 'Berkala', 'priority' => 'sedang', 'pic' => 'Creative Designer', 'title' => 'Pembaruan Materi Visual Iklan Retargeting & Artikel Blog', 'desc' => 'Membuat visual baru untuk iklan retargeting agar audiens tidak bosan (ad fatigue) serta gambar sampul artikel blog SEO.', 'output' => 'Aset visual iklan retargeting & thumbnail artikel blog'],
            ['no' => 42, 'div' => 'DIV-3', 'week' => 11, 'freq' => 'Sekali', 'priority' => 'sedang', 'pic' => 'Creative Designer', 'title' => 'Desain Kartu Loyalitas 10x Gratis 1 & Brosur Paket Kantor', 'desc' => 'Merancang desain kartu stempel loyalitas fisik/digital dan brosur penawaran paket makan siang kantor siap kirim via WhatsApp.', 'output' => 'Desain kartu loyalitas & brosur digital paket kantor'],

            // ================= DIV-4: COMMUNITY & CUSTOMER SERVICE (13 Tugas: T-043 - T-055) =================
            ['no' => 43, 'div' => 'DIV-4', 'week' => 2, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Community Manager', 'title' => 'Setup & Optimasi Profil WhatsApp Business', 'desc' => 'Mengatur profil WhatsApp Business berisi foto profil logo, jam operasional, alamat Google Maps, pesan salam otomatis, dan pesan di luar jam kerja.', 'output' => 'Akun WhatsApp Business aktif & teroptimasi'],
            ['no' => 44, 'div' => 'DIV-4', 'week' => 2, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Community Manager', 'title' => 'Pengisian Katalog Menu & Harga di WhatsApp Business', 'desc' => 'Mengunggah foto, nama, deskripsi, dan harga seluruh menu ke fitur Katalog WhatsApp Business agar pelanggan mudah memilih.', 'output' => 'Katalog WhatsApp Business berisi seluruh menu aktif'],
            ['no' => 45, 'div' => 'DIV-4', 'week' => 2, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Community Manager', 'title' => 'Pembuatan Template Balasan Cepat (Quick Replies) WA & DM', 'desc' => 'Menyiapkan skrip jawaban standar untuk pertanyaan harga, lokasi, jam buka, ketersediaan menu, ongkir, dan cara pemesanan.', 'output' => 'Minimal 8 template balasan cepat siap pakai'],
            ['no' => 46, 'div' => 'DIV-4', 'week' => 2, 'freq' => 'Sekali', 'priority' => 'sedang', 'pic' => 'Community Manager', 'title' => 'Penyusunan SOP Penanganan Komplain Pelanggan', 'desc' => 'Membuat panduan 3 langkah penanganan keluhan (Minta Maaf → Solusi Penggantian/Voucher → Tindak Lanjut) agar ulasan negatif tertangani cepat.', 'output' => 'SOP & skrip penanganan komplain disetujui pemilik'],
            ['no' => 47, 'div' => 'DIV-4', 'week' => 4, 'freq' => 'Harian', 'priority' => 'tinggi', 'pic' => 'Community Manager', 'title' => 'Layanan Balas Cepat Komentar, DM & WhatsApp (< 15 Menit)', 'desc' => 'Membalas seluruh pertanyaan calon pembeli di Instagram, TikTok, Facebook, dan WhatsApp pada jam operasional secara ramah.', 'output' => 'Log respons cepat harian tanpa pesan terabaikan'],
            ['no' => 48, 'div' => 'DIV-4', 'week' => 4, 'freq' => 'Harian', 'priority' => 'tinggi', 'pic' => 'Community Manager', 'title' => 'Pencatatan Harian Pesanan dari Media Sosial & Online', 'desc' => 'Mencatat setiap pesanan masuk dari WhatsApp, IG, TikTok, GoFood, GrabFood, dan ShopeeFood ke menu Order Management.', 'output' => 'Data pesanan harian tercatat rapi per sumber kanal'],
            ['no' => 49, 'div' => 'DIV-4', 'week' => 5, 'freq' => 'Mingguan', 'priority' => 'sedang', 'pic' => 'Community Manager', 'title' => 'Pembangunan Database Pelanggan & Segmentasi', 'desc' => 'Mencatat nama, kontak WhatsApp, akun Instagram, frekuensi order, dan menu favorit pelanggan di menu Customer Management.', 'output' => 'Database pelanggan terkelompok (Reguler, Loyal, VIP)'],
            ['no' => 50, 'div' => 'DIV-4', 'week' => 7, 'freq' => 'Mingguan', 'priority' => 'tinggi', 'pic' => 'Community Manager', 'title' => 'Pengelolaan Peserta & Pemenang Giveaway Pelanggan', 'desc' => 'Memverifikasi syarat peserta giveaway, menjawab pertanyaan peserta, dan menghubungi pemenang untuk pengambilan hadiah.', 'output' => 'Rekap peserta & dokumentasi penyerahan hadiah giveaway'],
            ['no' => 51, 'div' => 'DIV-4', 'week' => 8, 'freq' => 'Mingguan', 'priority' => 'tinggi', 'pic' => 'Community Manager', 'title' => 'Kampanye Pengumpulan Ulasan Google Maps via QR Meja', 'desc' => 'Mengajak pelanggan yang puas memindai QR ulasan di meja atau melalui pesan tindak lanjut WhatsApp setelah pesanan diterima.', 'output' => 'Pertumbuhan jumlah ulasan baru & rating >= 4,5'],
            ['no' => 52, 'div' => 'DIV-4', 'week' => 8, 'freq' => 'Mingguan', 'priority' => 'sedang', 'pic' => 'Community Manager', 'title' => 'Pengumpulan & Izin Repost Konten UGC Pelanggan', 'desc' => 'Memantau mention Story/TikTok pelanggan, berterima kasih, meminta izin repost, dan mencatat tautan UGC untuk Divisi Content.', 'output' => 'Minimal 3 konten UGC terverifikasi per minggu'],
            ['no' => 53, 'div' => 'DIV-4', 'week' => 8, 'freq' => 'Mingguan', 'priority' => 'sedang', 'pic' => 'Community Manager', 'title' => 'Balasan Seluruh Ulasan Google Maps & Aplikasi Pesan Antar', 'desc' => 'Membalas secara personal setiap ulasan bintang 1–5 di Google Maps, GoFood, GrabFood, dan ShopeeFood maksimal dalam 24 jam.', 'output' => '100% ulasan pelanggan terjawab dengan sopan'],
            ['no' => 54, 'div' => 'DIV-4', 'week' => 11, 'freq' => 'Mingguan', 'priority' => 'tinggi', 'pic' => 'Community Manager', 'title' => 'Identifikasi & Rancangan Sapaan Pelanggan Inaktif > 30 Hari', 'desc' => 'Menyaring daftar pelanggan yang belum memesan > 30 hari dan menyiapkan draf pesan WhatsApp reaktivasi dengan voucher kecil (wajib disetujui pemilik).', 'output' => 'Daftar pelanggan inaktif & draft broadcast disetujui di Approval Center'],
            ['no' => 55, 'div' => 'DIV-4', 'week' => 11, 'freq' => 'Mingguan', 'priority' => 'sedang', 'pic' => 'Community Manager', 'title' => 'Pencatatan Stempel Loyalitas & Apresiasi Pelanggan Setia', 'desc' => 'Memperbarui catatan jumlah kunjungan/stempel pelanggan loyal (Beli 10 Gratis 1) dan menghubungi pelanggan yang sudah berhak klaim.', 'output' => 'Rekap stempel loyalitas & klaim hadiah pelanggan setia'],

            // ================= DIV-5: ADS & ANALYTICS (13 Tugas: T-056 - T-068) =================
            ['no' => 56, 'div' => 'DIV-5', 'week' => 4, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Ads Specialist', 'title' => 'Setup Akun Meta Business Suite & Akun Iklan', 'desc' => 'Menghubungkan halaman Facebook, akun Instagram profesional, WhatsApp Business, dan metode pembayaran resmi di Meta Business Suite.', 'output' => 'Akun Meta Business & Ads Manager siap jalan'],
            ['no' => 57, 'div' => 'DIV-5', 'week' => 5, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Ads Specialist', 'title' => 'Pemasangan Meta Pixel & TikTok Pixel di Website', 'desc' => 'Memasang kode pelacakan Meta Pixel/TikTok Pixel pada website dan tombol klik WhatsApp untuk mengukur konversi iklan.', 'output' => 'Pixel aktif terverifikasi merekam event PageView & Klik WA'],
            ['no' => 58, 'div' => 'DIV-5', 'week' => 5, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Ads Specialist', 'title' => 'Pengaturan Audiens Iklan Lokal (Radius 3–5 km, 17–45 Th)', 'desc' => 'Membuat saved audience lokal radius 3–5 km dari titik warung, usia 17–45 tahun, minat kuliner/makanan pedas/pesan antar.', 'output' => 'Profil audiens lokal tersimpan & siap digunakan'],
            ['no' => 59, 'div' => 'DIV-5', 'week' => 5, 'freq' => 'Berkala', 'priority' => 'tinggi', 'pic' => 'Ads Specialist', 'title' => 'Peluncuran Iklan Uji Coba Budget Kecil (Click-to-WhatsApp)', 'desc' => 'Menjalankan kampanye iklan perdana dengan anggaran terbatas (Rp30.000–Rp50.000/hari) mengarah langsung ke pesan WhatsApp.', 'output' => 'Kampanye iklan uji coba aktif tercatat di modul Ads'],
            ['no' => 60, 'div' => 'DIV-5', 'week' => 5, 'freq' => 'Mingguan', 'priority' => 'tinggi', 'pic' => 'Ads Specialist', 'title' => 'Input & Pemantauan KPI Tracker Mingguan (Setiap Jumat)', 'desc' => 'Memasukkan data aktual followers, reach, ER, klik WA, pengunjung web, pesanan, omzet, dan biaya iklan setiap hari Jumat di KPI Tracker.', 'output' => 'Baris KPI mingguan terisi lengkap dengan ROAS otomatis'],
            ['no' => 61, 'div' => 'DIV-5', 'week' => 6, 'freq' => 'Berkala', 'priority' => 'tinggi', 'pic' => 'Ads Specialist', 'title' => 'Pelaksanaan A/B Testing Materi Iklan (Foto vs Video)', 'desc' => 'Membandingkan performa iklan berbentuk foto promo vs video pendek memasak pada audiens yang sama selama 7 hari.', 'output' => 'Hasil perbandingan CTR, CPC, dan Biaya per Pesan'],
            ['no' => 62, 'div' => 'DIV-5', 'week' => 6, 'freq' => 'Berkala', 'priority' => 'sedang', 'pic' => 'Ads Specialist', 'title' => 'A/B Testing Variasi Headline & Penawaran Promo', 'desc' => 'Menguji 2 variasi teks headline (fokus rasa/porsi vs fokus harga/diskon) untuk menemukan pesan iklan dengan konversi tertinggi.', 'output' => 'Headline pemenang dengan biaya per pesan terendah'],
            ['no' => 63, 'div' => 'DIV-5', 'week' => 6, 'freq' => 'Mingguan', 'priority' => 'tinggi', 'pic' => 'Ads Specialist', 'title' => 'Evaluasi Performa Iklan & Audit Peringatan ROAS < 2', 'desc' => 'Mengecek metrik CTR, CPC, CPM, Biaya per Pesan, dan ROAS (acuan minimal 3x). Jika ROAS < 2 selama 7 hari, hentikan atau perbaiki materi/audiens.', 'output' => 'Catatan evaluasi iklan mingguan & tindakan optimasi'],
            ['no' => 64, 'div' => 'DIV-5', 'week' => 7, 'freq' => 'Berkala', 'priority' => 'sedang', 'pic' => 'Ads Specialist', 'title' => 'Peluncuran Iklan Promo Jam Sepi & Akhir Pekan', 'desc' => 'Menjadwalkan iklan khusus pada jam menjelang jam sepi (11.00–15.00) atau akhir pekan untuk mendongkrak pesanan di jam lengang.', 'output' => 'Kampanye iklan terjadwal khusus jam sepi/weekend'],
            ['no' => 65, 'div' => 'DIV-5', 'week' => 8, 'freq' => 'Mingguan', 'priority' => 'sedang', 'pic' => 'Ads Specialist', 'title' => 'Analisis Konversi Klik WhatsApp ke Pesanan Aktual', 'desc' => 'Membandingkan jumlah klik link/iklan WhatsApp dengan jumlah pesanan yang benar-benar terjadi bersama Community Manager.', 'output' => 'Laporan rasio konversi klik ke pesanan & saran perbaikan'],
            ['no' => 66, 'div' => 'DIV-5', 'week' => 10, 'freq' => 'Berkala', 'priority' => 'tinggi', 'pic' => 'Ads Specialist', 'title' => 'Scale-Up Anggaran Iklan Terbaik (ROAS >= 3x)', 'desc' => 'Mengajukan kenaikan anggaran bertahap (20–30%) khusus pada ad set pemenang dengan ROAS >= 3x setelah disetujui pemilik.', 'output' => 'Proposal scale-up budget disetujui di Approval Center'],
            ['no' => 67, 'div' => 'DIV-5', 'week' => 10, 'freq' => 'Berkala', 'priority' => 'tinggi', 'pic' => 'Ads Specialist', 'title' => 'Peluncuran Kampanye Retargeting Audiens Hangat', 'desc' => 'Menayangkan iklan pengingat promo khusus bagi orang yang pernah mengunjungi IG, menonton video >50%, atau mengunjungi website.', 'output' => 'Kampanye retargeting berjalan & tercatat metriknya'],
            ['no' => 68, 'div' => 'DIV-5', 'week' => 12, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Ads Specialist', 'title' => 'Analisis Akhir ROI Iklan & Pertumbuhan KPI 12 Minggu', 'desc' => 'Merangkum total biaya iklan, total omzet dari iklan, ROAS rata-rata 3 bulan, serta grafik pertumbuhan seluruh KPI utama.', 'output' => 'Ringkasan analitik akhir untuk Laporan 3 Bulan'],

            // ================= DIV-6: PROMOTION & PARTNERSHIP (13 Tugas: T-069 - T-081) =================
            ['no' => 69, 'div' => 'DIV-6', 'week' => 3, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Partnership Officer', 'title' => 'Pendaftaran & Optimasi Toko GoFood, GrabFood & ShopeeFood', 'desc' => 'Melengkapi profil toko, jam buka, foto menu, kategori paket hemat, dan pengaturan promo merchant di 3 aplikasi pesan antar.', 'output' => 'Toko aktif & rapi di GoFood, GrabFood, dan ShopeeFood'],
            ['no' => 70, 'div' => 'DIV-6', 'week' => 3, 'freq' => 'Sekali', 'priority' => 'sedang', 'pic' => 'Partnership Officer', 'title' => 'Perhitungan Margin & Struktur Harga Paket Bundling', 'desc' => 'Menghitung HPP dan margin setiap menu agar setiap promo bundling dan diskon platform online tetap menghasilkan profit sehat.', 'output' => 'Daftar paket bundling lengkap dengan simulasi margin'],
            ['no' => 71, 'div' => 'DIV-6', 'week' => 5, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Partnership Officer', 'title' => 'Pembuatan Daftar 15 Calon Mitra Lokal (Influencer, Kampus, Kantor)', 'desc' => 'Mengumpulkan data 15 prospek mitra potensial: food blogger lokal, micro-influencer, komunitas kuliner, BEM kampus, dan kantor sekitar.', 'output' => '15 data calon mitra tercatat di Partnership Management'],
            ['no' => 72, 'div' => 'DIV-6', 'week' => 5, 'freq' => 'Berkala', 'priority' => 'tinggi', 'pic' => 'Partnership Officer', 'title' => 'Pengiriman Pesan Penawaran Kolaborasi Gelombang 1', 'desc' => 'Menghubungi 5–8 food blogger dan micro-influencer lokal dengan penawaran barter makan gratis atau biaya kolaborasi terjangkau.', 'output' => 'Minimal 5 penawaran terkirim & status terpantau'],
            ['no' => 73, 'div' => 'DIV-6', 'week' => 6, 'freq' => 'Berkala', 'priority' => 'tinggi', 'pic' => 'Partnership Officer', 'title' => 'Eksekusi Kolaborasi Food Blogger / Micro-Influencer Pertama', 'desc' => 'Menyambut kunjungan mitra kuliner, memastikan sajian terbaik, menyepakati jadwal posting, dan mencatat hasil lonjakan pesanan/followers.', 'output' => 'Minimal 1–2 konten kolaborasi tayang & estimasi ROI tercatat'],
            ['no' => 74, 'div' => 'DIV-6', 'week' => 7, 'freq' => 'Mingguan', 'priority' => 'tinggi', 'pic' => 'Partnership Officer', 'title' => 'Peluncuran Promo Happy Hour Jam Sepi (Diskon 15% 14.00–16.00)', 'desc' => 'Menjalankan promo diskon 15% khusus pukul 14.00–16.00 untuk menarik pengunjung di jam lengang setelah makan siang.', 'output' => 'Promo Happy Hour aktif & jumlah klaim harian tercatat'],
            ['no' => 75, 'div' => 'DIV-6', 'week' => 7, 'freq' => 'Mingguan', 'priority' => 'tinggi', 'pic' => 'Partnership Officer', 'title' => 'Peluncuran Paket Hemat Mahasiswa (Tunjukkan KTM)', 'desc' => 'Menawarkan paket nasi + ayam/lauk + es teh dengan harga hemat khusus pelajar/mahasiswa yang menunjukkan kartu identitas.', 'output' => 'Promo Paket Mahasiswa aktif & dipromosikan di sekitar kampus'],
            ['no' => 76, 'div' => 'DIV-6', 'week' => 7, 'freq' => 'Mingguan', 'priority' => 'sedang', 'pic' => 'Partnership Officer', 'title' => 'Aktivasi Promo Gratis Es Teh untuk Unggah Story & Tag Akun', 'desc' => 'Memberikan es teh manis gratis bagi pelanggan dine-in yang mengunggah foto makanan ke IG/TikTok Story dan menandai akun warung.', 'output' => 'Promo UGC Story berjalan & meningkatkan mention organik'],
            ['no' => 77, 'div' => 'DIV-6', 'week' => 7, 'freq' => 'Berkala', 'priority' => 'tinggi', 'pic' => 'Partnership Officer', 'title' => 'Pelaksanaan Program Giveaway Bulanan Berhadiah Paket Makan', 'desc' => 'Mengadakan giveaway komentar/tag teman berhadiah voucher makan atau paket keluarga untuk mendongkrak jangkauan dan followers lokal.', 'output' => 'Program giveaway sukses dijalankan & dievaluasi'],
            ['no' => 78, 'div' => 'DIV-6', 'week' => 8, 'freq' => 'Mingguan', 'priority' => 'sedang', 'pic' => 'Partnership Officer', 'title' => 'Promo Paket Keluarga Akhir Pekan & Flash Sale 20 Porsi', 'desc' => 'Menjalankan paket makan keluarga di hari Sabtu–Minggu serta Flash Sale 1 jam dengan kuota terbatas 20 porsi untuk menciptakan urgensi.', 'output' => 'Paket akhir pekan & Flash Sale berjalan dengan rekap penjualan'],
            ['no' => 79, 'div' => 'DIV-6', 'week' => 9, 'freq' => 'Berkala', 'priority' => 'sedang', 'pic' => 'Partnership Officer', 'title' => 'Evaluasi & Optimasi Promo Aplikasi Pesan Antar (GoFood/GrabFood/ShopeeFood)', 'desc' => 'Meninjau efektivitas voucher diskon platform pesan antar dan memilih skema promo aplikasi dengan potongan paling menguntungkan.', 'output' => 'Laporan evaluasi promo pesan antar & penyesuaian voucher'],
            ['no' => 80, 'div' => 'DIV-6', 'week' => 11, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Partnership Officer', 'title' => 'Peluncuran Program Loyalitas Beli 10 Kali Gratis 1 Porsi', 'desc' => 'Menerapkan program loyalitas sederhana bagi pelanggan setia beserta pencatatan stempel untuk mendorong pembelian berulang.', 'output' => 'Program loyalitas resmi berjalan & diikuti pelanggan'],
            ['no' => 81, 'div' => 'DIV-6', 'week' => 11, 'freq' => 'Berkala', 'priority' => 'tinggi', 'pic' => 'Partnership Officer', 'title' => 'Penawaran Paket Makan Siang Kantor & Langganan Mingguan', 'desc' => 'Mengirimkan brosur dan penawaran paket nasi kotak/langganan makan siang ke minimal 5 kantor, klinik, atau toko sekitar warung.', 'output' => 'Minimal 5 kantor dihubungi & data prospek B2B tercatat'],

            // ================= DIV-7: WEBSITE & DIGITAL PRESENCE (12 Tugas: T-082 - T-093) =================
            ['no' => 82, 'div' => 'DIV-7', 'week' => 2, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Web Admin', 'title' => 'Pembelian & Pengaturan Domain serta Hosting Dasar', 'desc' => 'Memilih nama domain yang mudah diingat sesuai nama warung, mengatur SSL (HTTPS), dan menyiapkan hosting yang cepat diakses dari HP.', 'output' => 'Domain aktif dengan HTTPS siap dipasang website'],
            ['no' => 83, 'div' => 'DIV-7', 'week' => 2, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Web Admin', 'title' => 'Pembuatan & Optimasi Halaman Link Bio (Instagram & TikTok)', 'desc' => 'Menyusun halaman tautan bio terpadu berisi tombol Pesan WhatsApp, Lokasi Google Maps, Menu & Harga, GoFood, GrabFood, dan ShopeeFood.', 'output' => 'Link bio aktif terpasang di profil IG & TikTok'],
            ['no' => 84, 'div' => 'DIV-7', 'week' => 3, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Web Admin', 'title' => 'Pembuatan Website Dasar Warung (Beranda, Menu, Lokasi, Kontak)', 'desc' => 'Membangun website sederhana dan mobile-friendly menampilkan profil warung, daftar menu + harga, galeri foto, peta lokasi, dan tombol WhatsApp.', 'output' => 'Website warung aktif & mudah dibuka di smartphone'],
            ['no' => 85, 'div' => 'DIV-7', 'week' => 3, 'freq' => 'Sekali', 'priority' => 'tinggi', 'pic' => 'Web Admin', 'title' => 'Verifikasi & Optimasi Lengkap Google Business Profile (Maps)', 'desc' => 'Melengkapi kategori usaha, jam buka akurat, nomor WhatsApp, link website, atribut layanan, dan minimal 10 foto menu di Google Maps.', 'output' => 'Profil Google Business terverifikasi & skor kelengkapan 100%'],
            ['no' => 86, 'div' => 'DIV-7', 'week' => 3, 'freq' => 'Sekali', 'priority' => 'sedang', 'pic' => 'Web Admin', 'title' => 'Riset Kata Kunci SEO Lokal & Pengaturan Meta Tag Website', 'desc' => 'Menentukan kata kunci pencarian lokal (mis. ayam geprek enak dekat sini, warung makan murah) serta mengisi Title & Meta Description tiap halaman.', 'output' => 'Daftar kata kunci lokal & meta tag SEO terpasang'],
            ['no' => 87, 'div' => 'DIV-7', 'week' => 4, 'freq' => 'Sekali', 'priority' => 'sedang', 'pic' => 'Web Admin', 'title' => 'Pemasangan Pelacakan Trafik & Klik Tombol WhatsApp', 'desc' => 'Memasang pencatatan pengunjung website, sumber trafik, halaman populer, dan jumlah klik tombol pesan WhatsApp.', 'output' => 'Data pengunjung & klik WA mulai tercatat mingguan'],
            ['no' => 88, 'div' => 'DIV-7', 'week' => 5, 'freq' => 'Mingguan', 'priority' => 'sedang', 'pic' => 'Web Admin', 'title' => 'Update Postingan & Foto Mingguan di Google Business Profile', 'desc' => 'Mengunggah kabar promo mingguan atau foto menu baru ke fitur Postingan Google Business Profile agar aktif di pencarian Google Maps.', 'output' => 'Minimal 1 update Google Business Profile per minggu'],
            ['no' => 89, 'div' => 'DIV-7', 'week' => 6, 'freq' => 'Berkala', 'priority' => 'sedang', 'pic' => 'Web Admin', 'title' => 'Pembuatan Halaman Khusus Promosi & Paket Hemat di Website', 'desc' => 'Membuat halaman promo di website yang menjadi tujuan klik iklan maupun link bio agar pengunjung langsung paham penawaran aktif.', 'output' => 'Halaman promosi aktif dengan CTA langsung ke WhatsApp'],
            ['no' => 90, 'div' => 'DIV-7', 'week' => 8, 'freq' => 'Berkala', 'priority' => 'sedang', 'pic' => 'Web Admin', 'title' => 'Optimasi Kecepatan Halaman & Tampilan Mobile Website', 'desc' => 'Mengompresi ukuran foto menu agar loading website < 3 detik di jaringan seluler dan memastikan tombol pesan mudah diklik jempol.', 'output' => 'Website ringan & responsif di perangkat smartphone'],
            ['no' => 91, 'div' => 'DIV-7', 'week' => 10, 'freq' => 'Berkala', 'priority' => 'tinggi', 'pic' => 'Web Admin', 'title' => 'Publikasi 2 Artikel Blog SEO Kuliner Lokal', 'desc' => 'Mempublikasikan artikel SEO lokal (contoh: rekomendasi makan siang hemat & rahasia sambal segar) dengan tautan internal ke halaman menu.', 'output' => '2 artikel blog SEO terbit & terindeks Google'],
            ['no' => 92, 'div' => 'DIV-7', 'week' => 11, 'freq' => 'Mingguan', 'priority' => 'sedang', 'pic' => 'Web Admin', 'title' => 'Pembaruan Daftar Menu, Harga & Galeri Foto Terbaru', 'desc' => 'Memastikan kesesuaian harga menu, menu musiman, serta menambahkan foto pelanggan dan paket kantor terbaru di website.', 'output' => 'Informasi menu & harga sinkron di website dan Google Maps'],
            ['no' => 93, 'div' => 'DIV-7', 'week' => 12, 'freq' => 'Bulanan', 'priority' => 'sedang', 'pic' => 'Web Admin', 'title' => 'Evaluasi Performa Website, SEO Lokal & Konversi Link Bio', 'desc' => 'Menyusun ringkasan total pengunjung website, sumber trafik terbesar, performa pencarian Google Maps, dan tingkat klik tombol WhatsApp selama 3 bulan.', 'output' => 'Laporan performa website & rekomendasi SEO kuartal berikutnya'],
        ];
    }

    /**
     * Default 9 baseline/target indicators.
     *
     * @return list<array<string, mixed>>
     */
    public static function defaultTargets(): array
    {
        return [
            ['metric_key' => 'monthly_revenue', 'metric_label' => 'Omzet Bulanan', 'unit' => 'Rp', 'target_value' => null, 'growth_ref' => 30.0, 'div_code' => 'DIV-1', 'pic' => 'Strategist / Pemilik'],
            ['metric_key' => 'online_orders', 'metric_label' => 'Pesanan Media Sosial / Online', 'unit' => 'pesanan/bln', 'target_value' => 100, 'growth_ref' => null, 'div_code' => 'DIV-4', 'pic' => 'Community Manager'],
            ['metric_key' => 'instagram_followers', 'metric_label' => 'Followers Instagram', 'unit' => 'followers', 'target_value' => 2500, 'growth_ref' => null, 'div_code' => 'DIV-2', 'pic' => 'Content Planner'],
            ['metric_key' => 'tiktok_followers', 'metric_label' => 'Followers TikTok', 'unit' => 'followers', 'target_value' => 3000, 'growth_ref' => null, 'div_code' => 'DIV-2', 'pic' => 'Content Planner'],
            ['metric_key' => 'monthly_reach', 'metric_label' => 'Reach Bulanan', 'unit' => 'akun', 'target_value' => 50000, 'growth_ref' => null, 'div_code' => 'DIV-5', 'pic' => 'Ads Specialist'],
            ['metric_key' => 'engagement_rate', 'metric_label' => 'Engagement Rate', 'unit' => '%', 'target_value' => 5.0, 'growth_ref' => null, 'div_code' => 'DIV-2', 'pic' => 'Content Planner'],
            ['metric_key' => 'whatsapp_clicks', 'metric_label' => 'Klik WhatsApp / Link Pemesanan', 'unit' => 'klik/bln', 'target_value' => 500, 'growth_ref' => null, 'div_code' => 'DIV-7', 'pic' => 'Web Admin'],
            ['metric_key' => 'website_visitors', 'metric_label' => 'Pengunjung Website', 'unit' => 'pengunjung/bln', 'target_value' => 1000, 'growth_ref' => null, 'div_code' => 'DIV-7', 'pic' => 'Web Admin'],
            ['metric_key' => 'google_maps_rating', 'metric_label' => 'Rating Google Maps', 'unit' => 'bintang', 'target_value' => 4.5, 'growth_ref' => null, 'div_code' => 'DIV-4', 'pic' => 'Community Manager'],
        ];
    }

    /**
     * Default 8 budget categories totaling Rp2.035.000/month and Rp6.105.000/3 months.
     *
     * @return list<array<string, mixed>>
     */
    public static function defaultBudgets(): array
    {
        return [
            ['category' => 'Iklan Meta / TikTok Ads', 'monthly' => 1200000, 'div_code' => 'DIV-5', 'notes' => 'Data simulasi acuan dokumen: iklan lokal radius 3–5 km (Rp40.000/hari)'],
            ['category' => 'Domain & Hosting', 'monthly' => 50000, 'div_code' => 'DIV-7', 'notes' => 'Data simulasi acuan dokumen: biaya rata-rata domain .com dan hosting dasar per bulan'],
            ['category' => 'Langganan Alat Desain', 'monthly' => 60000, 'div_code' => 'DIV-3', 'notes' => 'Data simulasi acuan dokumen: Canva Pro / alat edit video konten'],
            ['category' => 'Produksi Konten', 'monthly' => 200000, 'div_code' => 'DIV-3', 'notes' => 'Data simulasi acuan dokumen: bahan menu sesi foto, properti sederhana, ring light'],
            ['category' => 'Hadiah Giveaway', 'monthly' => 150000, 'div_code' => 'DIV-6', 'notes' => 'Data simulasi acuan dokumen: voucher makan dan paket hadiah giveaway bulanan'],
            ['category' => 'Biaya Kolaborasi Mitra', 'monthly' => 300000, 'div_code' => 'DIV-6', 'notes' => 'Data simulasi acuan dokumen: food blogger lokal & micro-influencer kuliner'],
            ['category' => 'Cetak QR Ulasan & Materi Meja', 'monthly' => 75000, 'div_code' => 'DIV-4', 'notes' => 'Data simulasi acuan dokumen: cetak stiker/stand akrilik QR Google Maps & kartu loyalitas'],
            ['category' => 'Honor / Insentif Tim', 'monthly' => 0, 'div_code' => 'DIV-1', 'notes' => 'Data simulasi acuan dokumen: dapat disesuaikan jika ada bonus tim operasional'],
        ];
    }
}
