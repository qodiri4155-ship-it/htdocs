
<?php
const NAMA_KAMPUS = "Politeknik Kota Malang";

$nama = "Siti Aminah";
$nim = "2341720015";

$tugas = 85;
$uts = "78.5";
$uas = 82;

$aktif = true;

$nilaiAkhir = ($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Nilai</title>
</head>
<body>

<h2><?= NAMA_KAMPUS ?></h2>

<p>Nama : <?= $nama ?> (<?= $nim ?>)</p>

<p>Nilai akhir : <?= number_format($nilaiAkhir, 2) ?></p>

<p>Status aktif : <?= $aktif ? "Ya" : "Tidak" ?></p>

<pre>
<?php var_dump($nama, $uts, $aktif, $nilaiAkhir); ?>
</pre>

</body>
</html>
