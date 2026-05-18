<?php
// =====================================
// Pengenalan PHP Dasar
// Hypertext Preprocessor
// =====================================

echo "<h1>Belajar PHP Dasar</h1>";

// Pengertian PHP
echo "PHP adalah singkatan dari Hypertext Preprocessor <br>";
echo "PHP digunakan untuk membuat website dinamis <br><br>";

// Variabel
$nama = "Anjani";
$umur = 16;

echo "Nama Saya : $nama <br>";
echo "Umur Saya : $umur Tahun <br><br>";

// Tipe data integer
$angka1 = 10;
$angka2 = 5;

// Operasi aritmatika
$hasil = $angka1 + $angka2;

echo "Hasil Penjumlahan : $hasil <br><br>";

// Boolean
$belajar = true;

if($belajar){
    echo "Saya Sedang Belajar PHP <br><br>";
}else{
    echo "Saya Tidak Belajar PHP <br><br>";
}

// Perulangan
echo "Contoh Perulangan <br>";

for($i = 1; $i <= 5; $i++){
    echo "Perulangan Ke-$i <br>";
}

?>