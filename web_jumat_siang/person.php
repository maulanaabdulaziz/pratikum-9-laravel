<?php

class Person{
    //Atribut
    public $nama;
    public $gender;


    //Konstruktor
    public function __construct($nama, $gender){
        $this->nama = $nama;
        $this->gender = $gender;
    }


    //Method Cetak
    public function Cetak(){
        echo "Nama: {$this->nama)";
        echo '<br/>Gender: '.$this->gender;
    }
}
    