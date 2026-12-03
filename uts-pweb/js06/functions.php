<?php
function e(string $teks): string {
    return htmlspecialchars($teks, ENT_QUOTES, "UTF-8");
}

function formatTanggalIndo(string $tanggal): string {
    $bulan = [
        1 => "Januari", "Februari", "Maret", "April", "Mei", "Juni",
        "Juli", "Agustus", "September", "Oktober", "November", "Desember"
    ];
    $t = explode("-", $tanggal);
    return "$t[2] " . $bulan[(int)$t[1]] . " $t[0]";
}

function formatRupiah(int $angka): string {
    return "Rp " . number_format($angka, 0, ",", ".");
}
?>