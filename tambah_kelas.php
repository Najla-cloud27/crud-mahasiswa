<?php
require_once "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Data Kelas Mahasiswa</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f9;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .form-container {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        width: 400px;
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
    }

    select,
    input[type="text"],
    input[type="number"],
    button {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #aaa;
        border-radius: 5px;
    }

    button {
        background: purple;
        color: white;
        border: none;
        cursor: pointer;
    }

    button:hover {
        background: darkviolet;
    }
    </style>
</head>

<body>
    <div class="form-container">
        <h2>Form Data Kelas Mahasiswa</h2>
        <form action="createkelas.php" method="post">

            <!-- Dropdown Mahasiswa -->
            <label for="user_id">Pilih Mahasiswa</label>
            <select name="user_id" required>
                <option value="" disabled selected>-- Pilih Mahasiswa --</option>
                <?php
                $result = mysqli_query($koneksi, "SELECT id, nama FROM user");
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<option value='" . $row['id'] . "'>" . $row['nama'] . "</option>";
                }
                ?>
            </select>

            <!-- Input Kelas -->
            <label for="kelas">Masukkan Kelas</label>
            <input type="text" name="kelas" placeholder="Contoh: A, B, C" required>

            <!-- Dropdown Jadwal -->
            <label for="jadwal">Pilih Jadwal Kelas Mahasiswa</label>
            <select name="jadwal" required>
                <option value="" disabled selected>-- Pilih Jadwal Kelas --</option>
                <option value="pagi">Pagi</option>
                <option value="siang">Siang</option>
                <option value="malam">Malam</option>
                <!-- bisa disesuaikan dengan tabel jadwal -->
            </select>

            <!-- Input Nilai -->
            <label for=" nilai">Masukkan Nilai Mahasiswa</label>
            <input type="number" name="nilai" placeholder="0 - 100" required>

            <!-- Tombol -->
            <button type="submit">Simpan Data</button>
        </form>
    </div>
</body>

</html>