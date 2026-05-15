<?php
include "dataset/database.php";

// 1. Logika Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $cek = $db->query("SELECT foto_sekolah FROM studies WHERE id=$id")->fetch_assoc();
    if($cek['foto_sekolah'] != "noimage.png" && file_exists("img/" . $cek['foto_sekolah'])) {
        unlink("img/" . $cek['foto_sekolah']);
    }
    $db->query("DELETE FROM studies WHERE id=$id");
    echo "<script>alert('Data Berhasil Dihapus!'); window.location='dashboard.php?hal=studies';</script>";
    exit;
}

// 2. Logika Update Data (EDIT)
if (isset($_POST['update_study'])) {
    $id = $_POST['id_study'];
    $nama = $_POST['nama_sekolah'];
    $idlevel = $_POST['idlevel'];
    $tahun = $_POST['tahun_lulus'];
    $ket = $_POST['keterangan'];
    $foto_lama = $_POST['foto_lama'];

    if (!empty($_FILES['foto']['name'])) {
        $foto = $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "img/" . $foto);
    } else {
        $foto = $foto_lama; 
    }

    $sql = "UPDATE studies SET nama='$nama', idlevel='$idlevel', keterangan='$ket', 
            tahun_lulus='$tahun', foto_sekolah='$foto' WHERE id=$id";
    
    if ($db->query($sql)) {
        echo "<script>alert('Data Berhasil Diupdate!'); window.location='dashboard.php?hal=studies';</script>";
        exit;
    }
}

// 3. Logika Simpan Data (TAMBAH)
if (isset($_POST['save_study'])) {
    $nama = mysqli_real_escape_string($db, $_POST['nama_sekolah']);
    $idlevel = mysqli_real_escape_string($db, $_POST['idlevel']);
    $tahun = mysqli_real_escape_string($db, $_POST['tahun_lulus']);
    $ket = mysqli_real_escape_string($db, $_POST['keterangan']);
    
    // Logika Foto
    if (!empty($_FILES['foto']['name'])) {
        $foto = $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "img/" . $foto);
    } else {
        $foto = "noimage.png"; 
    }

    $sql = "INSERT INTO studies (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) 
            VALUES ('$nama', '$idlevel', '$ket', '$tahun', '$foto')";
            
    if ($db->query($sql)) {
        echo "<script>alert('Data Berhasil Ditambah!'); window.location='dashboard.php?hal=studies';</script>";
        exit;
    } else {
        echo "Error: " . $db->error;
    }
}
?>

