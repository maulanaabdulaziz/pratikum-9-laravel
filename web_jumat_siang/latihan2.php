<?php
//Data awal
$nama = 'Pria SOLO';
$totalBelanja = 15000;
$nilai = 75;

//Coment if else (total Belanja)
if ($totalBelanja > 10000) {
    $ketBelanja = "Selamat $nama, Anda mendapatakan Hadiah!.";
}
    else {
        $ketBelanja = "Terima Kasih $nama sudah belanja!.";
    }

//ternaty (kelulusan)
$ketLulus = ($nilai >=60) ? "Lulus" : "Gagal";

//if multi kondisi
if ($nilai >= 85 && $nilai <= 100){
    $grade = "A";
}   elseif ($nilai >= 75 && $nilai <85) {
    $grade = "B";
}   elseif ($nilai >= 60 && $nilai <75) {
    $grade = "C";
}   elseif ($nilai >= 30 && $nilai <60) {
    $grade = "D";
}   elseif ($nilai >= 10 && $nilai <30) {
    $grade = "E";
}   else {
    $grade ="-";
}

//Switch case (predikat)
switch ($grade) {
    case "A":
        $predikat = "Sangat Memuaskan";
        break;
    case "B":
        $predikat = "Memuaskan";
        break;
    case "C":
        $predikat = "Cukup";
        break;
    case "D":
        $predikat = "Kurang";
        break;
    case "E":
        $predikat = "Sangat Kurang";
        break;
    default:
        $predikat = "-";
}

?>
<h3>Data Belanja</h3>
Nama Pelanggan: <?= $nama ?><br>
Total Belanja: RP <?= $totalBelanja ?><br>
Keterangan: <?= $ketBelanja ?>
<hr>

<h3>Data Nilai</h3>
Nama Siswa: <?= $nama ?><br>
Nilai: <?= $nilai ?><br>
Status: <?= $ketLulus ?><br>
Grade: <?= $grade ?><br>
Predikat: <?= $predikat ?>