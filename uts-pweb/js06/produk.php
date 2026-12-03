<?php $judulHalaman = "Daftar Produk"; ?>
<?php require_once __DIR__ . "/layout/header.php"; ?>

    <h2>Daftar Produk Buku</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>
        <?php
        $daftarProduk = include __DIR__ . "/data/produk.php";
        $no = 1;
        foreach ($daftarProduk as $produk):
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= e($produk["nama"]) ?></td>
            <td><?= formatRupiah($produk["harga"]) ?></td>
            <td><?= $produk["stok"] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

<?php require_once __DIR__ . "/layout/footer.php"; ?>
