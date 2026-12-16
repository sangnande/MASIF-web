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
            <li><a href="#rekrutmen">Rekrutmen</a></li>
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
                <p>Connect • Create • Innovate</p>
                <div class="hero-divider"></div>
                <div class="hero-uni">
                    <img src="{{ asset('assets/logo-unipma.png') }}" alt="Logo Universitas PGRI Madiun">
                    <span>UNIVERSITAS PGRI MADIUN</span>
                </div>
            </div>
            <div class="chip chip-one"><i class="fas fa-users"></i> One Family, One Vision</div>
            <div class="chip chip-two"><i class="fas fa-code"></i> Create</div>
        </div>
    </div>
    <a href="#profil" class="scroll-hint" aria-label="Gulir ke bawah"><i class="fas fa-chevron-down"></i></a>
</section>

<section class="section" id="profil">
    <div class="section-heading reveal">
        <span class="section-tag">TENTANG KAMI</span>
        <h2>Mengenal <span>MASIF</span></h2>
        <p>Kenali lebih dekat organisasi mahasiswa Sistem Informasi UNIPMA.</p>
    </div>

    <div class="profile-card reveal">
        <div class="profile-logo"><img src="{{ asset('assets/logo-masif.png') }}" alt="Logo HMPS MASIF"></div>
        <div class="profile-text">
            <h3>Himpunan Mahasiswa Sistem Informasi</h3>
            <p>HMPS MASIF merupakan organisasi mahasiswa Program Studi Sistem Informasi Universitas PGRI Madiun yang menjadi wadah pengembangan potensi, kreativitas, komunikasi, serta kolaborasi mahasiswa.</p>
            <a href="#kontak" class="text-link">Hubungi Kami <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>

    <ul class="pillars">
        <li class="reveal"><i class="fas fa-face-smile"></i><strong>Positif</strong><span>Bersikap dan berpikir positif dalam setiap langkah.</span></li>
        <li class="reveal"><i class="fas fa-gears"></i><strong>Produktif</strong><span>Terus berkarya dan menghasilkan hal bermanfaat.</span></li>
        <li class="reveal"><i class="fas fa-trophy"></i><strong>Prestasi</strong><span>Mengukir capaian untuk diri dan organisasi.</span></li>
    </ul>
</section>

<section class="section alt" id="struktur">
    <div class="section-heading reveal">
        <span class="section-tag">KEPENGURUSAN</span>
        <h2>Struktur <span>Organisasi</span></h2>
        <p>Kenali jajaran kepengurusan HMPS MASIF.</p>
    </div>
    <div class="content-slot" id="strukturList" data-empty-icon="fa-sitemap" data-empty-title="Struktur Kepengurusan" data-empty-text="Informasi struktur organisasi belum tersedia."></div>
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

<section class="section" id="rekrutmen">
    <div class="section-heading reveal">
        <span class="section-tag">BERGABUNG</span>
        <h2>Informasi <span>Rekrutmen</span></h2>
        <p>Informasi penerimaan anggota baru HMPS MASIF.</p>
    </div>
    <div class="content-slot" id="rekrutmenInfo" data-empty-icon="fa-user-plus" data-empty-title="Rekrutmen Belum Dibuka" data-empty-text="Informasi persyaratan, jadwal, dan tata cara akan diumumkan di sini."></div>
</section>

<section class="portal" id="portal">
    <div class="portal-text">
        <span class="portal-tag">PORTAL INTERNAL</span>
        <h2>Khusus Pengurus,<br>Anggota & Pembina.</h2>
        <p>Portal internal memerlukan login dan menampilkan menu sesuai peran serta hak akses.</p>
    </div>
    <a href="{{ url('/admin/login') }}" class="btn btn-white">Masuk Portal <i class="fas fa-arrow-right"></i></a>
</section>
</main>

<footer id="kontak">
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
            <a href="#rekrutmen">Rekrutmen</a>
        </nav>
        <div>
            <h3>Media Sosial</h3>
            <a href="https://www.instagram.com/masifunipma/"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Instagram MASIF">
            <i class="fab fa-instagram"></i> Instagram MASIF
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
<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
