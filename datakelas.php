<?php
require_once 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelas</title>
    <style>
    th,
    td {
        padding: 12px 15px;
        border: 1px solid #ddd;
        text-align: center;
    }

    th {
        background-color: dodgerblue;
        color: white;
    }
    </style>
</head>

<body>
    <h1 style="text-align: center; font-family: 'Times New Roman', Times, serif;">DATA KELAS MAHASISWA</h1>

    <table border="1" style="margin-left: auto; margin-right: auto; border-collapse: collapse;">
        <tr>
            <th colspan=" 7" style="text-align: right; background-color: bisque; font-family: sans-serif;">
                <a href="read.php">Data Mahasiswa | </a>
                <a href="tambah_kelas.php">Tambahkan Data Kelas dan Nilai</a>
            </th>
        </tr>

        <tr style="background-color: deepskyblue; font-weight: 600; font-family: 'Times New Roman', Times, serif;">
            <th width="5%">No.</th>
            <th>Nama Lengkap</th>
            <th>Jurusan</th>
            <th>Kelas</th>
            <th>Jadwal</th>
            <th>Nilai</th>
            <th>Grade</th>
        </tr>

        <?php
        $data = mysqli_query($koneksi, "SELECT user.id, user.nama, user.jurusan, kelas.kelas, kelas.jadwal, kelas.nilai 
        FROM user INNER JOIN kelas ON user.id = kelas.user_id");
        if (!$data) {
            echo "<tr><td colspan='7'>Query error: " . mysqli_error($koneksi) . "</td></tr>";
        } else {
            $no = 1;
            while ($row = mysqli_fetch_assoc($data)) {
                // Hitung grade
                if ($row['nilai'] >= 85) {
                    $grade = "A";
                } elseif ($row['nilai'] >= 70) {
                    $grade = "B";
                } elseif ($row['nilai'] >= 60) {
                    $grade = "C";
                } else {
                    $grade = "D";
                }
                ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo isset($row['nama']) ? $row['nama'] : '-'; ?></td>
            <td><?php echo isset($row['jurusan']) ? $row['jurusan'] : '-'; ?></td>
            <td><?php echo isset($row['kelas']) ? ucfirst($row['kelas']) : '-'; ?></td>
            <td><?php echo isset($row['jadwal']) ? $row['jadwal'] : '-'; ?></td>
            <td><?php echo isset($row['nilai']) ? $row['nilai'] : '-'; ?></td>
            <td><?php echo $grade; ?></td>
        </tr>
        <?php
            }
        }
        ?>
    </table>
</body>

</html>