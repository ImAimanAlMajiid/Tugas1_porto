<?php
if (session_status() === PHP_SESSION_NONE) {
    
}
// Path ABSOLUTE ke koneksi
require_once dirname(__DIR__) . '/config/koneksi.php';

// Cek login
if (!isset($_SESSION['user'])) {
    echo "<div class='alert alert-danger'>Silakan login terlebih dahulu!</div>";
    exit;
}

// TAMBAH DATA
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $query = "INSERT INTO level (nama) VALUES ('$nama')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil ditambahkan'); window.location='?page=level';</script>";
    } else {
        echo "<script>alert('Gagal: " . mysqli_error($conn) . "');</script>";
    }
}

// HAPUS DATA
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $query = "DELETE FROM level WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil dihapus'); window.location='?page=level';</script>";
    }
}

// EDIT DATA - Ambil data
$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM level WHERE id = $id");
    $edit = mysqli_fetch_assoc($result);
}

// UPDATE DATA
if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $query = "UPDATE level SET nama = '$nama' WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil diupdate'); window.location='?page=level';</script>";
    }
}
?>

<h3 class="mb-4"><i class="fas fa-layer-group text-primary"></i> Data Level Pendidikan</h3>

<!-- Search Box -->
<div class="mb-3">
    <div class="input-group shadow-sm">
        <span class="input-group-text bg-primary text-white">
            <i class="fas fa-search"></i>
        </span>
        <input type="text" id="searchData" class="form-control" placeholder="Cari data...">
    </div>
</div>

<!-- FORM -->
<div class="card mb-4">
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
            <div class="mb-3">
                <label class="form-label">Nama Level</label>
                <input type="text" name="nama" class="form-control" 
                       value="<?= htmlspecialchars($edit['nama'] ?? '') ?>" required>
            </div>
            <?php if ($edit): ?>
                <button type="submit" name="update" class="btn btn-warning">Update</button>
                <a href="?page=level" class="btn btn-secondary">Batal</a>
            <?php else: ?>
                <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Search Box -->
<div class="mb-3">
    <div class="input-group">
        <span class="input-group-text bg-primary text-white">
            <i class="fas fa-search"></i>
        </span>
        <input type="text" id="searchData" class="form-control" placeholder="Cari data...">
    </div>
</div>

<!-- TABEL -->
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr><th>No</th><th>Nama Level</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $data = mysqli_query($conn, "SELECT * FROM level ORDER BY id DESC");
                while ($d = mysqli_fetch_assoc($data)):
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($d['nama']) ?></td>
                    <td>
                        <a href="?page=level&edit=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="?page=level&hapus=<?= $d['id'] ?>" class="btn btn-danger btn-sm" 
                           onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>