<?php
echo "Nama : Raya Ghaniyya Yuda";
echo "<br />";
echo "NIM : E41240623";
echo "<br />";
echo "Golongan : B";
echo "<br />";
echo "<br />";

echo "Kelipatan 2 dimulai dari 2 : ";
$angka = 2;
for ($i = 1; $i <= 10; $i++) {
    echo $angka . " ";
    $angka += 2;
}
echo "<br />";
echo "<br />";

echo "Kelipatan 2 dikurangi 1 mulai dari 12 : ";
$angka = 12;

for ($i = 1; $i <= 10; $i++) {
    echo $angka . " ";

    if ($i % 2 == 1) {
        $angka += $angka;
    } else {
        $angka -= 1;
    }
}
