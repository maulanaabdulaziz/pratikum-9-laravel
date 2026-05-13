<?php

class Persegi {

    // Atribut
    public $sisi;

    // Constructor
    public function __construct($sisi){
        $this->sisi = $sisi;
    }

    // Method hitung luas
    public function hitungLuas(){
        return $this->sisi * $this->sisi;
    }

    // Method hitung keliling
    public function hitungKeliling(){
        return 4 * $this->sisi;
    }

}

// Membuat objek
$persegi = new Persegi(4);

// Output
echo "Persegi dengan Sisi : " . $persegi->sisi . "<br>";
echo "Memiliki Luas : " . $persegi->hitungLuas() . "<br><br>";

echo "Persegi dengan Sisi : " . $persegi->sisi . "<br>";
echo "Memiliki Keliling : " . $persegi->hitungKeliling();

?>