<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Website resmi HMPS MASIF, Himpunan Mahasiswa Program Studi Sistem Informasi Universitas PGRI Madiun.">
    <meta name="theme-color" content="#0b1530">
    <title>HMPS MASIF | UNIPMA</title>
    <link rel="icon" href="{{ asset('assets/logo-masif.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<a href="#main" class="skip-link">Lewati ke konten utama</a>

<header id="header">
    <nav class="navbar" aria-label="Navigasi utama">
        <a href="#beranda" class="logo">
            <img src="{{ asset('assets/logo-masif.png') }}" alt="" class="logo-image">
            <span class="logo-text"><strong>MASIF</strong><small>HMPS Sistem Informasi</small></span>
        </a>

        <button class="menu-toggle" id="menuToggle" aria-label="Buka menu" aria-expanded="false" aria-controls="navLinks">
            <i class="fas fa-bars"></i>
        </button>

        <ul class="nav-links" id="navLinks">
            <li><a href="#beranda">Beranda</a></li>
            <li><a href="#profil">Profil</a></li>
            <li><a href="#struktur">Organisasi</a></li>
            <li><a href="#proker">Program Kerja</a></li>
            <li><a href="#publikasi">Publikasi</a></li>
            <li><a href="#agenda">Agenda</a></li>
            <li><a href="#validasi-sertifikat">Sertifikat Kegiatan</a></li>
            <li><a href="#kontak">Kontak</a></li>
            <li class="nav-cta"><a href="#portal" class="btn-login">Portal Internal <i class="fas fa-lock"></i></a></li>
        </ul>
    </nav>
</header>

<main id="main">
<section class="hero" id="beranda">
    <div class="hero-bg" aria-hidden="true"></div>
    <div class="hero-inner">
        <div class="hero-content">
            <span class="hero-label"><i class="fas fa-graduation-cap"></i> Universitas PGRI Madiun</span>
            <h1>Bersama <span class="grad">MASIF</span>,<br>Berkarya dan<br>Berinovasi.</h1>
            <p>Himpunan Mahasiswa Program Studi Sistem Informasi. Wadah kolaborasi, kreativitas, dan pengembangan potensi mahasiswa di bidang teknologi informasi.</p>
            <div class="hero-buttons">
                <a href="#profil" class="btn btn-primary">Kenali MASIF <i class="fas fa-arrow-right"></i></a>
                <a href="#proker" class="btn btn-outline">Lihat Program Kerja</a>
            </div>
            <div class="hero-info">
                <div class="hero-id">
                    <strong>MASIF UNIPMA</strong>
                    <span>Organisasi Mahasiswa Sistem Informasi</span>
                </div>
                <ul class="jargon" aria-label="Jargon MASIF: 3P">
                    <li class="jargon-tag">3P</li>
                    <li>Positif</li>
                    <li>Produktif</li>
                    <li>Prestasi</li>
                </ul>
            </div>
        </div>

        <div class="hero-visual" aria-hidden="false">
            <div class="orbit orbit-one"></div>
            <div class="orbit orbit-two"></div>
            <div class="hero-card">
                <img src="{{ asset('assets/logo-masif.png') }}" alt="Logo HMPS MASIF" class="hero-logo-main">
                <h2>INFORMATION<br>SYSTEM</h2>
                <div class="hero-uni">
                    <img src="{{ asset('assets/logo-unipma.png') }}" alt="Logo Universitas PGRI Madiun">
                    <span>UNIVERSITAS PGRI MADIUN</span>
                </div>
            </div>
    </div>
    <a href="#profil" class="scroll-hint" aria-label="Gulir ke bawah"><i class="fas fa-chevron-down"></i></a>
</section>

