<?php

require 'bank.php';

//Ciptakan object
$n1 = new Bank("001","Abdul",2000000);
$n2 = new Bank("002","Junet",2000000);
$n3 = new Bank("003","imam",2000000);
$n4 = new Bank("004","ahmad",2000000);

echo '<h3 align="center"'.Bank::BANK. '</h3>';
$n1->cetak();
$n1->cetak();
$n1->cetak();

$n2->cetak();
$n2->cetak();
$n2->cetak();
echo 'Jumlah Nasabah :'.Bank::$jml.' orang';

?>