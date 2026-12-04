<?php

namespace Database\Seeders;

use App\Models\CashCategory;
use App\Models\CashTransaction;
use App\Models\Dataset;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\FeeRate;
use App\Models\Gallery;
use App\Models\Household;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Models\Survey;
use App\Models\Tenancy;
use App\Models\Testimonial;
use App\Models\User;
use App\Services\CashService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users (Super Admin, Admin, Bendahara, Ketua RT)
        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@rt05.test'],
            ['name' => 'Super Admin RT 05', 'password' => Hash::make('password'), 'role' => User::ROLE_SUPER_ADMIN, 'phone' => '081200000001', 'is_active' => true]
        );
        $admin = User::updateOrCreate(
            ['email' => 'admin@rt05.test'],
            ['name' => 'Sekretaris / Pengurus RT 05', 'password' => Hash::make('password'), 'role' => User::ROLE_ADMIN, 'phone' => '081200000002', 'is_active' => true]
        );
        $bendahara = User::updateOrCreate(
            ['email' => 'bendahara@rt05.test'],
            ['name' => 'Bendahara RT 05', 'password' => Hash::make('password'), 'role' => User::ROLE_BENDAHARA, 'phone' => '081200000003', 'is_active' => true]
        );
        $ketuaRt = User::updateOrCreate(
            ['email' => 'ketuart@rt05.test'],
            ['name' => 'Ketua RT 05', 'password' => Hash::make('password'), 'role' => User::ROLE_KETUA_RT, 'phone' => '081200000004', 'is_active' => true]
        );

        // 2. Site Settings
        $settings = [
            ['org_name', 'RT 05 Villa Balaraja', 'general'],
            ['org_area', 'RW 06, Desa Saga, Kecamatan Balaraja, Kabupaten Tangerang', 'general'],
            ['tagline_id', 'Harmoni Warga, Lingkungan Hijau, & Tata Kelola Transparan', 'general'],
            ['tagline_en', 'Community Harmony, Green Environment, & Transparent Governance', 'general'],
            ['hero_title_id', 'RT 05 Villa Balaraja — Lingkungan Hijau, Mandiri & Transparan', 'hero'],
            ['hero_title_en', 'RT 05 Villa Balaraja — Green, Resilient & Transparent Neighborhood', 'hero'],
            ['hero_subtitle_id', 'Pusat informasi kegiatan warga, pengelolaan lingkungan berkelanjutan, layanan dokumen surat, dan transparansi kas RT 05 RW 06 Desa Saga.', 'hero'],
            ['hero_subtitle_en', 'Hub for community activities, environmental sustainability programs, citizen document services, and RT 05 transparent cash governance.', 'hero'],
            ['contact_email', 'pengurus@rt05villabalaraja.id', 'contact'],
            ['contact_phone', '+62 812-8005-0005', 'contact'],
            ['contact_address', 'Sekretariat RT 05/RW 06 Perumahan Villa Balaraja, Desa Saga, Kec. Balaraja, Kab. Tangerang, Banten', 'contact'],
            ['google_rating', '4.9', 'social_proof'],
            ['google_reviews_count', '128', 'social_proof'],
            ['bank_name', 'Bank BSI / Mandiri', 'donation'],
            ['bank_account_number', '7005-0605-2026', 'donation'],
            ['bank_account_holder', 'Kas Lingkungan & CSR RT 05 Villa Balaraja', 'donation'],
            ['donation_note_id', 'Setiap dukungan donasi & kemitraan CSR digunakan untuk program Eco Edu Farm, energi surya PLTS, pengelolaan sampah terpadu, dan kegiatan sosial warga.', 'donation'],
            ['donation_note_en', 'All donations and CSR partnerships fund our Eco Edu Farm, solar energy initiatives, integrated waste management, and social programs.', 'donation'],
            ['expense_approval_threshold', 500000, 'cash'],
            ['social_instagram', 'https://instagram.com/rt05villabalaraja', 'social'],
            ['social_youtube', 'https://youtube.com/@rt05villabalaraja', 'social'],
        ];
        foreach ($settings as [$key, $val, $group]) {
            SiteSetting::setValue($key, $val, $group);
        }

        // 3. Pages / Sections
        $pages = [
            [
                'slug' => 'tentang',
                'title_id' => 'Tentang RT 05 Villa Balaraja',
                'title_en' => 'About RT 05 Villa Balaraja',
                'body_id' => "RT 05 RW 06 Villa Balaraja adalah organisasi rukun tetangga di Desa Saga, Kecamatan Balaraja yang berkomitmen membangun lingkungan hunian yang bersih, hijau, guyub, dan akuntabel.\n\nMelalui program Eco Edu Farm, pemilahan sampah terpadu, ketahanan energi ramah lingkungan, serta transparansi kas berbasis digital, kami berupaya menghadirkan tata kelola warga modern yang dapat direplikasi oleh lingkungan sekitar.",
                'body_en' => "RT 05 RW 06 Villa Balaraja is a neighborhood association in Saga Village, Balaraja committed to building a clean, green, collaborative, and accountable residential community.\n\nThrough our Eco Edu Farm, integrated waste sorting, clean energy resilience, and digital cash transparency, we pioneer modern neighborhood governance ready for wider replication.",
                'meta_json' => [
                    'vision_id' => 'Menjadi lingkungan RT percontohan yang hijau, mandiri secara ekologis, transparan dalam keuangan, dan rukun dalam kehidupan bermasyarakat.',
                    'vision_en' => 'To become a model neighborhood that is green, ecologically resilient, financially transparent, and harmonious.',
                    'missions_id' => [
                        'Mengurangi timbulan sampah rumah tangga melalui bank sampah dan komposting terpadu.',
                        'Mendorong ketahanan pangan dan energi bersih di tingkat warga.',
                        'Menyelenggarakan pencatatan kas RT yang terbuka, akuntabel, dan terdokumentasi.',
                        'Mempermudah akses layanan administrasi dan dokumen bagi seluruh warga.',
                    ],
                    'missions_en' => [
                        'Reduce household waste through community waste banks and composting.',
                        'Promote household-level food and clean energy resilience.',
                        'Maintain open, accountable, and documented neighborhood financial records.',
                        'Simplify administrative and document services for all residents.',
                    ],
                ],
                'order' => 1,
            ],
            [
                'slug' => 'pengelolaan-limbah',
                'title_id' => 'Pengelolaan Limbah & Ekonomi Sirkular',
                'title_en' => 'Waste Management & Circular Economy',
                'body_id' => "Program pengelolaan limbah RT 05 membagi sampah rumah tangga ke dalam tiga alur utama: organik (diolah menjadi kompos & pakan maggot BSF), anorganik bernilai (disalurkan lewat Bank Sampah RT 05), dan residu terjadwal.\n\nSetiap kilogram sampah terkelola dicatat secara berkala di halaman Data Lingkungan sehingga warga dan mitra CSR dapat memantau dampak nyata pengurangan emisi dan timbulan TPA.",
                'body_en' => "RT 05's waste management program separates household waste into three streams: organic (composting and BSF maggot bioconversion), valuable recyclables (channeled via Bank Sampah RT 05), and scheduled residual pickup.\n\nEvery kilogram diverted is tracked regularly on the Environmental Data page so residents and CSR partners can monitor measurable impact.",
                'meta_json' => [
                    'pillars' => [
                        ['title_id' => 'Pemilahan dari Rumah', 'title_en' => 'Source Separation', 'desc_id' => 'Setiap blok memiliki titik pilah organik, plastik/kertas, dan minyak jelantah.', 'desc_en' => 'Each block has dedicated sorting points for organic, plastics/paper, and used cooking oil.'],
                        ['title_id' => 'Komposting & Maggot BSF', 'title_en' => 'Composting & BSF', 'desc_id' => 'Limbah dapur warga diolah menjadi pupuk padat untuk taman Eco Edu Farm.', 'desc_en' => 'Kitchen scraps become organic fertilizer for our Eco Edu Farm beds.'],
                        ['title_id' => 'Bank Sampah Warga', 'title_en' => 'Community Waste Bank', 'desc_id' => 'Hasil penjualan anorganik mendukung kas sosial dan kegiatan anak-anak.', 'desc_en' => 'Recyclable proceeds support social funds and youth activities.'],
                    ],
                ],
                'order' => 2,
            ],
            [
                'slug' => 'eco-edu-farm',
                'title_id' => 'Model Terpadu Eco Edu Farm',
                'title_en' => 'Integrated Eco Edu Farm Model',
                'body_id' => 'Eco Edu Farm RT 05 menggabungkan kebun hidroponik, budidaya sayuran organik, kolam lele sistem bioflok, dan ruang edukasi terbuka bagi anak-anak serta kunjungan studi banding lingkungan.',
                'body_en' => 'RT 05 Eco Edu Farm integrates hydroponic beds, organic vegetable gardens, biofloc aquaculture, and an open learning space for children and environmental study visits.',
                'order' => 3,
            ],
            [
                'slug' => 'replikasi',
                'title_id' => 'Panduan Replikasi Program Lingkungan RT',
                'title_en' => 'Neighborhood Program Replication Guide',
                'body_id' => "Kami membuka pintu kolaborasi dan replikasi bagi pengurus RT/RW lain di Kecamatan Balaraja maupun luar daerah. Berikut tahapan replikasi yang telah kami jalankan:\n1. Pemetaan potensi warga dan lahan fasum.\n2. Pembentukan tim penggerak lingkungan & bank sampah.\n3. Penerapan pencatatan kas transparan dan kalender kerja bakti.\n4. Kemitraan CSR untuk infrastruktur energi surya & rumah kompos.",
                'body_en' => "We welcome replication and knowledge exchange with other neighborhood committees across Balaraja and beyond. Our four-step framework:\n1. Community & public-space mapping.\n2. Forming waste bank and green taskforces.\n3. Deploying transparent cash tracking and cleanup schedules.\n4. Partnering with CSR sponsors for solar and composting infrastructure.",
                'order' => 4,
            ],
            [
                'slug' => 'yayasan',
                'title_id' => 'Profil Yayasan & Struktur Pengurus',
                'title_en' => 'Foundation Profile & Committee Structure',
                'body_id' => 'Kegiatan keberlanjutan di RT 05 Villa Balaraja bersinergi dengan Yayasan Sahabat Alam Balaraja serta pengurus RW 06 Desa Saga untuk memastikan keberlanjutan pendampingan edukasi lingkungan, pelatihan UMKM hijau, dan pelaporan dampak sosial.',
                'body_en' => 'Sustainability programs at RT 05 Villa Balaraja operate in synergy with Yayasan Sahabat Alam Balaraja and RW 06 Desa Saga to ensure continuous environmental education, green MSME mentoring, and social impact reporting.',
                'meta_json' => [
                    'committee' => [
                        ['role' => 'Ketua RT 05', 'name' => 'Bapak H. Hendra Wijaya'],
                        ['role' => 'Sekretaris', 'name' => 'Ibu Ratna Sari'],
                        ['role' => 'Bendahara', 'name' => 'Bapak Agus Salim'],
                        ['role' => 'Koordinator Lingkungan & Eco Edu Farm', 'name' => 'Bapak Budi Santoso'],
                    ],
                ],
                'order' => 5,
            ],
            [
                'slug' => 'sai',
                'title_id' => 'SAI — Sistem Aksi & Inovasi Warga',
                'title_en' => 'SAI — Community Action & Innovation System',
                'body_id' => 'SAI (Sistem Aksi & Inovasi) merangkum inisiatif strategis RT 05 dalam ketahanan iklim tingkat mikro: pemantauan curah hujan warga, pemanfaatan energi surya penerangan jalan lingkungan, serta digitalisasi administrasi RT.',
                'body_en' => 'SAI (Community Action & Innovation) brings together RT 05 micro-climate resilience initiatives: community rainfall monitoring, solar street lighting, and neighborhood administration digitization.',
                'order' => 6,
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], array_merge($page, ['is_active' => true]));
        }

        // 4. Partners & Programs
        $partner1 = Partner::updateOrCreate(
            ['name' => 'PT Energi Hijau Nusantara (CSR)'],
            ['website' => 'https://example.org', 'description' => 'Mitra dukungan infrastruktur PLTS penerangan jalan dan rumah kompos RT 05.', 'description_en' => 'CSR partner supporting solar street lighting and community compost house.']
        );
        $partner2 = Partner::updateOrCreate(
            ['name' => 'Yayasan Sahabat Alam Balaraja'],
            ['website' => 'https://example.org', 'description' => 'Pendamping program Eco Edu Farm dan edukasi pemilahan sampah warga.', 'description_en' => 'Community partner for Eco Edu Farm and household waste education.']
        );

        $programs = [
            [
                'slug' => 'eco-edu-farm-rt05',
                'title_id' => 'Eco Edu Farm Terpadu RT 05',
                'title_en' => 'RT 05 Integrated Eco Edu Farm',
                'summary_id' => 'Kebun pangan urban hidroponik, budidaya sayur organik, dan kolam bioflok untuk ketahanan pangan warga.',
                'summary_en' => 'Urban hydroponic garden, organic vegetables, and biofloc aquaculture for neighborhood food security.',
                'content_id' => "Eco Edu Farm memanfaatkan lahan fasum RT 05 seluas 250 m² menjadi pusat produksi sayur segar, kompos organik, dan ruang belajar anak.\n\nHasil panen dibagikan kepada warga lanjut usia serta dijual untuk mendukung operasional taman baca dan kas sosial RT.",
                'content_en' => "Eco Edu Farm transforms 250 sqm of neighborhood public space into a productive hub for fresh vegetables, organic compost, and youth outdoor learning.",
                'status' => 'active',
                'is_featured' => true,
                'started_at' => '2025-06-01',
                'partner_id' => $partner2->id,
            ],
            [
                'slug' => 'ketahanan-energi-plts',
                'title_id' => 'Ketahanan Energi Melalui PLTS Lingkungan',
                'title_en' => 'Community Energy Resilience via Solar PV',
                'summary_id' => 'Pemasangan panel surya (PLTS) untuk penerangan jalan lingkungan dan pompa air kebun warga.',
                'summary_en' => 'Solar PV deployment for neighborhood street lighting and community garden water pumps.',
                'content_id' => 'Melalui kemitraan CSR, RT 05 telah memasang 8 titik lampu jalan tenaga surya dan 1 unit PLTS atap pos ronda berkapasitas 1,2 kWp untuk memangkas biaya listrik bulanan lingkungan.',
                'content_en' => 'Through CSR collaboration, RT 05 installed 8 solar street lights and a 1.2 kWp rooftop solar system at the community guardhouse to reduce monthly electricity expenses.',
                'status' => 'active',
                'is_featured' => true,
                'started_at' => '2026-01-15',
                'partner_id' => $partner1->id,
            ],
            [
                'slug' => 'replikasi-pemberdayaan-komunitas',
                'title_id' => 'Replikasi Pemberdayaan Komunitas RW 06',
                'title_en' => 'Community Empowerment Replication in RW 06',
                'summary_id' => 'Pendampingan replikasi bank sampah dan tata kelola kas transparan ke RT tetangga di Desa Saga.',
                'summary_en' => 'Mentoring neighboring RTs in Desa Saga to replicate waste banking and transparent cash governance.',
                'content_id' => 'Program replikasi telah mendampingi 3 RT di RW 06 Desa Saga dalam membangun SOP pemilahan sampah dan digitalisasi iuran warga.',
                'content_en' => 'Our replication initiative has assisted 3 neighboring RTs in RW 06 Desa Saga with waste sorting SOPs and digital dues management.',
                'status' => 'active',
                'is_featured' => true,
                'started_at' => '2026-04-01',
                'partner_id' => $partner2->id,
            ],
        ];
        foreach ($programs as $prog) {
            Program::updateOrCreate(['slug' => $prog['slug']], $prog);
        }

        // 5. Testimonials
        $testimonials = [
            ['Ibu Siti Aminah', 'Warga Blok B', 'Sejak ada Eco Edu Farm dan pemilahan sampah, lingkungan RT 05 makin asri dan anak-anak senang belajar berkebun.', 'Since Eco Edu Farm and waste sorting launched, RT 05 feels greener and children love learning to garden.'],
            ['Bapak Dedi Kurniawan', 'Mitra CSR Energi Hijau', 'Transparansi laporan program dan kas RT 05 membuat kami sangat percaya diri bermitra untuk proyek PLTS.', 'RT 05 program and financial transparency gave us full confidence to partner on the solar project.'],
            ['Ibu Maya Lestari', 'Ketua PKK RW 06', 'Layanan surat warga yang bisa diunduh langsung dari website sangat membantu warga yang bekerja di luar jam sekretariat.', 'Downloadable citizen letter templates make administration so much easier for working families.'],
        ];
        foreach ($testimonials as [$name, $role, $cid, $cen]) {
            Testimonial::updateOrCreate(
                ['name' => $name],
                ['role' => $role, 'content_id' => $cid, 'content_en' => $cen, 'rating' => 5, 'is_published' => true]
            );
        }

        // 6. Datasets & Entries (Curah Hujan & Sampah Terkelola)
        $rainDataset = Dataset::updateOrCreate(
            ['slug' => 'curah-hujan'],
            ['name_id' => 'Pengukuran Curah Hujan Villa Balaraja', 'name_en' => 'Villa Balaraja Rainfall Measurement', 'unit' => 'mm', 'description' => 'Catatan curah hujan bulanan di pos pantau RT 05.', 'description_en' => 'Monthly rainfall records at RT 05 monitoring post.']
        );
        $rainEntries = [
            ['2026-07-15', 65.4, 'Pos Pantau RT 05', 'Musim kemarau ringan'],
            ['2026-08-15', 48.0, 'Pos Pantau RT 05', 'Kemarau'],
            ['2026-09-15', 92.5, 'Pos Pantau RT 05', 'Peralihan musim'],
            ['2026-10-15', 165.2, 'Pos Pantau RT 05', 'Awal musim hujan'],
            ['2026-11-15', 240.8, 'Pos Pantau RT 05', 'Peningkatan debit drainase aman'],
            ['2026-12-01', 198.0, 'Pos Pantau RT 05', 'Normal'],
        ];
        foreach ($rainEntries as [$date, $val, $loc, $note]) {
            $rainDataset->entries()->updateOrCreate(
                ['measured_at' => $date, 'location' => $loc],
                ['value' => $val, 'note' => $note]
            );
        }

        $wasteDataset = Dataset::updateOrCreate(
            ['slug' => 'sampah-terkelola'],
            ['name_id' => 'Sampah Terpilah Bank Sampah RT 05', 'name_en' => 'RT 05 Sorted Waste Volume', 'unit' => 'kg', 'description' => 'Total sampah organik dan anorganik yang berhasil dialihkan dari TPA.', 'description_en' => 'Total organic and recyclable waste diverted from landfill.']
        );
        $wasteEntries = [
            ['2026-07-28', 310.0, 'Bank Sampah Blok A', 'Organik + Plastik'],
            ['2026-08-28', 345.5, 'Bank Sampah Blok A', 'Peningkatan partisipasi blok C'],
            ['2026-09-28', 390.0, 'Bank Sampah Blok A', 'Stabil'],
            ['2026-10-28', 425.0, 'Bank Sampah Blok A', 'Penambahan komposter baru'],
            ['2026-11-28', 468.5, 'Bank Sampah Blok A', 'Rekor tertinggi'],
        ];
        foreach ($wasteEntries as [$date, $val, $loc, $note]) {
            $wasteDataset->entries()->updateOrCreate(
                ['measured_at' => $date, 'location' => $loc],
                ['value' => $val, 'note' => $note]
            );
        }

        // 7. Gallery (using generated clean SVG/PNG placeholders in public/images)
        $galleryItems = [
            ['Kerja Bakti Saluran & Penghijauan', 'Lingkungan', '2026-10-18', 'Warga RT 05 bergotong royong membersihkan drainase menjelang musim hujan.', 'Residents working together to clean neighborhood drains before the rainy season.'],
            ['Panen Sayur Eco Edu Farm', 'Eco Edu Farm', '2026-11-02', 'Panen perdana kangkung dan pakcoy hidroponik bersama ibu-ibu PKK.', 'First harvest of hydroponic greens with neighborhood mothers.'],
            ['Pemasangan Lampu Jalan PLTS', 'Energi Bersih', '2026-11-12', 'Instalasi lampu penerangan tenaga surya di jalur utama Blok B.', 'Installation of solar street lighting along Block B main road.'],
        ];
        foreach ($galleryItems as $idx => [$title, $album, $date, $capId, $capEn]) {
            Gallery::updateOrCreate(
                ['title' => $title],
                [
                    'album' => $album,
                    'image_path' => 'images/gallery-sample-'.($idx + 1).'.svg',
                    'caption_id' => $capId,
                    'caption_en' => $capEn,
                    'taken_at' => $date,
                    'order' => $idx + 1,
                    'is_featured' => true,
                ]
            );
        }

        // 8. Active Survey
        $survey = Survey::updateOrCreate(
            ['title' => 'Survei Kepuasan Layanan & Program Lingkungan RT 05 (Q4 2026)'],
            [
                'title_en' => 'RT 05 Services & Environmental Program Satisfaction Survey (Q4 2026)',
                'description' => 'Mohon luangkan 2 menit untuk menilai program kebersihan, keamanan, dan transparansi kas RT 05.',
                'description_en' => 'Please take 2 minutes to rate cleanliness, security, and cash transparency in RT 05.',
                'is_active' => true,
                'starts_at' => now()->subDays(10),
                'ends_at' => now()->addDays(60),
            ]
        );
        if ($survey->questions()->count() === 0) {
            $survey->questions()->createMany([
                ['question' => 'Bagaimana penilaian Anda terhadap kebersihan & pengelolaan sampah di RT 05?', 'question_en' => 'How do you rate cleanliness and waste management in RT 05?', 'type' => 'rating', 'options' => ['1', '2', '3', '4', '5'], 'order' => 1],
                ['question' => 'Program apa yang paling Anda harapkan ditingkatkan tahun depan?', 'question_en' => 'Which program would you like prioritized next year?', 'type' => 'choice', 'options' => ['Eco Edu Farm & Taman', 'Keamanan & CCTV/Satpam', 'Lampu Jalan PLTS', 'Kegiatan Pemuda & Anak'], 'order' => 2],
                ['question' => 'Saran atau masukan untuk pengurus RT 05 Villa Balaraja:', 'question_en' => 'Suggestions or feedback for RT 05 committee:', 'type' => 'text', 'is_required' => false, 'order' => 3],
            ]);
        }

        // 9. Cash Categories & Fee Rates
        $catKeamanan = CashCategory::updateOrCreate(['name' => 'Iuran Keamanan', 'type' => 'income'], ['is_iuran' => true, 'is_active' => true]);
        $catKebersihan = CashCategory::updateOrCreate(['name' => 'Iuran Kebersihan', 'type' => 'income'], ['is_iuran' => true, 'is_active' => true]);
        $catKasBulanan = CashCategory::updateOrCreate(['name' => 'Kas Bulanan', 'type' => 'income'], ['is_iuran' => true, 'is_active' => true]);
        $catSumbangan = CashCategory::updateOrCreate(['name' => 'Sumbangan & CSR', 'type' => 'income'], ['is_iuran' => false, 'is_active' => true]);
        CashCategory::updateOrCreate(['name' => 'Dana Kegiatan Warga', 'type' => 'income'], ['is_iuran' => false, 'is_active' => true]);

        $catSatpam = CashCategory::updateOrCreate(['name' => 'Honor Satpam', 'type' => 'expense'], ['is_iuran' => false, 'is_active' => true]);
        $catExpKebersihan = CashCategory::updateOrCreate(['name' => 'Operasional Kebersihan', 'type' => 'expense'], ['is_iuran' => false, 'is_active' => true]);
        $catListrik = CashCategory::updateOrCreate(['name' => 'Listrik Lampu Jalan', 'type' => 'expense'], ['is_iuran' => false, 'is_active' => true]);
        CashCategory::updateOrCreate(['name' => 'Perbaikan Fasum', 'type' => 'expense'], ['is_iuran' => false, 'is_active' => true]);
        $catRapat = CashCategory::updateOrCreate(['name' => 'Konsumsi Rapat', 'type' => 'expense'], ['is_iuran' => false, 'is_active' => true]);
        CashCategory::updateOrCreate(['name' => 'Kegiatan Sosial & 17 Agustus', 'type' => 'expense'], ['is_iuran' => false, 'is_active' => true]);

        FeeRate::firstOrCreate(
            ['category_id' => $catKeamanan->id, 'occupancy_status' => null, 'effective_from' => '2026-01-01'],
            ['amount' => 50000, 'is_active' => true]
        );
        FeeRate::firstOrCreate(
            ['category_id' => $catKebersihan->id, 'occupancy_status' => null, 'effective_from' => '2026-01-01'],
            ['amount' => 30000, 'is_active' => true]
        );
        FeeRate::firstOrCreate(
            ['category_id' => $catKasBulanan->id, 'occupancy_status' => Household::OCCUPANCY_MENETAP, 'effective_from' => '2026-01-01'],
            ['amount' => 20000, 'is_active' => true]
        );
        FeeRate::firstOrCreate(
            ['category_id' => $catKasBulanan->id, 'occupancy_status' => Household::OCCUPANCY_KONTRAK, 'effective_from' => '2026-01-01'],
            ['amount' => 25000, 'is_active' => true]
        );

        // 10. Sample Households (Menetap & Kontrak)
        $householdsData = [
            ['A', '01', 'Bapak H. Hendra Wijaya', '081211110001', 'menetap', 4, '2018-04-10'],
            ['A', '02', 'Bapak Rudi Hartono', '081211110002', 'menetap', 3, '2019-07-15'],
            ['B', '05', 'Ibu Siti Aminah', '081211110003', 'menetap', 5, '2020-02-01'],
            ['B', '08', 'Bapak Wahyu Pratama', '081211110004', 'kontrak', 3, '2025-12-20'],
            ['C', '12', 'Ibu Rina Marlina', '081211110005', 'kontrak', 2, '2026-06-01'],
        ];

        $households = [];
        foreach ($householdsData as [$block, $num, $name, $phone, $status, $members, $moveIn]) {
            $households[] = Household::updateOrCreate(
                ['block' => $block, 'house_number' => $num],
                [
                    'head_name' => $name,
                    'phone' => $phone,
                    'occupancy_status' => $status,
                    'family_members' => $members,
                    'move_in_date' => $moveIn,
                    'is_active' => true,
                ]
            );
        }

        // Tenancies for kontrak houses (one expiring within 30 days!)
        Tenancy::updateOrCreate(
            ['household_id' => $households[3]->id, 'tenant_name' => 'Bapak Wahyu Pratama'],
            [
                'tenant_phone' => '081211110004',
                'owner_name' => 'Bapak Bambang Suryono',
                'owner_phone' => '081399990004',
                'start_date' => '2025-12-20',
                'end_date' => now()->addDays(17)->toDateString(),
                'status' => Tenancy::STATUS_EXPIRING,
                'notes' => 'Kontrak tahunan, perlu konfirmasi perpanjangan.',
            ]
        );
        Tenancy::updateOrCreate(
            ['household_id' => $households[4]->id, 'tenant_name' => 'Ibu Rina Marlina'],
            [
                'tenant_phone' => '081211110005',
                'owner_name' => 'Ibu Dewi Kartika',
                'owner_phone' => '081399990005',
                'start_date' => '2026-06-01',
                'end_date' => now()->addMonths(6)->toDateString(),
                'status' => Tenancy::STATUS_ACTIVE,
                'notes' => 'Pembayaran iuran lancar setiap tanggal 5.',
            ]
        );

        // Generate invoices for current period and seed sample transactions if none exist
        $currentPeriod = now()->format('Y-m');
        $cashService = app(CashService::class);
        $cashService->generateMonthlyInvoices($currentPeriod);

        if (CashTransaction::count() === 0) {
            // Prior month opening balance via sumbangan/saldo awal
            $prevMonth = now()->subMonth();
            CashTransaction::create([
                'type' => CashTransaction::TYPE_INCOME,
                'category_id' => $catSumbangan->id,
                'amount' => 4500000,
                'trx_date' => $prevMonth->copy()->day(2)->toDateString(),
                'method' => 'transfer',
                'description' => 'Saldo awal & dukungan CSR Lingkungan RT 05',
                'status' => CashTransaction::STATUS_APPROVED,
                'created_by' => $bendahara->id,
                'approved_by' => $ketuaRt->id,
                'approved_at' => now(),
                'period' => $prevMonth->format('Y-m'),
            ]);

            CashTransaction::create([
                'type' => CashTransaction::TYPE_EXPENSE,
                'category_id' => $catSatpam->id,
                'amount' => 1200000,
                'trx_date' => $prevMonth->copy()->day(25)->toDateString(),
                'method' => 'transfer',
                'recipient' => 'Tim Keamanan RT 05',
                'description' => 'Honor satpam bulan '.$prevMonth->format('m/Y'),
                'status' => CashTransaction::STATUS_APPROVED,
                'created_by' => $bendahara->id,
                'approved_by' => $ketuaRt->id,
                'approved_at' => now(),
                'period' => $prevMonth->format('Y-m'),
            ]);

            // Current month iuran payments for first 3 households
            $cashService->recordIuranPayment([
                'household_id' => $households[0]->id,
                'amount' => 100000,
                'trx_date' => now()->startOfMonth()->addDays(2)->toDateString(),
                'method' => 'transfer',
            ], $bendahara);

            $cashService->recordIuranPayment([
                'household_id' => $households[1]->id,
                'amount' => 100000,
                'trx_date' => now()->startOfMonth()->addDays(3)->toDateString(),
                'method' => 'tunai',
            ], $bendahara);

            // Current month approved small expenses & 1 pending large expense
            $cashService->recordTransaction([
                'type' => CashTransaction::TYPE_EXPENSE,
                'category_id' => $catListrik->id,
                'amount' => 275000,
                'trx_date' => now()->startOfMonth()->addDays(4)->toDateString(),
                'method' => 'transfer',
                'recipient' => 'PLN Token Penerangan Jalan',
                'description' => 'Token listrik lampu jalan Blok A-C',
            ], $bendahara);

            $cashService->recordTransaction([
                'type' => CashTransaction::TYPE_EXPENSE,
                'category_id' => $catRapat->id,
                'amount' => 150000,
                'trx_date' => now()->startOfMonth()->addDays(5)->toDateString(),
                'method' => 'tunai',
                'recipient' => 'Warung Bu Sari',
                'description' => 'Konsumsi rapat koordinasi pengurus RT 05',
            ], $bendahara);

            $cashService->recordTransaction([
                'type' => CashTransaction::TYPE_EXPENSE,
                'category_id' => $catExpKebersihan->id,
                'amount' => 850000,
                'trx_date' => now()->toDateString(),
                'method' => 'transfer',
                'recipient' => 'CV Kebersihan Mandiri',
                'description' => 'Pengadaan 10 unit tong sampah pilah 3 warna (menunggu persetujuan Ketua RT)',
            ], $bendahara);
        }

        // 11. Document Categories & Sample Downloadable Templates
        $docCats = [
            ['perpindahan-penduduk', 'Perpindahan Penduduk', 'Population Movement', 1],
            ['pengurusan-ktp-kk', 'Pengurusan KTP/KK', 'ID Card & Family Card', 2],
            ['pengurusan-lingkungan', 'Pengurusan Lingkungan', 'Neighborhood Affairs', 3],
            ['lainnya', 'Lainnya', 'Others', 4],
        ];
        $catMap = [];
        foreach ($docCats as [$slug, $name, $nameEn, $order]) {
            $catMap[$slug] = DocumentCategory::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'name_en' => $nameEn, 'order' => $order]
            );
        }

        $sampleDocs = [
            [
                'cat' => 'pengurusan-ktp-kk',
                'title' => 'Formulir Surat Pengantar KTP & Kartu Keluarga (KK)',
                'title_en' => 'ID Card (KTP) & Family Card (KK) Referral Form',
                'desc' => 'Format surat pengantar resmi RT 05/RW 06 untuk pengurusan KTP baru, perpanjangan, atau pembaruan Kartu Keluarga di Desa Saga.',
                'desc_en' => 'Official RT 05/RW 06 referral letter format for new ID cards or Family Card updates.',
                'req' => "1. Fotokopi KTP pemohon & KK lama.\n2. Bukti lunas iuran RT bulan berjalan.\n3. Bawa berkas ke Ketua RT untuk tanda tangan & stempel sebelum ke RW 06 dan Kantor Desa Saga.",
                'req_en' => "1. Copy of current ID & Family Card.\n2. Current month RT dues receipt.\n3. Bring documents to Ketua RT for signature & stamp before RW 06 and Desa Saga office.",
                'content' => "SURAT PENGANTAR RT 05 / RW 06\nPERUMAHAN VILLA BALARAJA - DESA SAGA\n\nYang bertanda tangan di bawah ini Ketua RT 05 RW 06 menerangkan bahwa:\nNama : ____________________________\nNIK  : ____________________________\nAlamat : Blok ___ No. ___ Villa Balaraja\nKeperluan : Pengurusan KTP / Kartu Keluarga\n\nDemikian surat pengantar ini dibuat untuk dipergunakan sebagaimana mestinya.\n",
            ],
            [
                'cat' => 'perpindahan-penduduk',
                'title' => 'Surat Pengantar Pindah / Datang Warga (Domisili)',
                'title_en' => 'Resident Move-In / Move-Out Referral Form',
                'desc' => 'Formulir pendataan warga baru (menetap/kontrak) maupun surat keterangan pindah keluar dari wilayah RT 05.',
                'desc_en' => 'Registration form for new residents (owner/tenant) or move-out clearance from RT 05.',
                'req' => "1. Fotokopi KTP seluruh anggota keluarga dewasa.\n2. Fotokopi KK & surat kontrak sewa (jika warga kontrak).\n3. Menyerahkan salinan ke Sekretaris/Ketua RT maksimal 2x24 jam sejak pindah.",
                'req_en' => "1. Copy of IDs for all adult household members.\n2. Copy of Family Card & lease agreement (for tenants).\n3. Submit copy to RT Secretary/Chairperson within 48 hours of moving.",
                'content' => "FORMULIR PENDATAAN WARGA PINDAH / DATANG\nRT 05 RW 06 VILLA BALARAJA\n\nStatus Hunian : [ ] Menetap  [ ] Kontrak\nNama Kepala Keluarga : ____________________________\nNo. Telepon / WA       : ____________________________\nBlok / Nomor Rumah     : ____________________________\nJumlah Anggota Keluarga: ____ orang\n",
            ],
            [
                'cat' => 'pengurusan-lingkungan',
                'title' => 'Formulir Izin Renovasi Rumah & Penggunaan Fasum',
                'title_en' => 'Home Renovation & Public Space Permit Form',
                'desc' => 'Surat pemberitahuan pekerjaan renovasi bangunan atau permohonan penggunaan lahan fasilitas umum RT 05.',
                'desc_en' => 'Notification form for home renovation work or request to use RT 05 public facilities.',
                'req' => "1. Diajukan minimal 3 hari sebelum pekerjaan/kegiatan dimulai.\n2. Memastikan material bangunan tidak menutup akses jalan warga.\n3. Jam kerja tukang maksimal pukul 08.00 - 17.00 WIB.",
                'req_en' => "1. Submit at least 3 days prior to start date.\n2. Ensure construction materials do not block road access.\n3. Permitted work hours: 08:00 - 17:00 WIB.",
                'content' => "SURAT PEMBERITAHUAN RENOVASI / PENGGUNAAN FASUM\nRT 05 RW 06 VILLA BALARAJA\n\nNama Pemohon : ____________________________\nBlok / Nomor : ____________________________\nTanggal Pelaksanaan : ________ s/d ________\nKeterangan Pekerjaan: ____________________________\n",
            ],
            [
                'cat' => 'lainnya',
                'title' => 'Notulen Rapat Warga & Tata Tertib Lingkungan RT 05',
                'title_en' => 'Residents Meeting Minutes & Neighborhood Guidelines',
                'desc' => 'Ringkasan tata tertib keamanan, jadwal pengangkutan sampah, dan keputusan rapat warga RT 05.',
                'desc_en' => 'Summary of security rules, waste pickup schedule, and RT 05 residents meeting decisions.',
                'req' => 'Dokumen informasi publik untuk dibaca oleh seluruh warga baru maupun warga lama RT 05 Villa Balaraja.',
                'req_en' => 'Public reference document for all new and existing residents of RT 05 Villa Balaraja.',
                'content' => "TATA TERTIB LINGKUNGAN RT 05 VILLA BALARAJA\n\n1. Tamu menginap > 1x24 jam wajib lapor pengurus/pos keamanan.\n2. Pemilahan sampah organik dan anorganik dilakukan dari rumah.\n3. Pembayaran iuran RT paling lambat tanggal 10 setiap bulan.\n",
            ],
        ];

        foreach ($sampleDocs as $idx => $docData) {
            $existing = Document::where('title', $docData['title'])->first();
            if (! $existing) {
                $filename = 'documents/'.Str::random(32).'.doc';
                Storage::disk('local')->put($filename, $docData['content']);
                Document::create([
                    'category_id' => $catMap[$docData['cat']]->id,
                    'title' => $docData['title'],
                    'title_en' => $docData['title_en'],
                    'description' => $docData['desc'],
                    'description_en' => $docData['desc_en'],
                    'requirements' => $docData['req'],
                    'requirements_en' => $docData['req_en'],
                    'file_path' => $filename,
                    'original_filename' => Str::slug($docData['title']).'.doc',
                    'file_type' => 'doc',
                    'file_size' => strlen($docData['content']),
                    'version' => '1.0',
                    'order' => $idx + 1,
                    'is_active' => true,
                    'uploaded_by' => $admin->id,
                    'published_at' => now(),
                ]);
            }
        }
    }
}
