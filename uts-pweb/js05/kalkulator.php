<?php
$hasil = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $a = trim($_POST["angka1"] ?? "");
    $b = trim($_POST["angka2"] ?? "");
    $op = $_POST["operator"] ?? "";

    if (!is_numeric($a) || !is_numeric($b)) {
        $error = "Masukkan angka yang valid.";
    } else {
        $a = (float)$a;
        $b = (float)$b;
        switch ($op) {
            case '+':
                $hasil = "$a + $b = " . ($a + $b);
                break;
            case '-':
                $hasil = "$a - $b = " . ($a - $b);
                break;
            case '×':
                $hasil = "$a × $b = " . ($a * $b);
                break;
            case '÷':
                if ($b == 0) {
                    $error = "Tidak boleh membagi dengan nol!";
                } else {
                    $hasil = "$a ÷ $b = " . ($a / $b);
                }
                break;
            default:
                $error = "Pilih operator.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Sederhana</title>
</head>
<body>
    <h2>Kalkulator Sederhana</h2>

    <?php if ($error): ?>
        <p style="color: red;"><?= $error ?></p>
    <?php endif ?>

    <?php if ($hasil): ?>
        <p><strong>Hasil: <?= $hasil ?></strong></p>
    <?php endif ?>

    <form method="post" action="">
        Angka 1: <input type="text" name="angka1"><br><br>

        Operator:
        <select name="operator">
            <option value="">-- Pilih Operator --</option>
            <option value="+">+ Tambah</option>
            <option value="-">- Kurang</option>
            <option value="×">× Kali</option>
            <option value="÷">÷ Bagi</option>
        </select><br><br>

        Angka 2: <input type="text" name="angka2"><br><br>

        <button type="submit">Hitung</button>
    </form>
</body>
</html>
