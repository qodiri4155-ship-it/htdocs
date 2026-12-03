
<?php
$celcius = 30;

$fahrenheit = ($celcius * 9/5) + 32;
$reamur = $celcius * 4/5;
$kelvin = $celcius + 273.15;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Konversi Suhu</title>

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
    box-shadow: 0 10px 30px rgba(30, 64, 175, 0.15);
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

.nilai-awal {
    background: #dbeafe;
    text-align: center;
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 25px;
}

.nilai-awal h2 {
    margin: 5px;
    font-size: 32px;
    color: #1e40af;
}

.nilai-awal p {
    margin: 5px;
}

table {
    width: 100%;
    border-collapse: collapse;
    overflow: hidden;
}

th {
    background: #1e40af;
    color: white;
    padding: 18px;
}

td {
    padding: 17px;
    border-bottom: 1px solid #dbeafe;
    text-align: center;
}

tr:hover td {
    background: #eff6ff;
}

.hasil {
    display: inline-block;
    padding: 9px 20px;
    border-radius: 30px;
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

    td, th {
        padding: 12px 5px;
        font-size: 13px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>🌡️ Program Konversi Suhu</h1>
        <p>Ubah satuan suhu dengan mudah dan cepat!</p>
    </div>

    <div class="nilai-awal">
        <p>Nilai Suhu Awal (Celcius)</p>
        <h2><?= number_format($celcius, 2) ?> °C</h2>
    </div>

    <table>
        <tr>
            <th>Satuan Suhu</th>
            <th>Hasil Konversi</th>
        </tr>

        <tr>
            <td>🌡️ Celcius (°C)</td>
            <td><span class="hasil">
                <?= number_format($celcius, 2) ?> °C
            </span></td>
        </tr>

        <tr>
            <td>🔥 Fahrenheit (°F)</td>
            <td><span class="hasil">
                <?= number_format($fahrenheit, 2) ?> °F
            </span></td>
        </tr>

        <tr>
            <td>💧 Reamur (°R)</td>
            <td><span class="hasil">
                <?= number_format($reamur, 2) ?> °R
            </span></td>
        </tr>

        <tr>
            <td>❄️ Kelvin (K)</td>
            <td><span class="hasil">
                <?= number_format($kelvin, 2) ?> K
            </span></td>
        </tr>
    </table>

    <div class="rumus">
        <b>ℹ️ Rumus Konversi Suhu:</b><br>
        Fahrenheit = (Celcius × 9/5) + 32<br>
        Reamur = Celcius × 4/5<br>
        Kelvin = Celcius + 273.15
    </div>

    <div class="footer">
        Praktikum Pemrograman Web | PHP
    </div>

</div>

</body>
</html>
