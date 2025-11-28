<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; 

// PROSES EMAIL
$email_status = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['kirim_email'])) {

    $nama   = $_POST['nama'];
    $email  = $_POST['email'];
    $pesan  = $_POST['pesan'];

    $mail = new PHPMailer(true);

    try {
        // Konfigurasi SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'andrekurniawan3041@gmail.com';  
        $mail->Password   = 'ahhv vddk hafz gnei'; 
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Data dari form
        $mail->setFrom($email, $nama);
        $mail->addAddress('andrekurniawan3041@gmail.com'); 

        $mail->Subject = "Pesan Baru dari $nama";
        $mail->Body    = "Nama: $nama\nEmail: $email\n\nPesan:\n$pesan";

        $mail->send();
        $email_status = "Pesan berhasil dikirim ke email admin!";
    } catch (Exception $e) {
        $email_status = "Gagal mengirim email. Error: {$mail->ErrorInfo}";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kontak Kami</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        .navbar {
            background-color: #ffffff !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
    </style>
</head>

<body class="bg-light">

<!-- NAVBAR -->
<header data-aos="fade-down" data-aos-duration="1000">
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Pecinta Tanaman</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="Home.php">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="perawatan.php">Perawatan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="jadwal_perawatan.php">Jadwal Perawatan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="kontak.php">Kontak</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
</header>

<!-- CONTENT -->
<div class="container my-5">
    <h2 class="text-center mb-4" data-aos="zoom-in">Hubungi Kami</h2>

    <?php if ($email_status): ?>
        <div class="alert alert-info text-center"><?= $email_status ?></div>
    <?php endif; ?>

    <div class="card p-4 shadow-sm" data-aos="fade-up" data-aos-duration="1000">
        <ul class="nav nav-tabs mb-3">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#wa">WhatsApp</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#email">Email</button>
            </li>
        </ul>

        <div class="tab-content">

            <!-- WHATSAPP -->
            <div class="tab-pane fade show active" id="wa" data-aos="fade-right">
                <form id="waForm">
                    <div class="mb-3">
                        <label>Nama Anda</label>
                        <input type="text" id="waName" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Pesan</label>
                        <textarea id="waMessage" class="form-control" rows="4" required></textarea>
                    </div>

                    <button type="button" onclick="sendWA()" class="btn btn-success w-100">
                        Kirim via WhatsApp
                    </button>
                </form>
            </div>

            <!-- EMAIL -->
            <div class="tab-pane fade" id="email" data-aos="fade-left">
                <form method="POST">
                    <input type="hidden" name="kirim_email" value="1">

                    <div class="mb-3">
                        <label>Nama Anda</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Email Anda</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Pesan</label>
                        <textarea name="pesan" class="form-control" rows="4" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Kirim via Email
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="bg-light pt-5 pb-3" data-aos="fade-up">
    <div class="container">
        <div class="row">

            <div class="col-md-6 mb-4">
                <h5 class="fw-bold">Pecinta Tanaman</h5>
                <p class="small text-muted">Jelajahi keindahan tanaman, mulai dari pemula hingga ahli.</p>
            </div>

            <div class="col-md-3 mb-4"></div>

            <div class="col-md-3 mb-4">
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

<!-- JS -->
<script>
function sendWA() {
    const name = document.getElementById("waName").value.trim();
    const msg  = document.getElementById("waMessage").value.trim();

    if (name === "" || msg === "") {
        alert("Harap isi semua field!");
        return;
    }

    const adminWA = "6283839585511";

    const url = `https://api.whatsapp.com/send?phone=${adminWA}&text=Halo%20Admin,%20saya%20${encodeURIComponent(name)}.%0A%0A${encodeURIComponent(msg)}`;

    window.open(url, "_blank");
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();
</script>

</body>
</html>
