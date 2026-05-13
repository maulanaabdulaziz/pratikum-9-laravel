<?php

class Motor{
     //Atribut
     public $merk;
     public $warna;
     public $thn;

     //Method
     public function __construct($merk, $warna, $thn){
        $this->merk = $merk;
        $this->warna = $warna;
        $this->thn = $thn;
     }
}

$mbl1 = new Motor("Honda", "Merah", 2022);

var_dump($mbl1);

?>