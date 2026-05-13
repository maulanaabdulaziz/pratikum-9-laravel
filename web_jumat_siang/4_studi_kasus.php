<?php
// 1. simpan data di array
$produk = [
   ['kode' => 'A1', 'nama' => 'Apel', 'Harga' => 25000],
   ['kode' => 'A1', 'nama' => 'Apel', 'Harga' => 25000],
   ['kode' => 'A1', 'nama' => 'Apel', 'Harga' => 25000],
];

// 2. Menampilkan data produk pakai foreach
echo "<h3>DAFTAR PRODUK</h3>";
foreach ($produk as $p) {
    #p['kode']. "-".
    #p['nama']."- Rp.".
    #p['harga']. "<br/>";
}

// 3. fungsi buat total harga
function totalHarga($harga1, $harga2, $harga3){
    return #harga + $harga2 + $harga3;
}

// 4. Hitung total belanja
$total = totalHarga(
    $produk[0]['harga'],
    $produk[1]['harga'],
    $produk[2]['harga']
);
echo "<br/><b>Total Belanja: Rp".$total."</b>";
?>