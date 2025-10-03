<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Mahasiswa</title>

    <style>
        body {
            /* background-color: aqua;
            margin: 20px; */
        }

        h1 {
            text-align: center;
            color: #4b0082;
            margin-bottom: 20px;
        }

        form {
            width: 380px;
            margin: auto;
            padding: 20px;
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 10px;
            box-shadow: 0 0 10px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 10px 0 5px 0;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 15px;
            border: 1.5px solid #4b0082;
            box-sizing: border-box;
            border-radius: 8px;
            font-size: 16px;
            background: #f7f7ff;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus {
            border-color: #1e90ff;
            outline: none;
            background: #eef6ff;
        }

        select {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            border-radius: 5px;
        }

        button {
            width: 100%;
            background-color: blue;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: blue;
            text-decoration: none;
        }
    </style>

</head>

<body>
    <h1>Form Pendaftaran Praktik IT</h1>

    <form action="create.php" method="post">
        <label>Nama Lengkap:</label> <br>
        <input type="text" name="nama" placeholder="WAJIB DI ISI"> <br>

        <label>Email:</label> <br>
        <input type="text" name="email" placeholder="WAJIB DI ISI"> <br>

        <label>Jenis Kelamin:</label> <br>
        <select name="jenis_kelamin" id="">
            <option value="">pilih jenis kelamin:</option>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select> <br> <br>

        <label>jurusan:</label> <br>
        <select name="jurusan" id="">
            <option value="">pilih jurusan:</option>
            <option value="TRPL">TRPL</option>
            <option value="TRMG">TRMG</option>
            <option value="TRKJ">TRKJ</option>
        </select> <br> <br>

        <button type="submit">simpen data</button>
        <a href="readpraktik.php">kembali</a>
    </form>
</body>

</html>