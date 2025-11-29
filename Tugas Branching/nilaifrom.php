<?php
session_start();

// Fungsi untuk konversi nilai ke huruf & bobot
function konversiNilai($angka) {
    if ($angka >= 85 && $angka <= 100) return ["A (Amat Baik)", 4.00];
    elseif ($angka >= 80 && $angka <= 84.99) return ["A-", 3.70];
    elseif ($angka >= 75 && $angka <= 79.99) return ["B+", 3.30];
    elseif ($angka >= 70 && $angka <= 74.99) return ["B (Baik)", 3.00];
    elseif ($angka >= 65 && $angka <= 69.99) return ["B-", 2.70];
    elseif ($angka >= 60 && $angka <= 64.99) return ["C+", 2.30];
    elseif ($angka >= 55 && $angka <= 59.99) return ["C (Cukup)", 2.00];
    elseif ($angka >= 40 && $angka <= 54.99) return ["D (Kurang)", 1.00];
    elseif ($angka >= 0 && $angka <= 39.99) return ["E (Gagal)", 0.00];
    else return ["Tidak Valid", "-"];
}

// Jika form dikirim
if (isset($_POST["submit"])) {
    $nama = htmlspecialchars($_POST["nama"]);
    $nilai = $_POST["nilai"];
    list($huruf, $bobot) = konversiNilai($nilai);

    // Simpan hasil baru ke session
    $_SESSION["hasil_list"][] = [
        "nama" => $nama,
        "nilai" => $nilai,
        "huruf" => $huruf,
        "bobot" => $bobot
    ];
}

// Jika tombol "Hapus Semua" diklik
if (isset($_POST["hapus_all"])) {
    unset($_SESSION["hasil_list"]);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konversi Nilai</title>
    <style>
        body {
            background-color: #b8e4f8ff;
            font-family: Arial, sans-serif;
            text-align: center;
        }
        h2, h3 {
            color: #333;
        }
        form {
            background: #fff;
            width: 40%;
            margin: 20px auto;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0,0,0,0.2);
        }
        input[type=text], input[type=number] {
            width: 90%;
            padding: 8px;
            margin: 10px 0;
            border: 1px solid #999;
            border-radius: 4px;
        }
        input[type=submit], button {
            padding: 8px 16px;
            margin: 5px;
            border: none;
            border-radius: 4px;
            background-color: #a5cbf0ff;
            color: white;
            cursor: pointer;
        }
        input[type=submit]:hover, button:hover {
            background-color:  #a5cbf0ff;
        }
        .hapus-all {
            background-color:  #a5cbf0ff;
        }
        .hapus-all:hover {
            background-color:  #a5cbf0ff;
        }
        table {
            width: 70%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #ffffff;
            box-shadow: 0 0 8px rgba(0,0,0,0.2);
        }
        th, td {
            border: 1px solid #666;
            padding: 12px;
            text-align: center;
        }
        th {
            background-color:  #a5cbf0ff;;
            color: #000000ff;
        }
        tr:nth-child(even) {
            background-color: #a5cbf0ff;
        }
    </style>
</head>
<body>

    <h2>Form Input Nilai siswa</h2>
    <form method="post">
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br>
        <label>Nilai:</label><br>
        <input type="number" name="nilai" step="0.01" min="0" max="100" required><br>
        <input type="submit" name="submit" value="Tambahkan ke Tabel">
    </form>

    <?php if (!empty($_SESSION["hasil_list"])): ?>
        <h3>Hasil Konversi Nilai</h3>
        <table>
            <tr>
                <th>Nama</th>
                <th>Nilai Angka</th>
                <th>Nilai Huruf</th>
                <th>Bobot</th>
            </tr>
            <?php foreach ($_SESSION["hasil_list"] as $row): ?>
                <tr>
                    <td><?= $row["nama"] ?></td>
                    <td><?= $row["nilai"] ?></td>
                    <td><?= $row["huruf"] ?></td>
                    <td><?= $row["bobot"] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <form method="post">
            <button type="submit" name="hapus_all" class="hapus-all">Hapus Semua Data</button>
        </form>
    <?php endif; ?>

</body>
</html>