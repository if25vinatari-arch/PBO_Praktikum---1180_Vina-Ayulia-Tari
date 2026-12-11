<?php

//panggil file PropertyConstant
require('./Jasa.php');
require('./VirtualAccount.php');
require('./Qris.php');

use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\VirtualAccount;
use Pbo\Marketplace\Qris;

//object
$produk = new Jasa();

$produk->setKode('P001')
       ->setNama('Laptop')
       ->setHarga(10000000)
       ->setStok(5);

//hasil
echo "Produk: ". $produk->getNama();
echo "<br/>";

echo "Harga: ". $produk->getHarga();
echo "<br/>";

echo "Stok: ". $produk->getStok();
echo "<br/>";

echo "Pajak: ". $produk->pajak() ."%";
echo "<br/>";

echo "Total harga setelah pajak: Rp.", $produk->total();
echo "<br/>";

echo "<br/>";
echo "Metode pembayaran: ". $produk->payment(New VirtualAccount());

echo "<br/>";
echo "Metode pembayaran: ". $produk->payment(New Qris());