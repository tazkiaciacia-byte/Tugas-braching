<?php
session_start();

// Fungsi untuk konversi nilai ke huruf & bobot
function konversiNilai($angka)
{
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
  <title>Konversi Nilai Mahasiswa</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #aadcf3ff;
      padding: 30px;
    }

    h2 {
      text-align: center;
      color: #333;
    }

    form {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      width: 350px;
      margin: 0 auto 30px auto;
    }

    input[type="text"],
    input[type="number"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    input[type="submit"] {
      background: #4CAF50;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 5px;
      cursor: pointer;
      width: 100%;
    }

    input[type="submit"]:hover {
      background: #45a049;
    }

    table {
      border-collapse: collapse;
      width: 80%;
      background: #fff;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      margin: 0 auto;
    }

    th,
    td {
      border: 1px solid #333;
      text-align: center;
      padding: 10px;
    }

    th {
      background-color: #e2e2e2;
    }

    caption {
      caption-side: top;
      font-weight: bold;
      font-size: 1.2em;
      padding: 10px;
    }
  </style>
</head>

<body>

  <h2>Form Konversi Nilai siswa</h2>

  <form method="post">
    <label>Nama siswa:</label>
    <input type="text" name="nama" required>

    <label>Nilai Angka:</label>
    <input type="number" name="nilai" step="01" required>
    
    <input type="submit" value="Lihat Hasil">
  </form>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST["nama"];
    $nilai = $_POST["nilai"];
    $huruf = "";
    $bobot = 0;

    // Percabangan IF untuk menentukan huruf & bobot
    if ($nilai >= 85 && $nilai <= 100) {
      $huruf = "A (Amat Baik)";
      $bobot = 4.00;
    } elseif ($nilai >= 80) {
      $huruf = "A-";
      $bobot = 3.70;
    } elseif ($nilai >= 75) {
      $huruf = "B+";
      $bobot = 3.30;
    } elseif ($nilai >= 70) {
      $huruf = "B (Baik)";
      $bobot = 3.00;
    } elseif ($nilai >= 65) {
      $huruf = "B-";
      $bobot = 2.70;
    } elseif ($nilai >= 60) {
      $huruf = "C+";
      $bobot = 2.30;
    } elseif ($nilai >= 55) {
      $huruf = "C (Cukup)";
      $bobot = 2.00;
    } elseif ($nilai >= 40) {
      $huruf = "D (Kurang)";
      $bobot = 1.00;
    } else {
      $huruf = "E (Gagal)";
      $bobot = 0.00;
    }

    // Menampilkan hasil
    echo "<table>
            <caption>Hasil Konversi Nilai</caption>
            <tr><th>Nama</th><th>Nilai Angka</th><th>Bobot</th><th>Huruf</th></tr>
            <tr><td>$nama</td><td>$nilai</td><td>$bobot</td><td>$huruf</td></tr>
          </table><br>";
  }
  // Tutup tag PHP sebelum melanjutkan ke HTML
  ?>

</body>

</html>