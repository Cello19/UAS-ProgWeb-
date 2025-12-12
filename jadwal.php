<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kuliah</title>

    <!-- Bootstrap v5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
</head>

<body>
    <?php
    $conn = new mysqli("localhost", "root", "", "siamu");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    ?>

    <div class="container mt-4">
        <h3 class="text-center mb-4">Jadwal Kuliah Semester Gasal 2025/2026</h3>

        <div class="table-responsive">
            <table id="jadwalTable" class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Dosen</th>
                        <th>Ruangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $jadwal = mysqli_query($conn, "SELECT * FROM view_jadwal");
                    while ($brs = $jadwal->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>{$brs['hari']}</td>";
                        echo "<td>{$brs['waktu']}</td>";
                        echo "<td>{$brs['nama_mk']}</td>";
                        echo "<td class='text-center'>{$brs['sks']}</td>";
                        echo "<td>{$brs['nama']}</td>";
                        echo "<td>{$brs['nama_ruang']}</td>";
                        echo "<td class='text-center'>
                                <a href='edit_jadwal.php?id_jadwal={$brs['id_jadwal']}' 
                                   class='btn btn-sm btn-warning me-1'>Edit</a>
                                <a href='hapus_jadwal.php?id_jadwal={$brs['id_jadwal']}' 
                                   class='btn btn-sm btn-danger'
                                   onclick=\"return confirm('Yakin ingin menghapus jadwal ini?')\">
                                   Hapus</a>
                              </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- jQuery (WAJIB untuk DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap v5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <!-- Inisialisasi DataTables (Zero Configuration) -->
    <script>
        $(document).ready(function() {
            $('#jadwalTable').DataTable();
        });
    </script>

</body>

</html>