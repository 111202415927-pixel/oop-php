<?php
include "MahasiswaTransfer.php";

$mhs = new MahasiswaTransfer([80,90,85]);
$mhs->setData("A11.01");

echo $mhs->getData();
?>