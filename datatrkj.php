<?php
require_once 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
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


    <h1 style="text-align: center; font-family: 'Times New Roman', Times, serif;">PRAKTEK HTML dan PHP</h1>



    <table border="1" style="margin-left: auto; margin-right: auto; border-collapse: collapse;">

        <tr style="background-color: deepskyblue; font-weight: 600; font-family: 'Times New Roman', Times, serif;">

            <th width="5%">No.</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
            <th>Jenis Kelamin</th>
            <th>Jurusan</th>

        </tr>
        <?php
        $data = mysqli_query($koneksi, "SELECT * FROM user where jurusan='trkj'");
        if (!$data) {
            echo "<tr><td colspan='6'>Query error: " . mysqli_error($koneksi) . "</td></tr>";
        } else {
            $no = 1;
            while ($mhs = mysqli_fetch_assoc($data)) {
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo isset($mhs['nama']) ? $mhs['nama'] : '-'; ?></td>
                    <td><?php echo isset($mhs['email']) ? $mhs['email'] : '-'; ?></td>
                    <td><?php echo isset($mhs['jenis_kelamin']) ? $mhs['jenis_kelamin'] : '-'; ?></td>
                    <td><?php echo isset($mhs['jurusan']) ? $mhs['jurusan'] : '-'; ?></td>
                </tr>
                <?php
            }
        }
        ?>
    </table>
</body>

</html>