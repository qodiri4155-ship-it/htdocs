
<?php
// Data pengujian BMI
$data = [
    ["berat" => 50, "tinggi" => 160],
    ["berat" => 65, "tinggi" => 170],
    ["berat" => 80, "tinggi" => 175]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kalkulator BMI</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 40px 15px;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #dbeafe, #eff6ff);
    color: #172554;
}

.container {
    max-width: 850px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(30,64,175,0.15);
}

.header {
    background: linear-gradient(120deg, #1e40af, #3b82f6);
    color: white;
    text-align: center;
    padding: 30px 15px;
    border-radius: 15px;
    margin-bottom: 25px;
}

.header h1 {
    margin: 0 0 10px;
    font-size: 30px;
}

.header p {
    margin: 0;
    color: #dbeafe;
}

.info {
    background: #dbeafe;
    padding: 18px;
    border-radius: 12px;
    margin-bottom: 25px;
    line-height: 1.7;
}

h2 {
    color: #1e40af;
    font-size: 21px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #1e40af;
    color: white;
    padding: 15px 8px;
}

td {
    padding: 16px 8px;
    text-align: center;
    border-bottom: 1px solid #dbeafe;
}

tr:hover td {
    background: #eff6ff;
}

.hasil {
    display: inline-block;
    padding: 8px 15px;
    border-radius: 20px;
    background: #dbeafe;
    color: #1e40af;
    font-weight: bold;
}

.rumus {
    margin-top: 25px;
    padding: 18px;
    background: #eff6ff;
    border-left: 5px solid #3b82f6;
    border-radius: 10px;
    line-height: 1.8;
}

.footer {
    text-align: center;
    margin-top: 25px;
    color: #64748b;
    font-size: 13px;
}

@media (max-width: 500px) {
    .container {
        padding: 15px;
    }

    .header h1 {
        font-size: 23px;
    }

    th, td {
        padding: 10px 4px;
        font-size: 12px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>⚖️ Kalkulator BMI</h1>
        <p>Body Mass Index - Indeks Massa Tubuh</p>
    </div>

    <div class="info">
        <b>📌 Tentang BMI</b><br>
        BMI digunakan untuk menghitung indeks massa tubuh
        berdasarkan berat badan dan tinggi badan.
    </div>

    <h2>📊 Hasil Pengujian BMI</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Berat (kg)</th>
            <th>Tinggi (cm)</th>
            <th>Nilai BMI</th>
        </tr>

        <?php foreach ($data as $index => $orang): ?>

        <?php
        $berat = $orang["berat"];
        $tinggi = $orang["tinggi"] / 100;

        $bmi = $berat / ($tinggi * $tinggi);
        ?>

        <tr>
            <td><?= $index + 1 ?></td>
            <td><?= $berat ?> kg</td>
            <td><?= $orang["tinggi"] ?> cm</td>
            <td>
                <span class="hasil">
                    <?= number_format($bmi, 1) ?>
                </span>
            </td>
        </tr>

        <?php endforeach; ?>

    </table>

    <div class="rumus">
        <b>ℹ️ Rumus Perhitungan BMI:</b><br>
        BMI = Berat Badan (kg) / Tinggi Badan (m)²
        <br><br>
        <b>Catatan:</b> Tinggi badan dalam cm harus
        diubah menjadi meter terlebih dahulu.
    </div>

    <div class="footer">
        Praktikum Pemrograman Web | PHP
    </div>

</div>

</body>
</html>