<section class="section" id="profil">
    <div class="section-heading reveal">
        <span class="section-tag">TENTANG KAMI</span>
        <h2>Mengenal <span>MASIF</span></h2>
        <p>Kenali identitas, perjalanan, dan semangat organisasi mahasiswa Sistem Informasi UNIPMA.</p>
    </div>

    <!-- Pengenalan MASIF -->
    <div class="profile-card reveal">
        <div class="profile-logo">
            <img src="{{ asset('assets/logo-masif.png') }}" alt="Logo HMPS MASIF">
        </div>

        <div class="profile-text">
            <h3>Himpunan Mahasiswa Sistem Informasi</h3>
            <p>
                HMPS MASIF (Mahasiswa Sistem Informasi) merupakan organisasi
                mahasiswa Program Studi Sistem Informasi Universitas PGRI Madiun.
                MASIF menjadi wadah bagi mahasiswa untuk mengembangkan potensi,
                kreativitas, komunikasi, dan kolaborasi.
            </p>
            <a href="#kontak" class="text-link">
                Hubungi Kami <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>

    <!-- Sejarah MASIF -->
    <div class="history-block reveal">
        <div class="history-heading">
            <span class="section-tag">PERJALANAN ORGANISASI</span>
            <h3>Sejarah <span>MASIF</span></h3>
            <p>
                Mengenal latar belakang perkembangan Program Studi Sistem Informasi
                dan terbentuknya wadah kemahasiswaan MASIF.
            </p>
        </div>

        <div class="history-timeline">
            <article class="history-item">
                <span class="history-number">01</span>
                <div>
                    <h4>Awal Berdirinya Program Studi</h4>
                    <p>
                        Program Studi Sistem Informasi Universitas PGRI Madiun
                        berdiri pada 3 Januari 2017 berdasarkan SK Menristekdikti
                        No. 1/KPT/I/2017.
                    </p>
                </div>
            </article>

            <article class="history-item">
                <span class="history-number">02</span>
                <div>
                    <h4>Perkembangan Lingkungan Akademik</h4>
                    <p>
                        Program Studi Sistem Informasi menjadi bagian dari
                        Fakultas Teknik UNIPMA setelah penggabungan institusi
                        pendidikan yang membentuk Universitas PGRI Madiun.
                    </p>
                </div>
            </article>

            <article class="history-item">
                <span class="history-number">03</span>
                <div>
                    <h4>Terbentuknya MASIF</h4>
                    <p>
                        MASIF hadir sebagai wadah kemahasiswaan tingkat program
                        studi untuk menampung aspirasi, kreativitas, serta
                        pengembangan diri mahasiswa Sistem Informasi.
                    </p>
                </div>
            </article>
        </div>
    </div>

    <!-- Jargon utama 3P -->
    <div class="jargon-section reveal">
        <div class="jargon-heading">
            <span class="section-tag">IDENTITAS DAN SEMANGAT KAMI</span>
            <h3>Jargon Utama <span>MASIF</span></h3>
            <p>
                Tiga semangat yang menjadi landasan mahasiswa MASIF
                dalam berorganisasi, berkarya, dan meraih pencapaian.
            </p>
        </div>

        <div class="jargon-grid">
            <article class="jargon-card">
                <div class="jargon-icon">
                    <i class="fas fa-face-smile"></i>
                </div>
                <span class="jargon-index">01</span>
                <h4>Positif</h4>
                <p>
                    Membentuk pola pikir dan sikap positif dalam
                    menghadapi tantangan serta menjalankan organisasi.
                </p>
            </article>

            <article class="jargon-card">
                <div class="jargon-icon">
                    <i class="fas fa-gears"></i>
                </div>
                <span class="jargon-index">02</span>
                <h4>Produktif</h4>
                <p>
                    Terus berkarya, berinovasi, dan menghasilkan
                    kegiatan yang bermanfaat.
                </p>
            </article>

            <article class="jargon-card">
                <div class="jargon-icon">
                    <i class="fas fa-trophy"></i>
                </div>
                <span class="jargon-index">03</span>
                <h4>Prestasi</h4>
                <p>
                    Mengembangkan potensi dan mengukir pencapaian
                    bagi diri sendiri maupun organisasi.
                </p>
            </article>
        </div>

<section class="section alt struktur-section" id="struktur">
    <div class="struktur-container">

        <div class="section-heading reveal">
            <span class="section-tag">KEPENGURUSAN</span>
            <h2>Struktur <span>Organisasi</span></h2>
            <p>
                Kenali jajaran kepengurusan HMPS MASIF yang berperan
                dalam menjalankan organisasi dan mengembangkan
                potensi mahasiswa Sistem Informasi.
            </p>
        </div>

        <div
            class="content-slot struktur-list"
            id="strukturList"
            data-empty-icon="fa-sitemap"
            data-empty-title="Struktur Kepengurusan"
            data-empty-text="Informasi struktur organisasi belum tersedia."
        ></div>

    </div>
</section>

<section class="section" id="proker">
    <div class="section-heading reveal">
        <span class="section-tag">KEGIATAN KAMI</span>
        <h2>Program Kerja <span>Terlaksana</span></h2>
        <p>Kegiatan HMPS MASIF yang telah terlaksana.</p>
    </div>
    <div class="content-slot" id="prokerList" data-empty-icon="fa-calendar-check" data-empty-title="Belum Ada Program Kerja" data-empty-text="Belum ada program kerja yang dapat ditampilkan."></div>
