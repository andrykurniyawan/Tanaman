<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pecinta Tanaman - Bootstrap 5</title>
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
        .search-bar-float {
            position: absolute;
            bottom: -2.5rem; /* Menarik ke atas */
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            width: 90%;
            max-width: 900px;
        }

        /* Hanya animasi dan transisi */
        .plant-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .plant-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1) !important;
        }
        
        .wishlist-btn {
            transition: all 0.3s ease;
        }
        
        .wishlist-btn:hover {
            transform: scale(1.1);
        }
        
        .arrow-btn {
            transition: transform 0.2s ease;
        }
        
        .arrow-btn:hover {
            transform: translateX(3px);
        }
    </style>
</head>
<body>

<header data-aos="fade-down" data-aos-easing="ease-out-cubic" data-aos-duration="1000">
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Pecinta Tanaman</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="Home.php">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="perawatan.php">Perawatan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="jadwal_perawatan.php">Jadwal Perawatan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="kontak.php">Kontak</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
</header>


<section class="hero-banner text-center my-4" data-aos="zoom-in" data-aos-duration="1000">
        <div class="container">
            <h1 class="display-5 fw-bold mb-3 text-white" data-aos="fade-up" data-aos-delay="500">Temukan Keindahan Tanaman</h1>
            <p class=" text-white" data-aos="fade-up" data-aos-delay="700">Jelajahi berbagai tanaman untuk rumah Anda!</p>
        </div>
    </section>
    
   <section class="container my-5 py-5">
    <h2 class="mb-4" data-aos="fade-right">Tanaman Populer</h2>
    
    <div class="row g-3">

    <div class="col-12 col-md-6 col-lg-4" data-aos="fade-right" data-aos-delay="100">
        <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-sm">
            <a href="" class="text-decoration-none">
                <div class="position-relative">
                    <img src="https://i.pinimg.com/736x/69/a5/73/69a57341354a598f8fdff98b0d7d1ddc.jpg" class="card-img-top" style="height: 320px; object-fit: cover;" alt="Idle Leaf">
                    <span class="position-absolute bottom-0 start-0 m-3 badge bg-light text-dark px-3 py-2 rounded-pill">Lidah Mertua</span>
                </div>
            </a>
        </div>
    </div>
        
    <div class="col-12 col-md-6 col-lg-4">
        <div class="row g-3">
            <div class="col-12" data-aos="slide-up" data-aos-delay="200">
                <div class="card border-0 rounded-4 overflow-hidden shadow-sm">
                    <a href="" class="text-decoration-none">
                        <div class="position-relative">
                            <img src="https://i.pinimg.com/1200x/64/2d/00/642d00d168f6b1f2944f4bef54c0f04c.jpg" class="card-img-top" style="height: 150px; object-fit: cover;" alt="Snake Plant">
                            <span class="position-absolute bottom-0 start-0 m-2 badge bg-light text-dark px-3 py-2 rounded-pill small">Mawar</span>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-12" data-aos="slide-up" data-aos-delay="400">
                <div class="card border-0 rounded-4 overflow-hidden shadow-sm">
                    <a href="" class="text-decoration-none">
                        <div class="position-relative">
                            <img src="https://images.pexels.com/photos/66319/fern-leaf-roll-nature-66319.jpeg" class="card-img-top" style="height: 150px; object-fit: cover;" alt="Orchid">
                            <span class="position-absolute bottom-0 start-0 m-2 badge bg-light text-dark px-3 py-2 rounded-pill small">Pakis Fiddlehead</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
        
    <div class="col-12 col-md-6 col-lg-4" data-aos="fade-left" data-aos-delay="100">
        <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-sm">
            <a href="" class="text-decoration-none">
                <div class="position-relative">
                    <img src="https://cdn.pixabay.com/photo/2023/07/02/01/47/sunflower-8101149_1280.jpg" class="card-img-top" style="height: 320px; object-fit: cover;" alt="Pothos">
                    <span class="position-absolute bottom-0 start-0 m-3 badge bg-light text-dark px-3 py-2 rounded-pill">Bunga Matahari</span>
                </div>
            </a>
        </div>
    </div>
    
    <div class="col-12 col-md-6 col-lg-4" data-aos="zoom-in-up" data-aos-delay="600">
        <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-sm">
            <a href="" class="text-decoration-none">
                <div class="position-relative">
                    <img src="https://i.pinimg.com/736x/b8/01/81/b8018103c0865ce078dbba5b8e91e1ae.jpg" class="card-img-top" style="height: 280px; object-fit: cover;" alt="Monstera">
                    <span class="position-absolute bottom-0 start-0 m-3 badge bg-light text-dark px-3 py-2 rounded-pill">Kaktus</span>
                </div>
            </a>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-8" data-aos="zoom-in-up" data-aos-delay="700">
        <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-sm">
            <a href="" class="text-decoration-none">
                <div class="position-relative">
                    <img src="https://c.pxhere.com/photos/32/f4/water_lilies_pink_water_lake_flowers_wet_fountain_city_ornamental_plants-928659.jpg!d" class="card-img-top" style="height: 280px; object-fit: cover;" alt="Cactus">
                    <span class="position-absolute bottom-0 start-0 m-3 badge bg-light text-dark px-3 py-2 rounded-pill">Waterlily</span>
                </div>
            </a>
        </div>
    </div>
