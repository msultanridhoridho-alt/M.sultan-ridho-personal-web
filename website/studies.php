<?php
// requireLogin() sudah dipanggil di index atau auth, pastikan koneksi aman
require_once 'db.php';

$folder = "uploads/";

// --- LOGIKA HAPUS DATA ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $cek = $conn->query("SELECT foto_sekolah FROM studies WHERE id = '$id'");
    $data = $cek->fetch_assoc();
    if ($data['foto_sekolah'] != 'default.jpg' && file_exists($folder . $data['foto_sekolah'])) {
        unlink($folder . $data['foto_sekolah']);
    }
    $conn->query("DELETE FROM studies WHERE id = '$id'");
    header("Location: index.php?page=studies"); // Redirect kembali ke route studies
    exit;
}

// --- LOGIKA EDIT DATA ---
if (isset($_POST['edit_study'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $idlevel = $_POST['idlevel'];
    $thn = $_POST['tahun_lulus'];
    $ket = $_POST['keterangan'];
    
    if ($_FILES['foto']['name']) {
        $foto_baru = time() . "_" . $_FILES['foto']['name'];
        if(move_uploaded_file($_FILES['foto']['tmp_name'], $folder . $foto_baru)) {
            $old = $conn->query("SELECT foto_sekolah FROM studies WHERE id = '$id'")->fetch_assoc();
            if ($old['foto_sekolah'] != 'default.jpg' && file_exists($folder . $old['foto_sekolah'])) {
                unlink($folder . $old['foto_sekolah']);
            }
            $conn->query("UPDATE studies SET foto_sekolah='$foto_baru' WHERE id='$id'");
        }
    }
    $conn->query("UPDATE studies SET nama='$nama', idlevel='$idlevel', keterangan='$ket', tahun_lulus='$thn' WHERE id='$id'");
    header("Location: index.php?page=studies");
    exit;
}

// --- LOGIKA TAMBAH DATA ---
if (isset($_POST['add_study'])) {
    $nama = $_POST['nama'];
    $idlevel = $_POST['idlevel'];
    $thn = $_POST['tahun_lulus'];
    $ket = $_POST['keterangan'];
    $foto_name = $_FILES['foto']['name'];
    $foto_baru = "default.jpg";
    
    if($foto_name) {
        $foto_baru = time() . "_" . $foto_name;
        move_uploaded_file($_FILES['foto']['tmp_name'], $folder . $foto_baru);
    }
    $conn->query("INSERT INTO studies (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) VALUES ('$nama', '$idlevel', '$ket', '$thn', '$foto_baru')");
    header("Location: index.php?page=studies");
    exit;
}

// Ambil Data
$result = $conn->query("SELECT studies.*, level.nama as nama_level FROM studies LEFT JOIN level ON studies.idlevel = level.id");
$levels_res = $conn->query("SELECT * FROM level");
$levels_data = [];
while($lv = $levels_res->fetch_assoc()) { $levels_data[] = $lv; }
?>

<div class="page-content">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3><i class="bi bi-mortarboard"></i> Riwayat Studi</h3>
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#formTambah">
            + Tambah Data
        </button>
    </div>

    <div class="collapse mb-4" id="formTambah">
        <div class="card card-body shadow-sm">
            <form method="POST" enctype="multipart/form-data">
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="small fw-bold">Nama Sekolah</label>
                        <input type="text" name="nama" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-3">
                        <label class="small fw-bold">Level</label>
                        <select name="idlevel" class="form-select form-select-sm">
                            <?php foreach($levels_data as $lv) echo "<option value='{$lv['id']}'>{$lv['nama']}</option>"; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="small fw-bold">Tahun Lulus</label>
                        <input type="number" name="tahun_lulus" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-8 mt-2">
                        <label class="small fw-bold">Keterangan</label>
                        <textarea name="keterangan" class="form-control form-control-sm" rows="2"></textarea>
                    </div>
                    <div class="col-md-4 mt-2">
                        <label class="small fw-bold">Foto Sekolah</label>
                        <input type="file" name="foto" class="form-control form-control-sm">
                    </div>
                    <div class="col-12 mt-3 text-end">
                        <button type="submit" name="add_study" class="btn btn-success btn-sm">Simpan Data</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Foto</th>
                    <th>Sekolah</th>
                    <th>Level</th>
                    <th>Tahun</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <img src="uploads/<?= $row['foto_sekolah'] ?>" class="rounded shadow-sm" style="width: 50px; height: 50px; object-fit: cover;">
                    </td>
                    <td><strong><?= $row['nama'] ?></strong><br><small class="text-muted"><?= substr($row['keterangan'], 0, 30) ?>...</small></td>
                    <td><span class="badge bg-primary"><?= $row['nama_level'] ?></span></td>
                    <td><?= $row['tahun_lulus'] ?></td>
                    <td class="text-center">
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#edit<?= $row['id'] ?>">Edit</button>
                        <a href="index.php?page=studies&delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">Hapus</a>
                    </td>
                </tr>

                <div class="modal fade" id="edit<?= $row['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="modal-header">
                                    <h5 class="modal-title">Update Data</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <div class="mb-3">
                                        <label>Nama Sekolah</label>
                                        <input type="text" name="nama" class="form-control" value="<?= $row['nama'] ?>" required>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col">
                                            <label>Level</label>
                                            <select name="idlevel" class="form-select">
                                                <?php foreach($levels_data as $lv): ?>
                                                    <option value="<?= $lv['id'] ?>" <?= ($lv['id'] == $row['idlevel']) ? 'selected' : '' ?>><?= $lv['nama'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col">
                                            <label>Tahun Lulus</label>
                                            <input type="number" name="tahun_lulus" class="form-control" value="<?= $row['tahun_lulus'] ?>">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label>Keterangan</label>
                                        <textarea name="keterangan" class="form-control"><?= $row['keterangan'] ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label>Ganti Foto</label>
                                        <input type="file" name="foto" class="form-control">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" name="edit_study" class="btn btn-primary btn-sm">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>