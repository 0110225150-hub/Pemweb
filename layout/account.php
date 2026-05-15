<?php 
// Pastikan koneksi database tersedia
include "dataset/database.php"; 

// Pastikan session sudah jalan untuk ambil user_id
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
    <div class="card p-4 shadow-sm">
        <h3 class="mb-3">Add Academic Data</h3>
        <form action="index.php?hal=proses_account" method="POST">
            <div class="mb-3">
                <label class="form-label">School Name</label>
                <input type="text" name="school_name" class="form-control" placeholder="Example: SMA Negeri 1" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Academic Level</label>
                <input type="text" name="academic_level" class="form-control" placeholder="Elementary/Middle/High School/College" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Graduation Year</label>
                <input type="number" name="graduation_year" class="form-control" placeholder="2024" required>
            </div>
            <button type="submit" name="save_academic" class="btn btn-secondary w-100">Save Data</button>
        </form>
    </div>

    <div class="card mt-4 p-3">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Sekolah</th>
                    <th>Jenjang</th>
                    <th>Tahun</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                // Ambil ID dari session login
                $u_id = $_SESSION['user_id'] ?? 0; 
                $sql = "SELECT * FROM academic_data WHERE user_id = '$u_id'";
                $result = $db->query($sql);

                if($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['school_name'] ?></td>
                            <td><?= $row['academic_level'] ?></td>
                            <td><?= $row['graduation_year'] ?></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-warning">Edit</a>
                            </td>
                        </tr>
                    <?php endwhile; 
                } else {
                    echo "<tr><td colspan='4' class='text-center'>Belum ada data.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>