<?php
$nama = trim($_POST["nama"] ?? "");
$nilai = trim($_POST["nilai"] ?? "");

if ($nama === "") {
    echo "Nama wajib diisi.";
} elseif (!is_numeric($nilai)) {
    echo "Nilai harus berupa angka.";
} else {
    $nilai = (int)$nilai;
    $status = $nilai >= 60 ? "Lulus" : "Tidak lulus";
    echo "Halo " . htmlspecialchars($nama) . ", status Anda: $status";
}
