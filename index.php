<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Latihan PHP Acara 7</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(to right, #f0f8ff, #e6f7ff);
        color: #333;
        margin: 40px;
    }
    h1 {
        color: #0066cc;
        text-align: center;
        text-shadow: 1px 1px 2px #aac;
    }
    .section {
        background: #fff;
        border-left: 6px solid #0066cc;
        border-radius: 10px;
        padding: 20px;
        margin: 20px 0;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
    .section h2 {
        color: #004d99;
        margin-top: 0;
    }
    .output {
        background: #f9f9f9;
        border-radius: 8px;
        padding: 10px 15px;
        font-family: monospace;
        color: #222;
        margin-top: 10px;
    }
</style>
</head>
<body>

<h1>✨ Latihan PHP Dasar ✨</h1>

<div class="section">
<h2>1. String dan Variabel</h2>
<div class="output">
<?php
echo "Selamat Datang<br>";

$txt = "Choi Hyunwook";
echo "I love " . $txt . "!<br>";

$kata = "Ini Tes"; 
$angka = 88;
echo $kata . " " . $angka . "<br>";

// Operator penggabungan string
$teks = "Hallo semuanya!"; 
$teks2 = "Nama saya Queensa NIU 542335"; 
echo $teks . " " . $teks2 . "<br>";

// Mengetahui panjang string
echo "Panjang string dari kalimat 'Hallo semuanya!': " . strlen("Hallo semuanya!") . "<br>"; 

// Mencari karakter di dalam string
echo "Posisi kata 'semua': " . strpos("Hallo semuanya!", "semua") . "<br>"; 
?>
</div>
</div>

<div class="section">
<h2>2. Array</h2>
<div class="output">
<?php
// Array numerik
$nama = ["Joko", "Parto", "Jono"];
echo $nama[1]." dan ".$nama[2]." adalah tetangga Pak ".$nama[0]."<br>";

// Array asosiatif
$umur = ["Joko" => 33, "Parto" => 35, "Jono" => 29];
echo "Pak Joko berumur {$umur['Joko']} tahun, Pak Parto berumur {$umur['Parto']} tahun, dan Pak Jono berumur {$umur['Jono']} tahun.<br>";

// Array multidimensi
$keluarga = [
    "Joko" => ["Jojon", "Joni", "Joana"],
    "Parto" => ["Parmi"],
    "Warto" => ["Warman", "Warno", "Warmin"]
];
echo $keluarga["Joko"][2] . " adalah anggota keluarga Joko.<br>";
?>
</div>
</div>

<div class="section">
<h2>3. Pemilihan Kondisi</h2>
<div class="output">
<?php
// if..else
$d = date("D");
if ($d == "Sat")
    echo "Selamat berakhir pekan!<br>";
else
    echo "Semoga hari anda menyenangkan!<br>";

// elseif
if ($d == "Sat")
    echo "Selamat berakhir pekan!<br>";
elseif ($d == "Sun")
    echo "Semoga hari Minggu anda menyenangkan!<br>";
else
    echo "Semoga hari anda menyenangkan!<br>";
?>
</div>
</div>

<div class="section">
<h2>4. Switch</h2>
<div class="output">
<?php
// switch
$x = 2;
switch ($x) {
    case 1: echo "Angka 1<br>"; break;
    case 2: echo "Angka 2<br>"; break;
    case 3: echo "Angka 3<br>"; break;
    default: echo "Bukan angka antara 1 sampai 3<br>"; 
}
?>
</div>
</div>

<div class="section">
<h2>5. Perulangan</h2>
<div class="output">
<?php
// while
$i = 1;
while ($i <= 5) {
    echo "Angka " . $i . "<br>";
    $i++;
}

$i=0; 
do 
{ 
$i++; 
echo "Angka " . $i . "<br />"; 
} 
while ($i<5); 

for ($i=1; $i<=5; $i++) 
{ 
echo "Hello Queensa!<br />"; 
} 
$arr=array("satu", "dua", "tiga");
foreach ($arr as $nilai) 
{ 
echo "Nilai: " . $nilai . "<br>";
}
?>
</div>
</div>

<div class="section">
<h2>6. Function</h2>
<div class="output">
    <body> 
<?php 
function tulisNama() 
{ 
echo "Merapi"; 
} 
tulisNama(); 
?> 
</div>
</div>



<div class="section">
<h2>7. Input Nama dan Umur</h2>
<div class="output">
    <?php 
echo "<a href=vars.php?nama=Merapi&alamat=Sleman>Gunung</a>"; 
?> 
<form action="welcome.php" method="post"> 
Nama: <input type="text" name="nama" /> 
Umur: <input type="text" name="umur" /> 
<input type="submit" value="Kirim"/> 
</form> 
</div>
</div>
</body> 
</html>
