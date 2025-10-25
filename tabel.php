<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Kecamatan di Sleman</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(to right, #f0f8ff, #e6f7ff);
        margin: 40px;
        color: #333;
    }

    h1 {
        text-align: center;
        color: #0066cc;
        text-shadow: 1px 1px 2px #aac;
    }

    table {
        width: 50%;
        border-collapse: collapse;
        margin: 40px auto;
        background-color: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    caption {
        caption-side: top;
        font-size: 22px;
        font-weight: bold;
        margin-bottom: 15px;
        color: #004085;
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
    }

    th {
        background-color: #007bff;
        color: white;
        text-align: center;
        letter-spacing: 0.5px;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tr:hover {
        background-color: #e0f0ff;
        transition: 0.2s;
    }

    td:first-child {
        text-align: center;
        font-weight: bold;
        color: #004085;
    }

    footer {
        text-align: center;
        color: #777;
        margin-top: 40px;
        font-size: 14px;
    }
</style>
</head>
<body>

<h1>🗺️ Daftar Kecamatan di Sleman, Yogyakarta</h1>

<?php
// Data kecamatan di Sleman
$kecamatan = [
    "Berbah",
    "Cangkringan",
    "Depok",
    "Gamping",
    "Godean",
    "Kalasan",
    "Minggir",
    "Mlati",
    "Moyudan",
    "Ngaglik",
    "Ngemplak",
    "Pakem",
    "Prambanan",
    "Seyegan",
    "Sleman",
    "Tempel",
    "Turi"
];

// Cetak tabel
echo "<table>";
echo "<caption>📋 Kecamatan di Kabupaten Sleman</caption>";
echo "<tr><th>No</th><th>Nama Kecamatan</th></tr>";

// Tampilkan data dengan nomor urut
$no = 1;
foreach ($kecamatan as $nama) {
    echo "<tr>";
    echo "<td>$no</td>";
    echo "<td>$nama</td>";
    echo "</tr>";
    $no++;
}

echo "</table>";
?>

<footer>
    &copy; <?php echo date("Y"); ?> | Data Kecamatan Sleman | Dibuat dengan 💙 oleh Queensa
</footer>

</body>
</html>
