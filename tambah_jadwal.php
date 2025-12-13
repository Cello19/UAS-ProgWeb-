<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $conn = new mysqli("localhost", "root", "", "siamu");
    ?>
    <form action="insert_jadwal.php" method="POST" class="container mt-4">
        <table border="1">
            <tr>
                <td colspan="2" align="center">Form Tambah Jadwal Kuliah</td>
            </tr>
            <tr>
                <td>Hari</td>
                <td>
                    <select name="hari" required>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Waktu</td>
                <td>
                    <select name="waktu">
                        <option value="08:00-10:00">08:00-10:00</option>
                        <option value="10:00-12:00">10:00-12:00</option>
                        <option value="13:00-15:00">13:00-15:00</option>
                        <option value="15:00-17:00">15:00-17:00</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Mata Kuliah</td>
                <td>
                    <select name="mata_kuliah">
                        <?php
                        $mata_kuliah = $conn->query("SELECT * FROM mata_kuliah");
                        while ($brs = $mata_kuliah->fetch_assoc())
                            echo "<option value='" . $brs['kode_mk'] . "'>" . $brs["nama_mk"] . "</option>";
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Dosen</td>
                <td>
                    <select name="dosen">
                        <?php
                        $dosen = $conn->query("SELECT * FROM dosen");
                        while ($brs = $dosen->fetch_assoc())
                            echo "<option value= '" . $brs['nik'] . "'>" . $brs['nama'] . "</option>";
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Ruangan</td>
                <td>
                    <select name="ruang">
                        <?php
                        $ruang = $conn->query("SELECT * FROM ruang");
                        while ($brs = $ruang->fetch_assoc())
                            echo "<option value= '" . $brs['kode_ruang'] . "'>" . $brs['nama_ruang'] . "</option>";
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" value="Simpan Jadwal">
                    <input type="reset">
                </td>
            </tr>

        </table>
</body>

</html>