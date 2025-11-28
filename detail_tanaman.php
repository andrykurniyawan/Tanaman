<?php
// detail_tanaman.php
session_start();
include 'lib/koneksi.php';

// Jika koneksi error (opsional — cek variabel $conn)
if (!isset($conn) || $conn->connect_errno) {
    echo "Koneksi database bermasalah: " . ($conn->connect_error ?? '');
    exit;
}

// Pastikan id ada, kalau tidak tampilkan pesan dan link kembali
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p>ID tanaman tidak diberikan atau tidak valid. <a href='jadwal_perawatan.php'>Kembali</a></p>";
    exit;
}

$id = intval($_GET['id']);

// === PROSES VERIFIKASI PASSWORD ===
$password_correct = "123"; // Ganti dengan password yang Anda inginkan
$show_password_modal = false;
$action_type = ''; // 'edit' atau 'delete'
$error_message = '';

if (isset($_POST['verify_password'])) {
    $input_password = $_POST['password'] ?? '';
    $action_type = $_POST['action_type'] ?? '';
    
    if ($input_password === $password_correct) {
        // Password benar, redirect ke halaman yang sesuai
        if ($action_type === 'edit') {
            header("Location: edit_tanaman.php?id=" . $id);
            exit;
        } elseif ($action_type === 'delete') {
            // Langsung hapus di sini
            $stmt_delete = $conn->prepare("DELETE FROM tanaman WHERE id = ?");
            $stmt_delete->bind_param("i", $id);
            
            if ($stmt_delete->execute()) {
                $_SESSION['success_message'] = 'Tanaman berhasil dihapus!';
                header("Location: jadwal_perawatan.php");
                exit;
            } else {
                $error_message = 'Gagal menghapus tanaman: ' . $conn->error;
            }
            $stmt_delete->close();
        }
    } else {
        $error_message = 'Password salah! Silakan coba lagi.';
        $show_password_modal = true;
        $action_type = $_POST['action_type'];
    }
}

// Cek apakah tombol edit/delete diklik
if (isset($_GET['action'])) {
    $show_password_modal = true;
    $action_type = $_GET['action'];
}

// Prepare dan ambil data
$stmt = $conn->prepare("SELECT * FROM tanaman WHERE id = ?");
if (!$stmt) {
    echo "Query prepare error: " . $conn->error;
    exit;
}
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$tanaman = $result->fetch_assoc();

if (!$tanaman) {
    echo "<p>Tanaman tidak ditemukan. <a href='jadwal_perawatan.php'>Kembali</a></p>";
    exit;
}

// Gunakan nilai fallback kalau kolom belum ada di DB
$pengertian = $tanaman['pengertian'] ?? 'Belum ada informasi pengertian untuk tanaman ini.';
$cara_penanaman = $tanaman['cara_penanaman'] ?? 'Belum ada informasi cara penanaman.';
$cara_perawatan = $tanaman['cara_perawatan'] ?? 'Belum ada informasi cara perawatan.';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($tanaman['nama']); ?> - Detail Tanaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .modal-backdrop.show {
            opacity: 0.5;
        }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <a href="jadwal_perawatan.php" class="btn btn-secondary mb-4">&larr; Kembali</a>

    <?php if ($error_message): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($error_message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-lg border-0">
        <img src="<?php echo htmlspecialchars($tanaman['gambar']); ?>" 
             class="card-img-top" 
             style="height:400px; object-fit:cover;"
             onerror="this.src='https://via.placeholder.com/800x400?text=<?php echo urlencode($tanaman['nama']); ?>'">

        <div class="card-body p-4">
            <h2 class="fw-bold"><?php echo htmlspecialchars($tanaman['nama']); ?></h2>
            <p class="text-muted"><em><?php echo htmlspecialchars($tanaman['nama_ilmiah'] ?? ''); ?></em></p>

            <hr>

            <h4>Pengertian</h4>
            <p><?php echo nl2br(htmlspecialchars($pengertian)); ?></p>

            <h4>Cara Penanaman</h4>
            <p><?php echo nl2br(htmlspecialchars($cara_penanaman)); ?></p>

            <h4>Cara Perawatan</h4>
            <p><?php echo nl2br(htmlspecialchars($cara_perawatan)); ?></p>

            <hr>

            <h5>Informasi Dasar</h5>
            <ul>
                <li><strong>Kategori:</strong> <?php echo htmlspecialchars($tanaman['kategori'] ?? '-'); ?></li>
                <li><strong>Tingkat Perawatan:</strong> <?php echo htmlspecialchars($tanaman['tingkat_perawatan'] ?? '-'); ?></li>
                <li><strong>Frekuensi Penyiraman:</strong> setiap <?php echo htmlspecialchars($tanaman['frekuensi_penyiraman'] ?? '-'); ?> hari</li>
                <li><strong>Kebutuhan Cahaya:</strong> <?php echo htmlspecialchars($tanaman['kebutuhan_cahaya'] ?? '-'); ?></li>
                <li><strong>Pemupukan:</strong> tiap <?php echo htmlspecialchars($tanaman['pemupukan'] ?? '-'); ?> hari</li>
                <li><strong>Suhu Ideal:</strong> <?php echo htmlspecialchars($tanaman['suhu_ideal'] ?? '-'); ?></li>
                <li><strong>Kelembaban:</strong> <?php echo htmlspecialchars($tanaman['kelembaban'] ?? '-'); ?></li>
            </ul>
            <hr>

            <div class="d-flex gap-2">
                <a href="?id=<?php echo $tanaman['id']; ?>&action=edit" 
                   class="btn btn-warning w-50">
                    <i class="bi bi-pencil-square"></i> Edit
                </a>

                <a href="?id=<?php echo $tanaman['id']; ?>&action=delete" 
                   class="btn btn-danger w-50">
                    <i class="bi bi-trash"></i> Hapus
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Password -->
<div class="modal fade <?php echo $show_password_modal ? 'show' : ''; ?>" 
     id="passwordModal" 
     tabindex="-1" 
     style="<?php echo $show_password_modal ? 'display: block;' : ''; ?>">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-shield-lock"></i> Verifikasi Password
                </h5>
                <button type="button" class="btn-close" onclick="closeModal()"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <p class="text-muted mb-3">
                        Masukkan password untuk 
                        <strong><?php echo $action_type === 'edit' ? 'mengedit' : 'menghapus'; ?></strong> 
                        tanaman ini.
                    </p>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" 
                               class="form-control" 
                               id="password" 
                               name="password" 
                               required 
                               autofocus>
                    </div>
                    <input type="hidden" name="action_type" value="<?php echo htmlspecialchars($action_type); ?>">
                    <input type="hidden" name="verify_password" value="1">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Verifikasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($show_password_modal): ?>
<div class="modal-backdrop fade show"></div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function closeModal() {
    window.location.href = 'detail_tanaman.php?id=<?php echo $id; ?>';
}

// Auto focus pada input password saat modal muncul
<?php if ($show_password_modal): ?>
document.getElementById('password').focus();
<?php endif; ?>
</script>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>