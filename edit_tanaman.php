<?php
include 'lib/koneksi.php';

// Pastikan id ada
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "ID tanaman tidak valid.";
    exit;
}

$id = intval($_GET['id']);

// Ambil data tanaman
$stmt = $conn->prepare("SELECT * FROM tanaman WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$tanaman = $result->fetch_assoc();

if (!$tanaman) {
    echo "Tanaman tidak ditemukan.";
    exit;
}

// Jika form disubmit
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $nama_ilmiah = $_POST['nama_ilmiah'];
    $kategori = $_POST['kategori'];
    $tingkat = $_POST['tingkat_perawatan'];
    $frekuensi = $_POST['frekuensi_penyiraman'];
    $cahaya = $_POST['kebutuhan_cahaya'];
    $pemupukan = $_POST['pemupukan'];
    $suhu = $_POST['suhu_ideal'];
    $kelembaban = $_POST['kelembaban'];
    $pengertian = $_POST['pengertian'];
    $cara_penanaman = $_POST['cara_penanaman'];
    $cara_perawatan = $_POST['cara_perawatan'];
    $gambar = $_POST['gambar'];

    $stmt = $conn->prepare("UPDATE tanaman SET 
        nama=?, nama_ilmiah=?, kategori=?, tingkat_perawatan=?, 
        frekuensi_penyiraman=?, kebutuhan_cahaya=?, pemupukan=?, 
        suhu_ideal=?, kelembaban=?, pengertian=?, 
        cara_penanaman=?, cara_perawatan=?, gambar=? 
        WHERE id=?");

    $stmt->bind_param(
        "ssssissssssssi", 
        $nama, $nama_ilmiah, $kategori, $tingkat,
        $frekuensi, $cahaya, $pemupukan,
        $suhu, $kelembaban, $pengertian,
        $cara_penanaman, $cara_perawatan, $gambar, $id
    );

    if ($stmt->execute()) {
        header("Location: detail_tanaman.php?id=$id&update=success");
        exit;
    } else {
        echo "Gagal update: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tanaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <a href="detail_tanaman.php?id=<?php echo $id; ?>" class="btn btn-secondary mb-4">&larr; Kembali</a>

    <div class="card shadow-lg border-0">
        <div class="card-body p-4">

            <h2 class="fw-bold mb-4">Edit Tanaman</h2>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Tanaman</label>
                    <input type="text" name="nama" class="form-control" value="<?php echo $tanaman['nama']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Ilmiah</label>
                    <input type="text" name="nama_ilmiah" class="form-control" value="<?php echo $tanaman['nama_ilmiah']; ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="kategori" class="form-control" value="<?php echo $tanaman['kategori']; ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Tingkat Perawatan</label>
                    <select name="tingkat_perawatan" class="form-control">
                        <option <?php if($tanaman['tingkat_perawatan']=="Mudah") echo "selected"; ?>>Mudah</option>
                        <option <?php if($tanaman['tingkat_perawatan']=="Sedang") echo "selected"; ?>>Sedang</option>
                        <option <?php if($tanaman['tingkat_perawatan']=="Sulit") echo "selected"; ?>>Sulit</option>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Penyiraman (hari)</label>
                        <input type="number" name="frekuensi_penyiraman" class="form-control" value="<?php echo $tanaman['frekuensi_penyiraman']; ?>">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Kebutuhan Cahaya</label>
                        <input type="text" name="kebutuhan_cahaya" class="form-control" value="<?php echo $tanaman['kebutuhan_cahaya']; ?>">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Pemupukan (hari)</label>
                        <input type="number" name="pemupukan" class="form-control" value="<?php echo $tanaman['pemupukan']; ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Suhu Ideal</label>
                    <input type="text" name="suhu_ideal" class="form-control" value="<?php echo $tanaman['suhu_ideal']; ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kelembaban</label>
                    <input type="text" name="kelembaban" class="form-control" value="<?php echo $tanaman['kelembaban']; ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Pengertian</label>
                    <textarea name="pengertian" class="form-control" rows="3"><?php echo $tanaman['pengertian']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Cara Penanaman</label>
                    <textarea name="cara_penanaman" class="form-control" rows="3"><?php echo $tanaman['cara_penanaman']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Cara Perawatan</label>
                    <textarea name="cara_perawatan" class="form-control" rows="3"><?php echo $tanaman['cara_perawatan']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">URL Gambar</label>
                    <input type="text" name="gambar" class="form-control" value="<?php echo $tanaman['gambar']; ?>">
                </div>

                <button type="submit" name="submit" class="btn btn-primary w-100 mt-3">
                    Simpan Perubahan
                </button>

            </form>

        </div>
    </div>
</div>

</body>
</html>
