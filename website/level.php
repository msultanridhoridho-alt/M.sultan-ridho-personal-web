<?php
require_once 'auth.php';
require_once 'db.php';
requireLogin(); // Poin 6: Harus login

// Logika Simpan Data
if (isset($_POST['add'])) {
    $nama = $_POST['nama'];
    $conn->query("INSERT INTO level (nama) VALUES ('$nama')");
}

// Logika Hapus Data
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM level WHERE id=$id");
}

$levels = $conn->query("SELECT * FROM level");
?>

<div class="page-content">
    <h3>Data Level Pendidikan</h3>
    <form method="POST" class="row g-2 mb-4">
        <div class="col-auto">
            <input type="text" name="nama" class="form-control" placeholder="Nama Level (Misal: SD)" required>
        </div>
        <div class="col-auto">
            <button type="submit" name="add" class="btn btn-primary">Tambah</button>
        </div>
    </form>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Level</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $levels->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nama'] ?></td>
                <td>
                    <a href="index.php?page=level&delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>