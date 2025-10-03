<?php
require_once 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM user WHERE id='$id'");
while ($mhs = mysqli_fetch_assoc($data)) {
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Edit Data Mahasiswa</title>
    </head>

    <body>
        <h1>Edit Data Mahasiswa</h1>

        <form action="update.php" method="post">
            <input type="hidden" name="id" value="<?php echo $mhs['id']; ?>">

            <label>Nama Lengkap</label><br>
            <input type="text" name="nama" value="<?php echo $mhs['nama']; ?>" required><br>

            <label>Email</label><br>
            <input type="email" name="email" value="<?php echo $mhs['email']; ?>" required><br>

            <label>Jenis Kelamin</label><br>
            <select name="jenis_kelamin" required>
                <option value="L" <?php if ($mhs['jenis_kelamin'] == "L")
                    echo "selected"; ?>>Laki-laki
                </option>
                <option value="P" <?php if ($mhs['jenis_kelamin'] == "P")
                    echo "selected"; ?>>Perempuan
                </option>
            </select><br>

            <label>Jurusan</label><br>
            <select name="jurusan" required>
                <option value="trpl" <?php if ($mhs['jurusan'] == "trpl")
                    echo "selected"; ?>>TRPL</option>
                <option value="trmg" <?php if ($mhs['jurusan'] == "trmg")
                    echo "selected"; ?>>TRMG</option>
                <option value="trkj" <?php if ($mhs['jurusan'] == "trkj")
                    echo "selected"; ?>>TRKJ</option>
            </select><br><br>

            <button type="submit">Update</button>
        </form>
    </body>

    </html>
    <?php
}
?>