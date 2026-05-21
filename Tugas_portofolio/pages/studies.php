<?php
if (session_status() === PHP_SESSION_NONE) {
}
require_once dirname(__DIR__) . '/config/koneksi.php';

if (!isset($_SESSION['user'])) {
    echo "<div class='alert alert-danger'>Silakan login terlebih dahulu!</div>";
    exit;
}

// TAMBAH
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $idlevel = (int)$_POST['idlevel'];
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $tahun = mysqli_real_escape_string($conn, $_POST['tahun']);
    
    $foto = $_FILES['foto']['name'];
    if ($foto) {
        $target_dir = "../assets/images/";
        // Buat folder jika belum ada
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($foto);
        move_uploaded_file($_FILES['foto']['tmp_name'], $target_file);
    }
    
    $query = "INSERT INTO studies (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) 
              VALUES ('$nama', $idlevel, '$keterangan', '$tahun', '$foto')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil ditambahkan'); window.location='?page=studies';</script>";
    } else {
        echo "<script>alert('Gagal: " . mysqli_error($conn) . "');</script>";
    }
}

// HAPUS
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM studies WHERE id = $id");
    echo "<script>alert('Data berhasil dihapus'); window.location='?page=studies';</script>";
}

// EDIT - Ambil data
$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM studies WHERE id = $id");
    $edit = mysqli_fetch_assoc($result);
}

// UPDATE
if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $idlevel = (int)$_POST['idlevel'];
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $tahun = mysqli_real_escape_string($conn, $_POST['tahun']);
    
    if ($_FILES['foto']['name']) {
        $foto = $_FILES['foto']['name'];
        $target_dir = "../assets/images/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($foto);
        move_uploaded_file($_FILES['foto']['tmp_name'], $target_file);
        $query = "UPDATE studies SET nama='$nama', idlevel=$idlevel, keterangan='$keterangan', 
                  tahun_lulus='$tahun', foto_sekolah='$foto' WHERE id=$id";
    } else {
        $query = "UPDATE studies SET nama='$nama', idlevel=$idlevel, keterangan='$keterangan', 
                  tahun_lulus='$tahun' WHERE id=$id";
    }
    mysqli_query($conn, $query);
    echo "<script>alert('Data berhasil diupdate'); window.location='?page=studies';</script>";
}
?>

<h3 class="mb-4"><i class="fas fa-school text-primary"></i> Data Riwayat Pendidikan</h3>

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
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
            
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Nama Sekolah</label>
                    <input type="text" name="nama" class="form-control mb-2" value="<?= htmlspecialchars($edit['nama'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tahun Lulus</label>
                    <input type="text" name="tahun" class="form-control mb-2" value="<?= htmlspecialchars($edit['tahun_lulus'] ?? '') ?>" required>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Level</label>
                    <select name="idlevel" class="form-control mb-2" required>
                        <option value="">Pilih Level</option>
                        <?php
                        $lvl = mysqli_query($conn, "SELECT * FROM level ORDER BY id");
                        while ($l = mysqli_fetch_assoc($lvl)) {
                            $selected = (isset($edit) && $edit['idlevel'] == $l['id']) ? 'selected' : '';
                            echo "<option value='{$l['id']}' $selected>{$l['nama']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Foto Sekolah</label>
                    <input type="file" name="foto" class="form-control mb-2" accept="image/*">
                    <?php if(isset($edit) && !empty($edit['foto_sekolah']) && file_exists("../assets/images/".$edit['foto_sekolah'])): ?>
                        <small class="text-muted">Foto saat ini: 
                            <img src="../assets/images/<?= $edit['foto_sekolah'] ?>" width="40" height="40" style="object-fit: cover; border-radius: 8px;">
                        </small>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3" required><?= htmlspecialchars($edit['keterangan'] ?? '') ?></textarea>
            </div>
            
            <?php if ($edit): ?>
                <button type="submit" name="update" class="btn btn-warning">Update</button>
                <a href="?page=studies" class="btn btn-secondary">Batal</a>
            <?php else: ?>
                <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- TABEL -->
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Nama</th>
                    <th>Level</th>
                    <th>Tahun</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $data = mysqli_query($conn, "SELECT studies.*, level.nama as level 
                FROM studies LEFT JOIN level ON studies.idlevel = level.id ORDER BY studies.id DESC");
                while ($d = mysqli_fetch_assoc($data)):
                ?>
                <tr>
                    <td><?= htmlspecialchars($d['nama']) ?></td>
                    <td><?= htmlspecialchars($d['level'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($d['tahun_lulus']) ?></td>
                    <td>
                        <?php 
                        if(!empty($d['foto_sekolah']) && file_exists("../assets/images/".$d['foto_sekolah'])): 
                        ?>
                            <img src="../assets/images/<?= $d['foto_sekolah'] ?>" width="50" height="50" style="object-fit: cover; border-radius: 8px;">
                        <?php else: ?>
                            <span class="text-muted">Tidak ada foto</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="?page=studies&edit=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="?page=studies&hapus=<?= $d['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>