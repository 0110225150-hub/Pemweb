<?php
include "dataset/database.php";

// 1. Logika Simpan Data
if (isset($_POST['save_level'])) {
    $nama = $_POST['nama_level']; 
    $sql = "INSERT INTO level (nama) VALUES ('$nama')"; 
    if ($db->query($sql)) {
        echo "<script>alert('Berhasil!'); window.location='dashboard.php?hal=level';</script>";
    }
}

// 2. Logika Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $db->query("DELETE FROM level WHERE id=$id");
    echo "<script>window.location='dashboard.php?hal=level';</script>";
}

// 3. Logika Update Data
if (isset($_POST['update_level'])) {
    $id = $_POST['id_level'];
    $nama = $_POST['nama_baru']; 
    $db->query("UPDATE level SET nama='$nama' WHERE id=$id");
    echo "<script>alert('Data Berhasil Diupdate!'); window.location='dashboard.php?hal=level';</script>";
}
?>

<div class="container-fluid">
    <?php if (isset($_GET['detail'])) : 
        $id_det = $_GET['detail'];
        $det_query = $db->query("SELECT * FROM level WHERE id=$id_det");
        $data_det = $det_query->fetch_assoc();
    ?>
        <div class="card border-info mb-4 shadow-sm">
            <div class="card-header bg-info text-white d-flex justify-content-between">
                <strong>Academic Level Detail</strong>
                <a href="dashboard.php?hal=level" class="btn-close btn-close-white"></a>
            </div>
            <div class="card-body">
                <h5 class="card-title">Informasi Tingkat: <?= strtoupper($data_det['nama']) ?></h5>
                <p class="card-text">ID Database: <strong>#<?= $data_det['id'] ?></strong></p>
            </div>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Academic Level</h3>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg"></i> Add
        </button>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="50" class="text-center">NO</th>
                        <th>ACADEMIC LEVEL</th>
                        <th width="250" class="text-center">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $res = $db->query("SELECT * FROM level ORDER BY id DESC");
                    while ($row = $res->fetch_assoc()) : ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= strtoupper($row['nama']) ?></td>
                            <td class="text-center">
                                <a href="dashboard.php?hal=level&detail=<?= $row['id'] ?>" class="btn btn-info btn-sm text-white">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                
                                <button type="button" class="btn btn-warning btn-sm text-white" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEdit<?= $row['id'] ?>">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>

                                <a href="dashboard.php?hal=level&hapus=<?= $row['id'] ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Are you sure want to delete this data?')">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalEdit<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit: <?= $row['nama'] ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="" method="POST">
                                        <input type="hidden" name="id_level" value="<?= $row['id'] ?>">
                                        <div class="modal-body text-start">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Jenjang Baru</label>
                                                <input type="text" name="nama_baru" class="form-control" value="<?= $row['nama'] ?>" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" name="update_level" class="btn btn-primary">Simpan Perubahan</button>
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
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Jenjang Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="" method="POST">
          <div class="modal-body">
            <div class="mb-3">
                <label class="form-label">Nama Jenjang</label>
                <input type="text" name="nama_level" class="form-control" placeholder="Example TK, SD, SMP..." required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" name="save_level" class="btn btn-primary">Simpan Data</button>
          </div>
      </form>
    </div>
  </div>
</div>