</div>
</section>


<section>
<div class="container py-4">
    <div>
        <h2 class="mb-4" data-aos="fade-right">Mulai Koleksi Sekarang</h2>
    </div>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
            <div class="col" data-aos="flip-left" data-aos-delay="100">
                <div class="plant-card card border-0 rounded-4 overflow-hidden shadow-sm bg-white">
                    <div class="position-relative" style="height: 140px;">
                        <img src="https://images.unsplash.com/photo-1593691509543-c55fb32d8de5?w=400" class="w-100 h-100" style="object-fit: cover;" alt="Peace Lily">
                        </a>
                        <span class="position-absolute top-0 start-0 m-2 badge bg-danger rounded-pill px-2 py-1" style="font-size: 11px;">
                            <i class="bi bi-star-fill"></i> 4.8
                        </span>
                        <button class="wishlist-btn position-absolute top-0 end-0 m-2 btn btn-light rounded-circle p-0 shadow-sm" style="width: 26px; height: 26px;">
                            <i class="bi bi-heart" style="font-size: 12px;"></i>
                        </button>
                    </div>
                    <div class="card-body p-2">
                        <a href="https://shopee.co.id/Tanaman-Hias-Peace-Lily-Spatufilum-Besar-Segar-i.104611783.3945154358?extraParams=%7B%22display_model_id%22%3A70503620429%2C%22model_selection_logic%22%3A2%7D&sp_atk=934f6827-3a9f-4f98-8d1a-200d6d4b0e2a&xptdk=934f6827-3a9f-4f98-8d1a-200d6d4b0e2a" class="text-decoration-none text-dark">
                        <h6 class="card-title fw-semibold mb-1" style="font-size: 14px;">Peace Lily</h6>
                        <p class="card-text text-muted mb-2" style="font-size: 11px;">Shopee</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold" style="font-size: 13px;">Rp5.500</span>
                            <button class="arrow-btn btn btn-link text-dark p-0 text-decoration-none" style="font-size: 18px;">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col" data-aos="flip-left" data-aos-delay="250">
                <div class="plant-card card border-0 rounded-4 overflow-hidden shadow-sm bg-white">
                    <div class="position-relative" style="height: 140px;">
                        <img src="https://down-id.img.susercontent.com/file/id-11134207-7rasa-m4u68qogz2z798.webp" class="w-100 h-100" style="object-fit: cover;" alt="Spider Plant">
                        </a>
                        <span class="position-absolute top-0 start-0 m-2 badge bg-danger rounded-pill px-2 py-1" style="font-size: 11px;">
                            <i class="bi bi-star-fill"></i> 4.9
                        </span>
                        <button class="wishlist-btn position-absolute top-0 end-0 m-2 btn btn-light rounded-circle p-0 shadow-sm" style="width: 26px; height: 26px;">
                            <i class="bi bi-heart" style="font-size: 12px;"></i>
                        </button>
                    </div>
                    <div class="card-body p-2">
                        <a href="https://shopee.co.id/Promo-COD!!!-Tanaman-Hias-Lili-Paris-Hawai-Lili-Paris-Mini-Spider-Plant-i.241025051.4944907125?extraParams=%7B%22display_model_id%22%3A40493791244%2C%22model_selection_logic%22%3A2%7D&sp_atk=2ca85c8d-0644-4153-aae7-25dbf64d2e42&xptdk=2ca85c8d-0644-4153-aae7-25dbf64d2e42" class="text-decoration-none text-dark">
                        <h6 class="card-title fw-semibold mb-1" style="font-size: 14px;">Spider Plant</h6>
                        <p class="card-text text-muted mb-2" style="font-size: 11px;">Shopee</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold" style="font-size: 13px;">Rp1.999</span>
                            <button class="arrow-btn btn btn-link text-dark p-0 text-decoration-none" style="font-size: 18px;">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col" data-aos="flip-right" data-aos-delay="400">
                <div class="plant-card card border-0 rounded-4 overflow-hidden shadow-sm bg-white">
                    <div class="position-relative" style="height: 140px;">
                        <img src="https://images.unsplash.com/photo-1509423350716-97f9360b4e09?w=400" class="w-100 h-100" style="object-fit: cover;" alt="Aloe Vera">
                        </a>
                        <span class="position-absolute top-0 start-0 m-2 badge bg-danger rounded-pill px-2 py-1" style="font-size: 11px;">
                            <i class="bi bi-star-fill"></i> 4.9
                        </span>
                        <button class="wishlist-btn position-absolute top-0 end-0 m-2 btn btn-light rounded-circle p-0 shadow-sm" style="width: 26px; height: 26px;">
                            <i class="bi bi-heart" style="font-size: 12px;"></i>
                        </button>
                    </div>
                    <div class="card-body p-2">
                        <a href="https://shopee.co.id/Lidah-buaya-tinggi-25-30-cm-kurleb-(beli-3-gratis-1)-i.341926718.6283136469?extraParams=%7B%22display_model_id%22%3A24930793001%2C%22model_selection_logic%22%3A2%7D&sp_atk=64d88917-9b94-4b78-bd3c-c658b7fdcfb0&xptdk=64d88917-9b94-4b78-bd3c-c658b7fdcfb0" class="text-decoration-none text-dark">
                        <h6 class="card-title fw-semibold mb-1" style="font-size: 14px;">Lidah Buaya</h6>
                        <p class="card-text text-muted mb-2" style="font-size: 11px;">Shopee</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold" style="font-size: 13px;">Rp5.000</span>
                            <button class="arrow-btn btn btn-link text-dark p-0 text-decoration-none" style="font-size: 18px;">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col" data-aos="flip-right" data-aos-delay="550">
                <div class="plant-card card border-0 rounded-4 overflow-hidden shadow-sm bg-white">
                    <div class="position-relative" style="height: 140px;">
                        <img src="https://budsnblush.com/cdn/shop/files/rubber_plant_tineke_bnb.png?v=1758819301" class="w-100 h-100" style="object-fit: cover;" alt="Peace Lily">
                        </a>
                        <span class="position-absolute top-0 start-0 m-2 badge bg-danger rounded-pill px-2 py-1" style="font-size: 11px;">
                            <i class="bi bi-star-fill"></i> 4.8
                        </span>
                        <button class="wishlist-btn position-absolute top-0 end-0 m-2 btn btn-light rounded-circle p-0 shadow-sm" style="width: 26px; height: 26px;">
                            <i class="bi bi-heart" style="font-size: 12px;"></i>
                        </button>
                    </div>
                    <div class="card-body p-2">
                        <a href="https://shopee.co.id/Tanaman-Hias-Karet-Kebo-Varigata-Ficus-Elastica-Variegata-i.869120557.22918686050?extraParams=%7B%22display_model_id%22%3A213728954979%2C%22model_selection_logic%22%3A2%7D&sp_atk=4e34c7f4-613b-4df2-a478-9b60bdec7c73&xptdk=4e34c7f4-613b-4df2-a478-9b60bdec7c73" class="text-decoration-none text-dark">
                        <h6 class="card-title fw-semibold mb-1" style="font-size: 14px;">Rubber Plant</h6>
                        <p class="card-text text-muted mb-2" style="font-size: 11px;">Shopee</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold" style="font-size: 13px;">Rp18.500</span>
                            <button class="arrow-btn btn btn-link text-dark p-0 text-decoration-none" style="font-size: 18px;">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                        </a>
                    </div>
                </div>
            </div>

            
            <div class="col" data-aos="flip-up" data-aos-delay="700">
                <div class="plant-card card border-0 rounded-4 overflow-hidden shadow-sm bg-white">
                    <div class="position-relative" style="height: 140px;">
                        <img src="https://th.bing.com/th/id/OIP.Cg6hFtNOGaZX3K1pmnh_wQHaJC?w=202&h=247&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3" class="w-100 h-100" style="object-fit: cover;" alt="Peace Lily">
                        </a>
                        <span class="position-absolute top-0 start-0 m-2 badge bg-danger rounded-pill px-2 py-1" style="font-size: 11px;">
                            <i class="bi bi-star-fill"></i> 4.8
                        </span>
                        <button class="wishlist-btn position-absolute top-0 end-0 m-2 btn btn-light rounded-circle p-0 shadow-sm" style="width: 26px; height: 26px;">
                            <i class="bi bi-heart" style="font-size: 12px;"></i>
                        </button>
                    </div>
                    <div class="card-body p-2">
                        <a href="https://shopee.co.id/Paket-Lengkap-Tanaman-Hias-Dollar-Zamia-Tanaman-ZZ-ZZ-plant-Cantik-i.88274141.28065773555?extraParams=%7B%22display_model_id%22%3A251894589926%2C%22model_selection_logic%22%3A3%7D&sp_atk=f8c19086-cfa9-43a5-9d74-97dd180323ad&xptdk=f8c19086-cfa9-43a5-9d74-97dd180323ad" class="text-decoration-none text-dark">
                        <h6 class="card-title fw-semibold mb-1" style="font-size: 14px;">zz plant</h6>
                        <p class="card-text text-muted mb-2" style="font-size: 11px;">Shopee</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold" style="font-size: 13px;">Rp105.000</span>
                            <button class="arrow-btn btn btn-link text-dark p-0 text-decoration-none" style="font-size: 18px;">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                        </a>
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


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // INISIALISASI AOS
        AOS.init({
            duration: 800, // durasi animasi
            once: true,    // hanya jalankan animasi sekali saat scroll ke bawah
            // Menambahkan anchor placement agar animasi terpicu lebih awal
            anchorPlacement: 'top-bottom' 
        });

        // Toggle wishlist
        document.querySelectorAll('.wishlist-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const icon = this.querySelector('i');
                if (icon.classList.contains('bi-heart')) {
                    icon.classList.remove('bi-heart');
                    icon.classList.add('bi-heart-fill');
                    icon.style.color = '#f50000ff';
                } else {
                    icon.classList.remove('bi-heart-fill');
                    icon.classList.add('bi-heart');
                    icon.style.color = '#333';
                }
            });
        });
    </script>
</body>
</html>