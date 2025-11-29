<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <title>Tugas branching</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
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
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 300px;
      margin: 0 auto 30px auto;
    }
    input[type="number"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    input[type="submit"] {
      background: #4574a0ff;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 5px;
      cursor: pointer;
    }
    input[type="submit"]:hover {
      background: #4574a0ff;
    }
    table {
      border-collapse: collapse;
      width: 80%;
      background: #fff;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin: 0 auto;
    }
    th, td {
      border: 1px solid #333;
      text-align: center;
      padding: 10px;
    }
    th {
      background-color: #4574a0ff;
    }
    caption {
      caption-side: top;
      font-weight: bold;
      font-size: 1.3em;
      padding: 10px;
    }
  </style>
</head>
<body>
  <table>
    <caption>Tabel Panduan Nilai</caption>
    <thead>
      <tr>
        <th>ANGKA</th>
        <th>BOBOT</th>
        <th>HURUF</th>
      </tr>
    </thead>
    <tbody>
      <tr><td>85,00 - 100,00</td><td>4,00</td><td>A (Amat Baik)</td></tr>
      <tr><td>80,00 - 84,99</td><td>3,70</td><td>A-</td></tr>
      <tr><td>75,00 - 79,99</td><td>3,30</td><td>B+</td></tr>
      <tr><td>70,00 - 74,99</td><td>3,00</td><td>B (Baik)</td></tr>
      <tr><td>65,00 - 69,99</td><td>2,70</td><td>B-</td></tr>
      <tr><td>60,00 - 64,99</td><td>2,30</td><td>C+</td></tr>
      <tr><td>55,00 - 59,99</td><td>2,00</td><td>C (Cukup)</td></tr>
      <tr><td>40,00 - 54,99</td><td>1,00</td><td>D (Kurang)</td></tr>
      <tr><td>0,00 - 39,99</td><td>0,00</td><td>E (Gagal)</td></tr>
    </tbody>
  </table>

</body>
</html>