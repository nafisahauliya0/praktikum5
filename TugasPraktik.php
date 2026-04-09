<?php
/**
 * File: laporan_cleanhub.php
 * Deskripsi: Fitur Tambah Laporan dengan Upload Foto untuk Aplikasi CleanHub
 * Sesuai dengan Modul 5: Session dan Upload File
 */

// 1. KONFIGURASI DIREKTORI
$target_dir = "uploads/";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$upload_message = "";
$message_class = "";

// 2. LOGIKA PEMROSESAN UPLOAD
if (isset($_POST["submit_laporan"])) {
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Cek apakah file benar-benar gambar
    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
    if($check !== false) {
        $uploadOk = 1;
    } else {
        $upload_message = "File bukan gambar.";
        $uploadOk = 0;
    }

    // Batasi format file (JPG, JPEG, PNG)
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
        $upload_message = "Hanya format JPG, JPEG, & PNG yang diizinkan.";
        $uploadOk = 0;
    }

    // Proses pindahkan file jika valid
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            $upload_message = "Laporan dan Foto '" . htmlspecialchars(basename($_FILES["fileToUpload"]["name"])) . "' berhasil dikirim!";
            $message_class = "alert-success";
        } else {
            $upload_message = "Maaf, terjadi kesalahan saat mengunggah file.";
            $message_class = "alert-danger";
        }
    } else {
        $message_class = "alert-warning";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CleanHub - Form Laporan Sampah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 15px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .btn-lapor { background-color: #00bcd4; color: white; }
        .btn-lapor:hover { background-color: #0097a7; color: white; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4">
                <h3 class="text-center mb-4" style="color: #00bcd4;">Form Laporan CleanHub</h3>
                
                <?php if ($upload_message): ?>
                    <div class="alert <?php echo $message_class; ?> alert-dismissible fade show" role="alert">
                        <?php echo $upload_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Lokasi Sampah</label>
                        <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Jl. Telekomunikasi" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi Masalah</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan kondisi sampah..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Unggah Foto Sampah</label>
                        <input type="file" name="fileToUpload" class="form-control" id="fileToUpload" required>
                        <div class="form-text">Format: JPG, JPEG, PNG.</div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" name="submit_laporan" class="btn btn-lapor btn-lg">Kirim Laporan</button>
                    </div>
                </form>
                
                <div class="mt-3 text-center">
                    <a href="CLEAN HUB.html" class="text-decoration-none" style="color: #6c757d;">&larr; Kembali ke Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>