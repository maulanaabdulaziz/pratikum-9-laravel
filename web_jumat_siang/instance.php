<?php
require_once 'dosen.php'
require_once 'mahasiswa.php'


//buat object
$d1 = new Dosen('ahmad', 'L', 'lll', 'S.Kom, M.Kom');
$d2 = new Dosen('latif', 'L', 'll2', 'S.Kom');
$m1 = new Mahasiswa('kurip', 'L', '4', 'Teknik Informatika');
$m2 = new Mahasiswa('cika', 'p', '2', 'Sistem Informsi');

$data = [$d1, $d2, $m1, $m2];

echo '<h3>Data Civitas Kampus</h3>';
echo '<p>';
foreach($data as $d){
    echo $d->cetak(); 
}

?>