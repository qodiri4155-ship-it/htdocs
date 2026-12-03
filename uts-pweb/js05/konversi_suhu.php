<?php
$hasil = "";
$pilih = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $suhu = trim($_POST["nilai"] ?? "");
    $pilih = $_POST["konversi"] ?? "";

    if (is_numeric($suhu)) {
        $suhu = (float)$suhu;
        if ($pilih === "c_ke_f") {
            $hasil = "$suhu °C = " . (($suhu * 9/5) + 32) . " °F";
        } elseif ($pilih === "f_ke_c") {
            $hasil = "$suhu °F = " . (($suhu - 32) * 5/9) . " °C";
        }
    } else {
        $hasil = "Masukkan angka yang valid.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Konversi Suhu</title>
</head>
<body>
    <h2>Konversi Suhu</h2>

    <?php if ($hasil): ?>
        <p><strong><?= $hasil ?></strong></p>
    <?php endif ?>

    <form method="post" action="">
        Nilai suhu: <input type="text" name="nilai"><br><br>

        <label>
            <input type="radio" name="konversi" value="c_ke_f"
                <?= $pilih === "c_ke_f" ? "checked" : "" ?>>
            Celcius → Fahrenheit
        </label><br>

        <label>
            <input type="radio" name="konversi" value="f_ke_c"
                <?= $pilih === "f_ke_c" ? "checked" : "" ?>>
            Fahrenheit → Celcius
        </label><br><br>

        <button type="submit">Konversi</button>
    </form>
</body>
</html>
