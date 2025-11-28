<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perawatan Tanaman - Pecinta Tanaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>

        /* Navbar Styles */
        .navbar {
            background-color: #ffffff !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #2d5016 !important;
        }

        .nav-link {
            color: #4b5563 !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: color 0.3s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #005509ff !important;
        }
        
        .hero-banner {
            /* Pastikan path foto/foto1.png benar */
            background-image: url('foto/foto1.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding-top: 5rem;
            padding-bottom: 7rem;
            position: relative;
            border-radius: 30px;
            overflow: hidden;
            margin: 0 5%;
        }
        .hero-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.3);
            z-index: 1;
        }
        .hero-banner .container {
            position: relative;
            z-index: 2;
        }

        /* Animasi card */
        .care-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }
        
        .care-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15) !important;
        }

        .category-badge {
            transition: all 0.3s ease;
        }
        
        .category-badge:hover {
            transform: scale(1.05);
        }

        /* Gaya tambahan untuk tips cepat */
        .tips-card-icon {
            color: white;
            background-color: var(--bs-primary);
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

    </style>
</head>
<body>

<header>
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Pecinta Tanaman</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link " href="Home.php">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="perawatan.php">Perawatan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="jadwal_perawatan.php">Jadwal Perawatan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="kontak.php">Kontak</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
</header>
<main>
        <section class="hero-banner text-center my-4" data-aos="fade-up">
            <div class="container">
                <h1 class="display-5 fw-bold mb-3 text-white">Panduan Merawat Tanaman</h1>
                <p class="text-white">Tips dan trik merawat tanaman agar tumbuh sehat dan indah</p>
            </div>
        </section>

        <section class="container my-5">
            <h2 class="mb-4" data-aos="fade-right">Kategori Perawatan</h2>
            
            <div class="row g-3 mb-5">
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="category-badge card border-0 rounded-4 shadow-sm text-center p-4 h-100" data-bs-toggle="modal" data-bs-target="#modalPenyiraman" style="cursor: pointer;">
                        <div class="mb-3">
                            <i class="bi bi-droplet-fill text-primary" style="font-size: 2.5rem;"></i>
                        </div>
                        <h5 class="fw-semibold mb-0">Penyiraman</h5>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="category-badge card border-0 rounded-4 shadow-sm text-center p-4 h-100" data-bs-toggle="modal" data-bs-target="#modalPencahayaan" style="cursor: pointer;">
                        <div class="mb-3">
                            <i class="bi bi-brightness-high-fill text-warning" style="font-size: 2.5rem;"></i>
                        </div>
                        <h5 class="fw-semibold mb-0">Pencahayaan</h5>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="category-badge card border-0 rounded-4 shadow-sm text-center p-4 h-100" data-bs-toggle="modal" data-bs-target="#modalPemangkasan" style="cursor: pointer;">
                        <div class="mb-3">
                            <i class="bi bi-scissors text-success" style="font-size: 2.5rem;"></i>
                        </div>
                        <h5 class="fw-semibold mb-0">Pemangkasan</h5>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="400">
                    <div class="category-badge card border-0 rounded-4 shadow-sm text-center p-4 h-100" data-bs-toggle="modal" data-bs-target="#modalPemupukan" style="cursor: pointer;">
                        <div class="mb-3">
                            <i class="bi bi-heart-pulse-fill text-danger" style="font-size: 2.5rem;"></i>
                        </div>
                        <h5 class="fw-semibold mb-0">Pemupukan</h5>
                    </div>
                </div>
            </div>

        <section class="container my-5 py-4">
            <h2 class="mb-4" data-aos="fade-right">Panduan Perawatan Populer</h2>
            
            <div class="row g-4">
                <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="care-card card h-100 border-0 rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#modalPenyiraman">
                        <img src="foto/foto2.jpg" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Cara Menyiram">
                        <div class="card-body p-3">
                            <span class="badge bg-primary rounded-pill mb-2">Penyiraman</span>
                            <h5 class="card-title fw-semibold mb-2">Cara Menyiram Tanaman yang Benar</h5>
                            <p class="card-text text-muted small mb-3">Pelajari teknik penyiraman yang tepat untuk menjaga kelembaban tanah tanpa menyebabkan akar busuk.</p>
                            <button class="btn btn-outline-dark btn-sm rounded-pill">
                                Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="care-card card h-100 border-0 rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#modalPencahayaan">
                        <img src="foto/foto3.jpg" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Pencahayaan">
                        <div class="card-body p-3">
                            <span class="badge bg-warning rounded-pill mb-2">Pencahayaan</span>
                            <h5 class="card-title fw-semibold mb-2">Kebutuhan Cahaya Tanaman Indoor</h5>
                            <p class="card-text text-muted small mb-3">Mengenal jenis cahaya yang dibutuhkan tanaman indoor untuk pertumbuhan optimal di dalam ruangan.</p>
                            <button class="btn btn-outline-dark btn-sm rounded-pill">
                                Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="care-card card h-100 border-0 rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#modalPemangkasan">
                        <img src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=500" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Pemangkasan">
                        <div class="card-body p-3">
                            <span class="badge bg-success rounded-pill mb-2">Pemangkasan</span>
                            <h5 class="card-title fw-semibold mb-2">Tips Memangkas Tanaman Hias</h5>
                            <p class="card-text text-muted small mb-3">Teknik pemangkasan yang benar untuk menjaga bentuk tanaman dan merangsang pertumbuhan baru.</p>
                            <button class="btn btn-outline-dark btn-sm rounded-pill">
                                Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="care-card card h-100 border-0 rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#modalPemupukan">
                        <img src="https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?w=500" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Pemupukan">
                        <div class="card-body p-3">
                            <span class="badge bg-danger rounded-pill mb-2">Pemupukan</span>
                            <h5 class="card-title fw-semibold mb-2">Memilih Pupuk yang Tepat</h5>
                            <p class="card-text text-muted small mb-3">Panduan memilih jenis pupuk dan frekuensi pemupukan yang sesuai untuk setiap jenis tanaman.</p>
                            <button class="btn btn-outline-dark btn-sm rounded-pill">
                                Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="care-card card h-100 border-0 rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#modalHama">
                        <img src="https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?w=500" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Hama">
                        <div class="card-body p-3">
                            <span class="badge bg-info rounded-pill mb-2">Pengendalian Hama</span>
                            <h5 class="card-title fw-semibold mb-2">Mengatasi Hama dan Penyakit</h5>
                            <p class="card-text text-muted small mb-3">Cara mengidentifikasi dan mengatasi hama serta penyakit yang sering menyerang tanaman hias.</p>
                            <button class="btn btn-outline-dark btn-sm rounded-pill">
                                Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="care-card card h-100 border-0 rounded-4 overflow-hidden shadow-sm" data-bs-toggle="modal" data-bs-target="#modalRepotting">
                        <img src="https://images.unsplash.com/photo-1520763185298-1b434c919102?w=500" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Repotting">
                        <div class="card-body p-3">
                            <span class="badge bg-secondary rounded-pill mb-2">Penanaman</span>
                            <h5 class="card-title fw-semibold mb-2">Cara Repotting Tanaman</h5>
                            <p class="card-text text-muted small mb-3">Langkah-langkah memindahkan tanaman ke pot baru agar tetap sehat dan terus berkembang.</p>
                            <button class="btn btn-outline-dark btn-sm rounded-pill">
                                Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="modal fade" id="modalPenyiraman" tabindex="-1" aria-labelledby="modalPenyiramanLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold" id="modalPenyiramanLabel">Cara Menyiram Tanaman yang Benar</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <div class="modal-body px-4">
                        <h6 class="fw-semibold mb-3">Pentingnya Penyiraman yang Tepat</h6>
                        <p>Penyiraman adalah salah satu aspek terpenting dalam perawatan tanaman. Air yang cukup membantu tanaman melakukan **fotosintesis**, mengangkut nutrisi, dan menjaga struktur sel tetap kuat.</p>
                        
                        <h6 class="fw-semibold mb-3 mt-4">Frekuensi Penyiraman</h6>
                        <ul>
                            <li>**Tanaman Tropis:** Siram 2-3 kali seminggu, jaga tanah tetap lembab</li>
                            <li>**Sukulen & Kaktus:** Siram 1-2 minggu sekali, biarkan tanah **kering sempurna**</li>
                            <li>**Tanaman Indoor:** Siram ketika **2-3 cm lapisan atas tanah sudah kering**</li>
                        </ul>
                        
                        <h6 class="fw-semibold mb-3 mt-4">Tips Menyiram</h6>
                        <ol>
                            <li>Siram di **pagi hari (06.00-10.00)** agar air terserap optimal</li>
                            <li>Gunakan air suhu ruangan, hindari air es</li>
                            <li>Siram hingga air **keluar dari lubang drainase**</li>
                            <li>Hindari menyiram langsung ke daun untuk mencegah penyakit jamur</li>
                            <li>Pastikan pot memiliki **lubang drainase yang baik**</li>
                        </ol>
                        
                        <div class="alert alert-warning mt-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            **Perhatian:** Terlalu banyak air adalah penyebab utama kematian tanaman indoor. **Lebih baik kurang air daripada berlebihan!**
                        </div>
                    </div> <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalPencahayaan" tabindex="-1" aria-labelledby="modalPencahayaanLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold" id="modalPencahayaanLabel">Kebutuhan Cahaya Tanaman Indoor</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <div class="modal-body px-4">
                        <h6 class="fw-semibold mb-3">Mengapa Cahaya Penting?</h6>
                        <p>Cahaya adalah sumber energi utama tanaman untuk melakukan **fotosintesis**. Tanpa cahaya yang cukup, tanaman tidak dapat memproduksi makanan dan akan layu atau mati.</p>
                        
                        <h6 class="fw-semibold mb-3 mt-4">Jenis-Jenis Cahaya</h6>
                        <ul>
                            <li>**Cahaya Terang Langsung:** 6-8 jam sinar matahari langsung (kaktus, sukulen, tomat)</li>
                            <li>**Cahaya Terang Tidak Langsung:** Cahaya terang tanpa sinar langsung (monstera, philodendron)</li>
                            <li>**Cahaya Sedang:** Area dengan cahaya alami terbatas (pothos, snake plant)</li>
                            <li>**Cahaya Rendah:** Area jauh dari jendela (ZZ plant, sansevieria)</li>
                        </ul>
                        
                        <h6 class="fw-semibold mb-3 mt-4">Tips Pencahayaan</h6>
                        <ol>
                            <li>Letakkan tanaman 1-2 meter dari jendela yang menghadap timur atau barat</li>
                            <li>Putar pot 90° setiap minggu agar pertumbuhan merata</li>
                            <li>Gunakan **lampu grow light** jika cahaya alami tidak cukup</li>
                            <li>Perhatikan tanda kurang cahaya: daun menguning, pertumbuhan lambat</li>
                            <li>Tanda kelebihan cahaya: daun terbakar, bercak cokelat</li>
                        </ol>
                        
                        <div class="alert alert-info mt-4" role="alert">
                            <i class="bi bi-lightbulb-fill me-2"></i>
                            **Tips:** Tanaman yang daunnya gelap biasanya lebih toleran terhadap cahaya rendah dibanding tanaman berdaun terang.
                        </div>
                    </div> <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalPemangkasan" tabindex="-1" aria-labelledby="modalPemangkasanLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold" id="modalPemangkasanLabel">Tips Memangkas Tanaman Hias</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <div class="modal-body px-4">
                        <h6 class="fw-semibold mb-3">Manfaat Pemangkasan</h6>
                        <p>Pemangkasan membantu tanaman tumbuh lebih lebat, menjaga bentuk yang indah, menghilangkan bagian yang sakit, dan merangsang pertumbuhan tunas baru.</p>
                        
                        <h6 class="fw-semibold mb-3 mt-4">Kapan Harus Memangkas?</h6>
                        <ul>
                            <li>Awal musim semi - waktu terbaik untuk pemangkasan besar</li>
                            <li>Ketika ada daun atau batang yang mati/sakit</li>
                            <li>Saat tanaman tumbuh terlalu tinggi atau tidak beraturan</li>
                            <li>Untuk mengontrol ukuran tanaman</li>
                        </ul>
                        
                        <h6 class="fw-semibold mb-3 mt-4">Cara Memangkas yang Benar</h6>
                        <ol>
                            <li>Gunakan gunting atau pemangkas yang tajam dan steril</li>
                            <li>Potong pada sudut 45° di atas node (buku daun)</li>
                            <li>Buang daun dan batang yang menguning atau mati</li>
                            <li>Pangkas maksimal 20-30% dari total tanaman sekaligus</li>
                            <li>Bersihkan alat pemangkas setelah digunakan</li>
                        </ol>
                        
                        <div class="alert alert-success mt-4" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <strong>Pro Tip:</strong> Hasil pangkasan dapat dijadikan stek untuk memperbanyak tanaman!
                        </div>
                    </div> <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalPemupukan" tabindex="-1" aria-labelledby="modalPemupukanLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold" id="modalPemupukanLabel">Memilih Pupuk yang Tepat</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body px-4">
                        <h6 class="fw-semibold mb-3">Mengapa Tanaman Butuh Pupuk?</h6>
                        <p>Media tanam akan kehilangan nutrisi seiring waktu. Pupuk memberikan nutrisi tambahan yang dibutuhkan untuk pertumbuhan, pembungaan, dan kesehatan tanaman.</p>
                        
                        <h6 class="fw-semibold mb-3 mt-4">Jenis-Jenis Pupuk</h6>
                        <ul>
                            <li><strong>NPK (Nitrogen-Fosfor-Kalium):</strong> Pupuk lengkap untuk pertumbuhan umum</li>
                            <li><strong>Pupuk Organik:</strong> Kompos, pupuk kandang - lambat terurai tapi aman</li>
                            <li><strong>Pupuk Cair:</strong> Cepat diserap, cocok untuk tanaman pot</li>
                            <li><strong>Pupuk Slow Release:</strong> Dilepas perlahan, cukup 3-6 bulan sekali</li>
                        </ul>
                        
                        <h6 class="fw-semibold mb-3 mt-4">Jadwal Pemupukan</h6>
                        <ol>
                            <li><strong>Musim Tumbuh (Spring-Summer):</strong> Setiap 2-4 minggu</li>
                            <li><strong>Musim Dorman (Fall-Winter):</strong> Kurangi atau hentikan pemupukan</li>
                            <li><strong>Tanaman Berbunga:</strong> Gunakan pupuk tinggi fosfor (P)</li>
                            <li><strong>Tanaman Daun:</strong> Gunakan pupuk tinggi nitrogen (N)</li>
                        </ol>
                        
                        <div class="alert alert-danger mt-4" role="alert">
                            <i class="bi bi-exclamation-octagon-fill me-2"></i>
                            <strong>Peringatan:</strong> Jangan over-fertilize! Terlalu banyak pupuk dapat membakar akar dan membunuh tanaman.
                        </div>
                    </div> <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalHama" tabindex="-1" aria-labelledby="modalHamaLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold" id="modalHamaLabel">Mengatasi Hama dan Penyakit</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <div class="modal-body px-4">
                        <h6 class="fw-semibold mb-3">Hama Umum pada Tanaman</h6>
                        <ul>
                            <li><strong>Kutu Daun (Aphids):</strong> Serangga kecil hijau/hitam di pucuk daun</li>
                            <li><strong>Tungau Laba-laba:</strong> Jaring halus dan bintik kuning di daun</li>
                            <li><strong>Kutu Putih (Mealybugs):</strong> Gumpalan putih seperti kapas</li>
                            <li><strong>Thrips:</strong> Garis-garis perak dan daun menggulung</li>
                        </ul>
                        
                        <h6 class="fw-semibold mb-3 mt-4">Cara Mengatasi</h6>
                        <ol>
                            <li><strong>Karantina:</strong> Pisahkan tanaman yang terinfeksi</li>
                            <li><strong>Semprotan Air:</strong> Basuh hama dengan air bertekanan</li>
                            <li><strong>Larutan Sabun:</strong> Campurkan sabun cuci piring + air, semprot ke tanaman</li>
                            <li><strong>Minyak Neem:</strong> Insektisida alami yang efektif</li>
                            <li><strong>Alkohol Isopropil:</strong> Usap kutu putih dengan cotton bud + alkohol</li>
                        </ol>
                        
                        <h6 class="fw-semibold mb-3 mt-4">Pencegahan</h6>
                        <ul>
                            <li>Periksa tanaman baru sebelum membawa masuk rumah</li>
                            <li>Jaga kebersihan daun dengan lap basah</li>
                            <li>Pastikan sirkulasi udara baik</li>
                            <li>Hindari over-watering yang memicu jamur</li>
                        </ul>
                        
                        <div class="alert alert-primary mt-4" role="alert">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            <strong>Catatan:</strong> Deteksi dini adalah kunci! Periksa tanaman Anda secara rutin setiap minggu.
                        </div>
                    </div> <div class="modal-footer border-0">
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalRepotting" tabindex="-1" aria-labelledby="modalRepottingLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold" id="modalRepottingLabel">Cara Repotting Tanaman</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body px-4">
                        
                        <h6 class="fw-semibold mb-3">Kapan Perlu Repotting?</h6>
                        <ul>
                            <li>Akar keluar dari lubang drainase</li>
                            <li>Tanaman tumbuh terlalu besar untuk potnya</li>
                            <li>Air sulit meresap ke dalam tanah</li>
                            <li>Pertumbuhan melambat meski perawatan baik</li>
                            <li>Setiap 1-2 tahun untuk tanaman muda, 3-5 tahun untuk tanaman dewasa</li>
                        </ul>
                        
                        <h6 class="fw-semibold mb-3 mt-3">Langkah-Langkah Repotting</h6>
                        <ol>
                            <li><strong>Persiapan:</strong> Siapkan pot baru (2-4 cm lebih besar), media tanam segar, dan alat</li>
                            <li><strong>Keluarkan Tanaman:</strong> Tekan sisi pot, keluarkan tanaman perlahan</li>
                            <li><strong>Bersihkan Akar:</strong> Buang tanah lama, potong akar mati/busuk</li>
                            <li><strong>Isi Pot Baru:</strong> Beri lapisan drainase (kerikil), tambah media tanam 1/3</li>
                            <li><strong>Tanam:</strong> Letakkan tanaman, isi dengan media tanam baru</li>
                            <li><strong>Padatkan & Siram:</strong> Tekan tanah perlahan, siram hingga merata</li>
                        </ol>
                        
                        <h6 class="fw-semibold mb-3 mt-4">Perawatan Setelah Repotting</h6>
                        <ul>
                            <li>Letakkan di tempat teduh 1-2 minggu (hindari sinar langsung)</li>
                            <li>Jangan pupuk selama 2-3 minggu pertama</li>
                            <li>Siram secukupnya, jangan berlebihan</li>
                        </ul>
                        
                        <div class="alert alert-primary mt-4" role="alert">
                        <i class="bi bi-info-circle-fill me-2"></i>
                            <strong>Waktu Terbaik:</strong> Lakukan repotting di awal musim semi saat tanaman memasuki fase pertumbuhan aktif.
                        </div>
                    
                    </div> <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <section class="container my-5 py-4">
            <h2 class="mb-4" data-aos="fade-right">Tips Cepat Perawatan</h2>
            
            <div class="row g-3">
                <div class="col-12 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                    <div class="card border-0 rounded-4 shadow-sm p-4">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 me-3">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                                    <i class="bi bi-lightbulb-fill text-primary fs-4"></i>
                                </div>
                            </div>
                            <div>
                                <h5 class="fw-semibold mb-2">Perhatikan Drainase</h5>
                                <p class="text-muted small mb-0">Pastikan pot memiliki lubang drainase yang baik untuk mencegah air menggenang yang dapat menyebabkan akar busuk.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                    <div class="card border-0 rounded-4 shadow-sm p-4">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 me-3">
                                <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                    <i class="bi bi-thermometer-half text-success fs-4"></i>
                                </div>
                            </div>
                            <div>
                                <h5 class="fw-semibold mb-2">Suhu Ideal</h5>
                                <p class="text-muted small mb-0">Kebanyakan tanaman indoor menyukai suhu 18-24°C. Hindari menempatkan tanaman di dekat AC atau pemanas langsung.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                    <div class="card border-0 rounded-4 shadow-sm p-4">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 me-3">
                                <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                    <i class="bi bi-moisture text-warning fs-4"></i>
                                </div>
                            </div>
                            <div>
                                <h5 class="fw-semibold mb-2">Kelembaban Udara</h5>
                                <p class="text-muted small mb-0">Semprotkan air pada daun atau gunakan humidifier untuk menjaga kelembaban, terutama untuk tanaman tropis.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6" data-aos="zoom-in" data-aos-delay="400">
                    <div class="card border-0 rounded-4 shadow-sm p-4">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 me-3">
                                <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                                    <i class="bi bi-shield-check text-danger fs-4"></i>
                                </div>
                            </div>
                            <div>
                                <h5 class="fw-semibold mb-2">Bersihkan Daun</h5>
                                <p class="text-muted small mb-0">Bersihkan debu pada daun secara rutin agar fotosintesis berjalan optimal dan tanaman terlihat lebih segar.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <footer class="bg-light pt-5 pb-3" data-aos="fade-up">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4" data-aos="fade-right" data-aos-delay="200">
                    <h5 class="text-magenta fw-bold">Pecinta Tanaman</h5>
                    <p class="small text-muted">Jelajahi keindahan tanaman, mulai dari pemula hingga ahli.</p>
                </div>
                <div class="col-md-3 mb-4">
                    
                </div>
                <div class="col-md-3 mb-4" data-aos="fade-left" data-aos-delay="300">
                    <h6 class="fw-bold">Tentang Kami</h6>
                    <ul class="list-unstyled small">
                        <li><a href="kontak.php" class="text-decoration-none text-muted">Tanya Jawab</a></li>
                        <li><a href="perawatan.php" class="text-decoration-none text-muted">Cara merawat</a></li>
                        <li><a href="kontak.php" class="text-decoration-none text-muted">Hubungi kami</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  // Inisialisasi AOS
  AOS.init({
    duration: 1000, // Durasi animasi dalam ms
    once: true, // Apakah animasi hanya terjadi sekali saat scroll ke elemen
  });
</script>

</body>
</html>