</section>

<section class="section alt" id="publikasi">
    <div class="section-heading reveal">
        <span class="section-tag">INFORMASI TERBARU</span>
        <h2>Berita, Galeri & <span>Prestasi</span></h2>
        <p>Ikuti informasi, dokumentasi, dan capaian HMPS MASIF.</p>
    </div>

    <div class="tabs" role="tablist" aria-label="Jenis publikasi">
        <button role="tab" id="tab-berita" aria-controls="panel-berita" aria-selected="true" class="tab active"><i class="fas fa-newspaper"></i> Berita</button>
        <button role="tab" id="tab-galeri" aria-controls="panel-galeri" aria-selected="false" class="tab" tabindex="-1"><i class="fas fa-images"></i> Galeri</button>
        <button role="tab" id="tab-prestasi" aria-controls="panel-prestasi" aria-selected="false" class="tab" tabindex="-1"><i class="fas fa-trophy"></i> Prestasi</button>
    </div>

    <div role="tabpanel" id="panel-berita" aria-labelledby="tab-berita" class="content-slot" data-empty-icon="fa-newspaper" data-empty-title="Belum Ada Berita" data-empty-text="Berita terbaru akan ditampilkan di sini."></div>
    <div role="tabpanel" id="panel-galeri" aria-labelledby="tab-galeri" class="content-slot" hidden data-empty-icon="fa-images" data-empty-title="Belum Ada Dokumentasi" data-empty-text="Galeri kegiatan belum tersedia."></div>
    <div role="tabpanel" id="panel-prestasi" aria-labelledby="tab-prestasi" class="content-slot" hidden data-empty-icon="fa-trophy" data-empty-title="Belum Ada Prestasi" data-empty-text="Informasi prestasi belum tersedia."></div>
</section>

<section class="section" id="agenda">
    <div class="section-heading reveal">
        <span class="section-tag">JADWAL DAN INFORMASI KEGIATAN</span>
        <h2>Agenda <span>Kegiatan</span></h2>
        <p>
            Temukan informasi jadwal dan kegiatan HMPS MASIF.
            Untuk kegiatan tertentu, tersedia akses sertifikat
            bagi panitia dan peserta yang telah mengikuti kegiatan.
        </p>
    </div>

    <div class="content-slot" id="agendaList"
         data-empty-icon="fa-calendar-days"
         data-empty-title="Belum Ada Agenda Kegiatan"
         data-empty-text="Informasi agenda kegiatan akan ditampilkan di sini.">
    </div>
</section>

<section class="section alt" id="rekrutmen">
    <div class="section-heading reveal">
        <span class="section-tag">INFORMASI ORGANISASI</span>
        <h2>Informasi <span>Rekrutmen</span></h2>
        <p>Informasi pendaftaran dan jadwal rekrutmen anggota MASIF.</p>
    </div>
    <div class="content-slot" id="rekrutmenInfo"
         data-empty-icon="fa-users"
         data-empty-title="Informasi Rekrutmen"
         data-empty-text="Informasi rekrutmen belum tersedia.">
    </div>
</section>

<!-- VALIDASI SERTIFIKAT -->
<!-- SERTIFIKAT KEGIATAN -->
    <section class="section alt" id="validasi-sertifikat">
    <div class="section-heading reveal">
        <span class="section-tag">DOKUMENTASI KEGIATAN</span>
        <h2>Sertifikat <span>Kegiatan</span></h2>
        <p>
            Temukan sertifikat dari berbagai kegiatan yang diselenggarakan
            oleh HMPS MASIF. Cari sertifikat berdasarkan nama peserta,
            nama kegiatan, atau nomor sertifikat.
        </p>
    </div>

    <div class="certificate-card">
        <div class="certificate-header">
           <h3>Temukan Sertifikatmu</h3>
            <p>Cari sertifikat kegiatan HMPS MASIF dengan mudah.</p>
        </div>

        <div class="certificate-content">

