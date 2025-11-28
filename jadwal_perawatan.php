<?php
include 'lib/koneksi.php';

// Fungsi untuk mendapatkan tanaman
$search = isset($_GET['search']) ? $_GET['search'] : '';
$limit = isset($_GET['all']) ? 1000 : 9;

if ($search) {
    $stmt = $conn->prepare("SELECT * FROM tanaman WHERE nama LIKE ? OR nama_ilmiah LIKE ? LIMIT ?");
    $searchParam = "%$search%";
    $stmt->bind_param("ssi", $searchParam, $searchParam, $limit);
} else {
    $stmt = $conn->prepare("SELECT * FROM tanaman LIMIT ?");
    $stmt->bind_param("i", $limit);
}

$stmt->execute();
$result = $stmt->get_result();

// Hitung total tanaman
$total_tanaman = $conn->query("SELECT COUNT(*) as total FROM tanaman")->fetch_assoc()['total'];

// Password untuk akses tambah tanaman
$PASSWORD_ADMIN = "123"; // ganti sesuai keinginan

if (isset($_POST['cek_password'])) {
    if ($_POST['password_admin'] === $PASSWORD_ADMIN) {
        header("Location: tambah_tanaman.php");
        exit;
    } else {
        echo "<script>alert('Password salah!');</script>";
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Perawatan - Pecinta Tanaman</title>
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

        .search-container {
            max-width: 700px;
            margin: 0 auto;
        }

        .search-input {
            border-radius: 50px;
            padding: 0.8rem 1.5rem;
            border: 2px solid #e5e7eb;
            font-size: 1rem;
        }

        .search-input:focus {
            box-shadow: 0 0 0 0.25rem rgba(45, 80, 22, 0.15);
            border-color: #2d5016;
        }

        .btn-search {
            border-radius: 50px;
            padding: 0.8rem 1.2rem;
            background-color: #2d5016;
            border: none;
            font-weight: 600;
            white-space: nowrap;
            font-size: 0.95rem;
        }

        .btn-search:hover {
            background-color: #005509ff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 85, 9, 0.3);
        }

        /* Card Styles */
        .plant-card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            height: 100%;
        }

        .plant-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }

        .plant-img {
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .plant-card:hover .plant-img {
            transform: scale(1.1);
        }

        .badge-level {
            position: absolute;
            top: 1rem;
            left: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            z-index: 2;
        }

        .level-mudah {
            background-color: #10b981;
            color: white;
        }

        .level-sedang {
            background-color: #f59e0b;
            color: white;
        }

        .level-sulit {
            background-color: #ef4444;
            color: white;
        }

        .plant-info {
            padding: 1.5rem;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 0.5rem;
        }

        .info-item i {
            color: #2d5016;
        }

        .btn-detail {
            background-color: #2d5016;
            color: white;
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-detail:hover {
            background-color: #005509ff;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 85, 9, 0.3);
        }

        .btn-show-all {
            background: linear-gradient(135deg, #2d5016 0%, #005509ff 100%);
            color: white;
            border: none;
            padding: 1rem 3rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-show-all:hover {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 85, 9, 0.3);
        }

        .stats-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            text-align: center;
        }

        .stats-number {
            font-size: 3rem;
            font-weight: 700;
            color: #2d5016;
        }

        footer {
            background-color: #f9fafb;
            margin-top: 4rem;
        }

        .img-overlay {
            position: relative;
            overflow: hidden;
            border-radius: 20px 20px 0 0;
        }

        .img-overlay::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 60%, rgba(0,0,0,0.3) 100%);
        }

        @media (max-width: 576px) {
            .search-container form {
                flex-direction: column;
            }
            
            .btn-search {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<header data-aos="fade-down" data-aos-duration="800">
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Pecinta Tanaman</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="Home.php">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="perawatan.php">Perawatan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="jadwal_perawatan.php">Jadwal Perawatan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="kontak.php">Kontak</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
</header>

<!-- Hero Section -->
<section class="hero-banner text-center my-4" style="margin-top: 1.5rem !important;" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="200">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3 text-white" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">Jadwal Perawatan Tanaman</h1>
        <p class="text-white" data-aos="fade-up" data-aos-duration="800" data-aos-delay="600">Temukan tanaman yang sesuai dengan kebutuhan Anda</p>
        
        <!-- Search Bar -->
        <div class="search-container mt-4" data-aos="fade-up" data-aos-duration="800" data-aos-delay="800">
            <form action="" method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control search-input" 
                       placeholder="Cari tanaman..." 
                       value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-success btn-search">
                    <i class="bi bi-search"></i> Cari
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="container my-5">
    <div class="row g-4">
        <div class="col-md-4" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
            <div class="stats-card">
                <div class="stats-number"><?php echo $total_tanaman; ?></div>
                <div class="text-muted fw-semibold">Total Tanaman</div>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
            <div class="stats-card">
                <div class="stats-number"><?php echo $conn->query("SELECT COUNT(*) as total FROM tanaman WHERE tingkat_perawatan = 'Mudah'")->fetch_assoc()['total']; ?></div>
                <div class="text-muted fw-semibold">Tanaman Mudah</div>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-duration="800" data-aos-delay="500">
            <div class="stats-card">
                <div class="stats-number"><?php echo $conn->query("SELECT COUNT(*) as total FROM tanaman WHERE tingkat_perawatan = 'Sulit'")->fetch_assoc()['total']; ?></div>
                <div class="text-muted fw-semibold">Tanaman Sulit</div>
            </div>
        </div>
    </div>
</section>

<!-- Plants Grid -->
<section class="container my-5" id="hasil-pencarian">
    <div class="mb-4 text-end">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPassword">
        <i class="bi bi-plus-circle"></i> Tambah Tanaman
    </button>
</div>

    <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-right" data-aos-duration="800">
        <h2 class="fw-bold">
            <?php echo $search ? 'Hasil Pencarian: ' . htmlspecialchars($search) : 'Tanaman Hias'; ?>
        </h2>
        <?php if ($search): ?>
            <a href="jadwal_perawatan.php" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle"></i> Reset
            </a>
        <?php endif; ?>
    </div>
    
    <div class="row g-4">
        <?php 
        if ($result->num_rows > 0):
            $delay = 0;
            while($row = $result->fetch_assoc()): 
                $level_class = 'level-' . strtolower($row['tingkat_perawatan']);
        ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-duration="800" data-aos-delay="<?php echo $delay; ?>">
                <div class="plant-card">
                    <div class="img-overlay">
                        <img src="<?php echo htmlspecialchars($row['gambar']); ?>" 
                             class="plant-img w-100" 
                             alt="<?php echo htmlspecialchars($row['nama']); ?>"
                             onerror="this.src='https://via.placeholder.com/400x250?text=<?php echo urlencode($row['nama']); ?>'">
                        <span class="badge-level <?php echo $level_class; ?>"><?php echo $row['tingkat_perawatan']; ?></span>
                    </div>
                    <div class="plant-info">
                        <h5 class="fw-bold mb-2"><?php echo $row['nama']; ?></h5>
                        <p class="text-muted small mb-3"><em><?php echo $row['nama_ilmiah']; ?></em></p>
                        <div class="info-item"><i class="bi bi-droplet-fill"></i> <span>Siram setiap <?php echo $row['frekuensi_penyiraman']; ?> hari</span></div>
                        <div class="info-item"><i class="bi bi-sun-fill"></i> <span>Cahaya: <?php echo $row['kebutuhan_cahaya']; ?></span></div>
                        <div class="info-item"><i class="bi bi-thermometer-half"></i> <span><?php echo $row['suhu_ideal']; ?></span></div>
                        <a href="detail_tanaman.php?id=<?php echo $row['id']; ?>" class="btn btn-detail mt-3"><i class="bi bi-info-circle"></i> Pelajari Selengkapnya</a>
                    </div>
                </div>
            </div>
        <?php 
                $delay += 100;
                if ($delay > 400) $delay = 0;
            endwhile;
        else:
        ?>
            <div class="col-12 text-center py-5" data-aos="fade-up" data-aos-duration="800">
                <i class="bi bi-search" style="font-size: 4rem; color: #d1d5db;"></i>
                <p class="text-muted mt-3 fs-5">Tanaman tidak ditemukan. Coba kata kunci lain.</p>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Show All Button -->
    <?php if (!isset($_GET['all']) && !$search && $total_tanaman > 9): ?>
    <div class="text-center mt-5" data-aos="zoom-in" data-aos-duration="800">
        <a href="?all=true" class="btn btn-show-all">
            <i class="bi bi-grid-3x3-gap"></i> Lihat Semua Tanaman (<?php echo $total_tanaman; ?>)
        </a>
    </div>
    <?php endif; ?>
</section>

<!-- Footer -->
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
    AOS.init({
        once: true,
        mirror: false,
        offset: 100,
        duration: 800,
        easing: 'ease-in-out',
    });
</script>

<!-- Auto Scroll ke Hasil Pencarian -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const searchParam = urlParams.get('search');
    const allParam = urlParams.get('all');
    
    if (searchParam || allParam) {
        const heading = document.querySelector('#hasil-pencarian h2.fw-bold');
        if (heading) {
            const offset = 100;
            const elementPosition = heading.getBoundingClientRect().top;
            const offsetPosition = elementPosition + window.pageYOffset - offset;
            
            window.scrollTo({
                top: offsetPosition,
                behavior: 'auto'
            });
        }
    }
});
</script>

<!-- Modal Password -->
<div class="modal fade" id="modalPassword" tabindex="-1" aria-labelledby="modalPasswordLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalPasswordLabel">Masukkan Password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="POST" action="">
      <div class="modal-body">
        <label class="form-label">Password Admin</label>
        <input type="password" name="password_admin" class="form-control" required>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" name="cek_password" class="btn btn-primary">Lanjutkan</button>
      </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
<?php
$stmt->close();
$conn->close();
?>