<div class="container-fluid">
    <?php if (isset($_GET['detail'])) : 
        $id_det = $_GET['detail'];
        $det = $db->query("SELECT s.*, l.nama as nama_level FROM studies s 
                           JOIN level l ON s.idlevel = l.id WHERE s.id=$id_det")->fetch_assoc();
    ?>
        <div class="card mb-4 shadow-sm border-primary">
            <div class="row g-0">
                <div class="col-md-3">
                    <img src="img/<?= $det['foto_sekolah'] ?>" class="img-fluid rounded-start" style="height: 200px; width: 100%; object-fit: cover;">
                </div>
                <div class="col-md-9">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="card-title text-primary"><?= $det['nama'] ?></h4>
                            <a href="dashboard.php?hal=studies" class="btn-close"></a>
                        </div>
                        <h6 class="badge bg-info text-dark"><?= $det['nama_level'] ?></h6>
                        <p class="card-text mt-2"><strong>Tahun Lulus:</strong> <?= $det['tahun_lulus'] ?></p>
                        <p class="card-text text-muted"><?= $det['keterangan'] ?></p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Academic Studies</h3>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahStudi">
            <i class="bi bi-plus-lg"></i> Add School
        </button>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0 text-center">
                <thead class="table-dark">
                    <tr>
                        <th>NO</th>
                        <th>LEVEL</th>
                        <th>SCHOOL NAME</th>
                        <th>GRADUATION</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $res = $db->query("SELECT s.*, l.nama as jenjang FROM studies s 
                                      JOIN level l ON s.idlevel = l.id ORDER BY s.id DESC");
                    while ($row = $res->fetch_assoc()) : ?>
                        <tr class="align-middle">
                            <td><?= $no++ ?></td>
                            <td><span class="badge bg-danger"><?= $row['jenjang'] ?></span></td>
                            <td class="text-start"><?= $row['nama'] ?></td>
                            <td><?= $row['tahun_lulus'] ?></td>
                            <td>
                                <a href="dashboard.php?hal=studies&detail=<?= $row['id'] ?>" class="btn btn-info btn-sm text-white">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <button type="button" class="btn btn-warning btn-sm text-white" 
                                        data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id'] ?>">
                                    <i class="bi bi-pencil-square"></i>                              
                                </button>

                                <a href="dashboard.php?hal=studies&hapus=<?= $row['id'] ?>" 
                                   class="btn btn-danger btn-sm" onclick="return confirm('Delete data?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalEdit<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content text-start">
                              <div class="modal-header"><h5>Edit Data: <?= $row['nama'] ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                              <form action="" method="POST" enctype="multipart/form-data">
                                  <input type="hidden" name="id_study" value="<?= $row['id'] ?>">
                                  <input type="hidden" name="foto_lama" value="<?= $row['foto_sekolah'] ?>">
                                  <div class="modal-body">
                                    <div class="mb-3">
                                        <label>Level</label>
                                        <select name="idlevel" class="form-select" required>
                                            <?php
                                            $lv_edit = $db->query("SELECT * FROM level");
                                            while($le = $lv_edit->fetch_assoc()) {
                                                $selected = ($le['id'] == $row['idlevel']) ? 'selected' : '';
                                                echo "<option value='".$le['id']."' $selected>".$le['nama']."</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="mb-3"><label>School Name</label><input type="text" name="nama_sekolah" class="form-control" value="<?= $row['nama'] ?>" required></div>
                                    <div class="mb-3"><label>Graduation Year</label><input type="number" name="tahun_lulus" class="form-control" value="<?= $row['tahun_lulus'] ?>" required></div>
                                    <div class="mb-3"><label>Description</label><textarea name="keterangan" class="form-control"><?= $row['keterangan'] ?></textarea></div>
                                    <div class="mb-3">
                                        <label>Change Photo (Optional)</label>
                                        <input type="file" name="foto" class="form-control">
                                        <small class="text-muted italic">Old: <?= $row['foto_sekolah'] ?></small>
                                    </div>
                                  </div>
                                  <div class="modal-footer"><button type="submit" name="update_study" class="btn btn-primary">Update Data</button></div>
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

<div class="modal fade" id="modalTambahStudi" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content text-start">
      <div class="modal-header"><h5>Add School History</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <form action="" method="POST" enctype="multipart/form-data">
          <div class="modal-body">
            <div class="mb-3">
                <label>Level</label>
                <select name="idlevel" class="form-select" required>
                    <option value="">-- Select Level --</option>
                    <?php
                    $lv = $db->query("SELECT * FROM level");
                    while($l = $lv->fetch_assoc()) echo "<option value='".$l['id']."'>".$l['nama']."</option>";
                    ?>
                </select>
            </div>
            <div class="mb-3"><label>School Name</label><input type="text" name="nama_sekolah" class="form-control" required></div>
            <div class="mb-3"><label>Graduation Year</label><input type="number" name="tahun_lulus" class="form-control" required></div>
            <div class="mb-3"><label>Description</label><textarea name="keterangan" class="form-control"></textarea></div>
            <div class="mb-3"><label>Photo (Optional)</label><input type="file" name="foto" class="form-control"></div>
          </div>
          <div class="modal-footer"><button type="submit" name="save_study" class="btn btn-primary">Save Data</button></div>
      </form>
    </div>
  </div>
</div>