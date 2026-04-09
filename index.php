<?php
include 'koneksi.php';

// ==========================================
// 1. LOGIKA CRUD (CREATE & DELETE)
// ==========================================

// --- PROSES TAMBAH (CREATE) ---
if (isset($_POST['submit_laporan'])) {
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    // Proses Upload File
    $foto = $_FILES['fotoSampah']['name'];
    $tmp = $_FILES['fotoSampah']['tmp_name'];
    $nama_foto_baru = time() . "_" . $foto;
    $path = "uploads/" . $nama_foto_baru;

    if (move_uploaded_file($tmp, $path)) {
        $sql = "INSERT INTO laporan (lokasi, deskripsi, foto, status) 
                VALUES ('$lokasi', '$deskripsi', '$nama_foto_baru', 'Baru')";
        mysqli_query($conn, $sql);
        header("Location: index.php?status=success");
    }
}

// --- PROSES HAPUS (DELETE) ---
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    // Ambil nama file foto dulu supaya bisa dihapus dari folder uploads
    $cari_foto = mysqli_query($conn, "SELECT foto FROM laporan WHERE id_laporan = '$id_hapus'");
    $data_foto = mysqli_fetch_array($cari_foto);
    if(file_exists("uploads/".$data_foto['foto'])) {
        unlink("uploads/".$data_foto['foto']);
    }
    
    mysqli_query($conn, "DELETE FROM laporan WHERE id_laporan = '$id_hapus'");
    header("Location: index.php?status=deleted");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clean Hub | Dashboard CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #00bcd4;
            --dark-color: #212529;
            --sidebar-width: 250px;
        }
        body { background-color: #f8f9fa; }
        .sidebar-nav {
            position: fixed; top: 0; bottom: 0; left: 0;
            width: var(--sidebar-width); background-color: var(--dark-color);
            color: white; padding-top: 20px; z-index: 1000;
        }
        .main-content { margin-left: var(--sidebar-width); padding: 30px; }
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .btn-lapor { background-color: var(--primary-color); color: white; border: none; }
    </style>
</head>
<body>

    <nav class="sidebar-nav shadow">
        <div class="px-3 mb-4 text-center">
            <h4 class="fw-bold"><i class="fas fa-recycle me-2"></i>Clean Hub</h4>
            <hr class="text-secondary">
        </div>
        <ul class="nav flex-column px-2">
            <li class="nav-item">
                <a class="nav-link text-white py-3 active" href="index.php"><i class="fas fa-home me-3"></i>Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white py-3" href="#" data-bs-toggle="modal" data-bs-target="#reportModal"><i class="fas fa-bullhorn me-3"></i>Lapor Sampah</a>
            </li>
        </ul>
    </nav>

    <main class="main-content">
        <header class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold">Manajemen <span style="color: var(--primary-color);">Laporan Sampah</span></h2>
                <p class="text-muted">Data laporan yang tersimpan di database <b>cleanhub_db</b></p>
            </div>
            <button class="btn btn-lapor btn-lg shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#reportModal">
                <i class="fas fa-plus-circle me-2"></i>Buat Laporan
            </button>
        </header>

        <div class="card card-custom p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Lokasi</th>
                            <th>Deskripsi</th>
                            <th>Foto Bukti</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Ambil data dari tabel laporan
                        $query = mysqli_query($conn, "SELECT * FROM laporan ORDER BY id_laporan DESC");
                        while ($row = mysqli_fetch_array($query)) {
                        ?>
                        <tr>
                            <td><b>#<?php echo $row['id_laporan']; ?></b></td>
                            <td><?php echo $row['lokasi']; ?></td>
                            <td class="text-muted"><?php echo substr($row['deskripsi'], 0, 30); ?>...</td>
                            <td>
                                <a href="uploads/<?php echo $row['foto']; ?>" target="_blank">
                                    <img src="uploads/<?php echo $row['foto']; ?>" width="80" class="rounded shadow-sm border">
                                </a>
                            </td>
                            <td><span class="badge bg-info text-dark px-3"><?php echo $row['status']; ?></span></td>
                            <td>
                                <a href="index.php?hapus=<?php echo $row['id_laporan']; ?>" 
                                   class="btn btn-outline-danger btn-sm" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus laporan ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                                <button class="btn btn-outline-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div class="modal fade" id="reportModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px;">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0">
                        <h5 class="fw-bold"><i class="fas fa-file-alt me-2 text-info"></i>Form Laporan Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body px-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Lokasi Sampah</label>
                            <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Depan Gerbang FIT" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi Kejadian</label>
                            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan kondisi tumpukan sampah..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Upload Foto Bukti</label>
                            <input type="file" name="fotoSampah" class="form-control" accept="image/*" required>
                            <small class="text-muted">Gunakan format JPG/PNG.</small>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4">
                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="submit_laporan" class="btn btn-lapor px-4">Kirim Laporan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>