<div class="certificate-search-area">

    <label class="certificate-label">Cari berdasarkan</label>

    <div class="certificate-categories">
        <button type="button" class="certificate-category active" data-type="nama">
            Nama Peserta
        </button>
        <button type="button" class="certificate-category" data-type="kegiatan">
            Nama Kegiatan
        </button>
        <button type="button" class="certificate-category" data-type="nomor">
            Nomor Sertifikat
        </button>
    </div>

    <form id="certificateForm" class="certificate-search">
        <div class="certificate-input-wrap">
            <i class="fas fa-search"></i>
            <input
                type="text"
                id="certificateKeyword"
                placeholder="Masukkan nama peserta..."
                minlength="5"
                required
            >
        </div>

        <button type="submit">
            <i class="fas fa-search"></i>
            Cari Sertifikat
        </button>
    </form>

    <p class="certificate-hint">
        Contoh: Ananda Putri Hapsari atau MASIF-2026-001
    </p>

    <div id="certificateResult"></div>
    </div>
    </div>
</section>

<section class="portal" id="portal">
    <div class="portal-text">
        <span class="portal-tag">PORTAL INTERNAL</span>
        <h2>Khusus Pengurus,<br>Anggota & Pembina.</h2>
        <p>Portal internal memerlukan login dan menampilkan menu sesuai peran serta hak akses.</p>
    </div>
        <a href="{{ url('/admin/login') }}" class="btn btn-white">Masuk Portal <i class="fas fa-arrow-right"></i></a>
</section>


<section class="contact-section" id="kontak">
    <div class="contact-container">

        <div class="contact-content">
            <span class="contact-tag">HUBUNGI KAMI</span>
            <h2>Let's Connect<br>with <span>MASIF!</span></h2>

            <p>
                Punya pertanyaan, ide, atau ingin berkolaborasi
                dengan HMPS MASIF? Kami siap mendengarkan pesanmu.
            </p>

            <div class="contact-info">
                <div class="contact-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div>
                    <strong>Get in Touch</strong>
                    <span>Hubungi kami melalui formulir pesan.</span>
                </div>
            </div>
        </div>

            <form id="contactForm">
        <input
            type="text"
            id="contactName"
            name="nama"
            placeholder="Nama lengkap"
            maxlength="100"
            required
        >

        <input
            type="email"
            id="contactEmail"
            name="email"
            placeholder="Alamat email"
            maxlength="150"
            required
        >

        <textarea
            id="contactMessage"
            name="pesan"
            placeholder="Tulis pesanmu di sini..."
            rows="4"
            maxlength="2000"
            required
        ></textarea>

        <button type="submit">
            Kirim Pesan <i class="fas fa-paper-plane"></i>
        </button>
        </form>
        </div>
    </div>
</section>
</main>

<footer>
    <div class="footer-content">
        <div>
            <div class="footer-brand"><img src="{{ asset('assets/logo-masif.png') }}" alt=""><h2>MASIF<span>.</span></h2></div>
            <p>Himpunan Mahasiswa Program Studi Sistem Informasi</p>
            <p>Universitas PGRI Madiun</p>
        </div>
        <nav aria-label="Jelajahi">
            <h3>Jelajahi</h3>
            <a href="#profil">Tentang Kami</a>
            <a href="#struktur">Organisasi</a>
            <a href="#proker">Program Kerja</a>
            <a href="#publikasi">Publikasi</a>
            <a href="#agenda">Agenda Kegiatan</a>
        </nav>
        <div>

    <h3>Media Sosial</h3>

    <a href="https://www.instagram.com/masifunipma/" target="_blank" rel="noopener noreferrer">
        <i class="fab fa-instagram"></i> Instagram: masifunipma
    </a>

    <a href="https://www.youtube.com/results?search_query=Masif+Unipma" target="_blank" rel="noopener noreferrer">
        <i class="fab fa-youtube"></i> YouTube: Masif Unipma
    </a>

    <a href="https://www.tiktok.com/@masif_unipma" target="_blank" rel="noopener noreferrer">
    <i class="fab fa-tiktok"></i> TikTok: @masif_unipma
    </a>

    <a href="mailto:masif.unipma@gmail.com">
        <i class="fas fa-envelope"></i> Email: masif.unipma@gmail.com
    </a>
        </div>
    </div>
    <div class="copyright">&copy; <span id="year">{{ now()->year }}</span> HMPS MASIF UNIPMA. All Rights Reserved.</div>
</footer>

<dialog id="detailDialog" class="detail-dialog" aria-label="Detail konten">
    <button type="button" class="dialog-close" aria-label="Tutup detail" onclick="this.closest('dialog').close()"><i class="fas fa-xmark"></i></button>
    <div id="detailBody"></div>
</dialog>

<script>window.MASIF_DATA = @json($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
