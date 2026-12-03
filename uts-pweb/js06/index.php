<?php $judulHalaman = "Beranda"; ?>
<?php require_once __DIR__ . "/layout/header.php"; ?>

    <h2>Selamat Datang di Halaman Utama</h2>
    <p>Ini adalah halaman beranda website saya menggunakan sistem template modular.</p>
    <p>Keuntungan cara ini: tampilan jadi konsisten di semua halaman!</p>

<?php 
if (file_exists(__DIR__ . "/layout/footer.php")) {
    require_once __DIR__ . "/layout/footer.php"; 
} else {
    echo "<p style='color:red;'>File footer.php TIDAK DITEMUKAN di: " . __DIR__ . "/layout/footer.php</p>";
}
?>
