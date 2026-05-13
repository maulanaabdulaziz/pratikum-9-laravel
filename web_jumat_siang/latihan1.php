<?php 
//Variabel Bawan PHP
echo 'Dokumen php saya ada di: ' .$_SERVER['DOCUMENT_ROOT'];
echo '<br>Nama File ini: ' .$_SERVER['SCRIPT_FILENAME'];
echo '<hr>';

//variabel
$nama_siswa = 'Ilham Anak Pertama';
$umur = 20;
$berat_badan = 30.5;
$pekerjaan = 'Mahasiswa';

//Cetak variabel
echo 'Nama Siswa: ' . $nama_siswa;
echo '<br/>Umur: ' . $umur . 'Tahun';
echo '<br/>Berat badan 1: ' . $berat_badan . 'Kg';
echo '<br/>Berat badan 2: ' . $berat_badan . 'Kg';
echo '<br/>Berat badan 3: ' . $berat_badan . 'Kg';
echo '<br/>Pekerjaan 1: ' . $pekerjaan;
echo '<br/>Pekerjaan 1: ' . $pekerjaan;
echo '<hr>';

//Cetak variabel
echo 'Nama Siswa: ' . $nama_siswa;
echo '<br/>Umur: ' . $umur . 'Tahun';
echo '<br/>Berat badan 1: ' . $berat_badan . 'Kg';
echo '<br/>Berat badan 2: ' . $berat_badan . 'Kg';
echo '<br/>Berat badan 3: ' . $berat_badan . 'Kg';
echo '<br/>Pekerjaan 1: ' . $pekerjaan;
echo '<br/>Pekerjaan 1: ' . $pekerjaan;
echo '<hr>';

//Variabel Konstanta
$jari2 = 15;
define('PHI', 3.14);
$luas = PHI * $jari2 * $jari2;
echo "Luas Lingkaran Dengan Jari Jari $jari2 = $luas";
echo '<hr>';

?>