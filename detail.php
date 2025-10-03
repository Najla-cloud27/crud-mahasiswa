<?php
require_once 'koneksi.php';

if (!isset($_GET['id'])) {
    echo "ID mahasiswa tidak ditemukan.";
    exit;
}

$id = intval($_GET['id']);

// Ambil data user dan kelas
$query = "SELECT 
            user.id AS user_id, user.nama, user.email, user.jenis_kelamin, user.jurusan,
            kelas.id AS kelas_id, kelas.kelas, kelas.jadwal, kelas.nilai
          FROM user
          LEFT JOIN kelas ON user.id = kelas.user_id
          WHERE user.id = $id
          LIMIT 1";
$result = mysqli_query($koneksi, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "Data tidak ditemukan.";
    exit;
}

$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Detail Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
        }

        .detail-container {
            background: white;
            padding: 0;
            border-radius: 20px 20px 20px 20px;
            box-shadow: 0 0 10px #ccc;
            width: 420px;
            margin: 40px auto;
            position: relative;
        }

        .header {
            background: #39b54a;
            color: white;
            padding: 24px 0 16px 0;
            border-radius: 20px 20px 0 0;
            text-align: center;
            font-size: 1.6em;
            font-weight: bold;
        }

        table {
            width: 90%;
            margin: 24px auto 0 auto;
            border-collapse: collapse;
        }

        td {
            padding: 8px 4px;
            font-size: 1em;
        }

        .label {
            font-weight: bold;
            width: 40%;
        }

        .divider {
            border-top: 1px solid #ddd;
            margin: 12px 0;
        }

        .btn-kembali {
            display: inline-block;
            background: #39b54a;
            color: white;
            padding: 8px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            position: absolute;
            right: 24px;
            bottom: 24px;
            box-shadow: 0 2px 6px #ccc;
            border: none;
            text-align: center;
        }

        .btn-kembali:hover {
            background: #2e8b3d;
        }
    </style>
</head>

<body>
    <div class="detail-container">
        <div class="header">Detail Mahasiswa</div>
        <table>
            <tr>
                <td class="label">ID User:</td>
                <td><?php echo htmlspecialchars($data['user_id']); ?></td>
            </tr>
            <tr>
                <td class="label">Nama:</td>
                <td><?php echo htmlspecialchars($data['nama']); ?></td>
            </tr>
            <tr>
                <td class="label">Email:</td>
                <td><?php echo htmlspecialchars($data['email']); ?></td>
            </tr>
            <tr>
                <td class="label">Jenis Kelamin:</td>
                <td><?php echo htmlspecialchars($data['jenis_kelamin']); ?></td>
            </tr>
            <tr>
                <td class="label">Jurusan:</td>
                <td><?php echo htmlspecialchars($data['jurusan']); ?></td>
            </tr>
        </table>
        <div class="divider"></div>
        <table>
            <tr>
                <td class="label">ID Kelas:</td>
                <td><?php echo isset($data['kelas_id']) && $data['kelas_id'] ? htmlspecialchars($data['kelas_id']) : '-'; ?>
                </td>
            </tr>
            <tr>
                <td class="label">Kelas:</td>
                <td><?php echo isset($data['kelas']) && $data['kelas'] ? htmlspecialchars($data['kelas']) : '-'; ?></td>
            </tr>
            <tr>
                <td class="label">Jadwal:</td>
                <td><?php echo isset($data['jadwal']) && $data['jadwal'] ? htmlspecialchars($data['jadwal']) : '-'; ?>
                </td>
            </tr>
            <tr>
                <td class="label">Nilai:</td>
                <td><?php echo isset($data['nilai']) && $data['nilai'] ? htmlspecialchars($data['nilai']) : '-'; ?></td>
            </tr>
        </table>
        <a href="read.php" class="btn-kembali">Kembali</a>
    </div>
</body>

</html>