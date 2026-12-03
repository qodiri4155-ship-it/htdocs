<?php
$nama = $_POST["nama"];
$nilai = $_POST["Nilai"];
if ($nilai >= 60) $status = "Lulus";
else $status = "Tidak lulus";
echo "Halo " . $nama . ", status Anda: $status";
