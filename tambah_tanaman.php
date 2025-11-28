<?php
include 'lib/koneksi.php';

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Ambil semua input
    $nama               = $_POST['nama'];
    $nama_ilmiah        = $_POST['nama_ilmiah'];
    $kategori           = $_POST['kategori'];
    $tingkat_perawatan  = $_POST['tingkat_perawatan'];
    $frekuensi          = $_POST['frekuensi_penyiraman'];
    $cahaya             = $_POST['kebutuhan_cahaya'];
    $pemupukan          = $_POST['pemupukan'];
    $suhu               = $_POST['suhu_ideal'];
    $kelembaban         = $_POST['kelembaban'];
    $pengertian         = $_POST['pengertian'];
    $cara_penanaman     = $_POST['cara_penanaman'];
    $cara_perawatan     = $_POST['cara_perawatan'];

    // Proses upload file
    $namaFileBaru = null;

    if (!empty($_FILES['gambar']['name'])) {
        $fileName   = $_FILES['gambar']['name'];
        $tmpName    = $_FILES['gambar']['tmp_name'];

        $ext = pathinfo($fileName, PATHINFO_EXTENSION);
        $namaFileBaru = 'foto_' . time() . '.' . $ext;

        move_uploaded_file($tmpName, "foto_tanaman/" . $namaFileBaru);
    }

    // Query insert
    $stmt = $conn->prepare("
        INSERT INTO tanaman
        (nama, nama_ilmiah, kategori, tingkat_perawatan, gambar, frekuensi_penyiraman, kebutuhan_cahaya, pemupukan, suhu_ideal, kelembaban, pengertian, cara_penanaman, cara_perawatan)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "sssssssssssss",
        $nama, $nama_ilmiah, $kategori, $tingkat_perawatan,
        $namaFileBaru, $frekuensi, $cahaya, $pemupukan,
        $suhu, $kelembaban, $pengertian, $cara_penanaman, $cara_perawatan
    );

    if ($stmt->execute()) {
        echo "<script>alert('Tanaman berhasil ditambahkan!'); window.location='jadwal_perawatan.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan tanaman');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Tanaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white text-center">
            <h3>Tambah Tanaman Baru</h3>
        </div>

        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">

                <div class="row">
                    <div class="col-md-6">

                        <label class="form-label">Nama Tanaman</label>
                        <input type="text" name="nama" class="form-control" required>

                        <label class="form-label mt-3">Nama Ilmiah</label>
                        <input type="text" name="nama_ilmiah" class="form-control" required>

                        <label class="form-label mt-3">Kategori</label>
                        <input type="text" name="kategori" class="form-control" required>

                        <label class="form-label mt-3">Tingkat Perawatan</label>
                        <select name="tingkat_perawatan" class="form-control" required>
                            <option value="Mudah">Mudah</option>
                            <option value="Sedang">Sedang</option>
                            <option value="Sulit">Sulit</option>
                        </select>

                        <label class="form-label mt-3">Upload Foto</label>
                        <input type="file" name="gambar" class="form-control">

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">Frekuensi Penyiraman (hari)</label>
                        <input type="text" name="frekuensi_penyiraman" class="form-control" required>

                        <label class="form-label mt-3">Kebutuhan Cahaya</label>
                        <input type="text" name="kebutuhan_cahaya" class="form-control" required>

                        <label class="form-label mt-3">Pemupukan</label>
                        <input type="text" name="pemupukan" class="form-control" required>

                        <label class="form-label mt-3">Suhu Ideal</label>
                        <input type="text" name="suhu_ideal" class="form-control" required>

                        <label class="form-label mt-3">Kelembaban</label>
                        <input type="text" name="kelembaban" class="form-control" required>

                    </div>
                </div>

                <label class="form-label mt-3">Pengertian</label>
                <textarea name="pengertian" class="form-control" rows="3" required></textarea>

                <label class="form-label mt-3">Cara Penanaman</label>
                <textarea name="cara_penanaman" class="form-control" rows="3" required></textarea>

                <label class="form-label mt-3">Cara Perawatan</label>
                <textarea name="cara_perawatan" class="form-control" rows="3" required></textarea>

                <button class="btn btn-success mt-4 w-100">Simpan Tanaman</button>

            </form>
        </div>
    </div>
</div>

</body>
</html>
