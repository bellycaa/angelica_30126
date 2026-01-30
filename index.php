<!DOCTYPE html>
<html>
<head>
    <title>Konversi Suhu</title>
</head>
<body>

<h2>Hasil Konversi</h2>

<?php
// fungsi konversi menggunakan global
function Celsius() {
    global $hasil;
    $c = $_GET['suhu'];
    $hasil = "
    Celsius ke Reamur: " . (4/5 * $c) . " °R<br>
    Celsius ke Fahrenheit: " . (9/5 * $c + 32) . " °F<br>
    Celsius ke Kelvin: " . ($c + 273) . " K
    ";
}

function Fahrenheit() {
    global $hasil;
    $f = $_GET['suhu'];
    $hasil = "
    Fahrenheit ke Celsius: " . (5/9 * ($f - 32)) . " °C<br>
    Fahrenheit ke Reamur: " . (4/9 * ($f - 32)) . " °R<br>
    Fahrenheit ke Kelvin: " . (5/9 * ($f - 32) + 273) . " K
    ";
}

function Kelvin() {
    global $hasil;
    $k = $_GET['suhu'];
    $hasil = "
    Kelvin ke Celsius: " . ($k - 273) . " °C<br>
    Kelvin ke Reamur: " . (4/5 * ($k - 273)) . " °R<br>
    Kelvin ke Fahrenheit: " . (9/5 * ($k - 273) + 32) . " °F
    ";
}
function Reamur() {
    global $hasil;
    $r = $_GET['suhu'];
    $hasil = "
    Reamur ke Celsius: " . (5/4 * $r) . " °C<br>
    Reamur ke Fahrenheit: " . (9/4 * $r + 32) . " °F<br>
    Reamur ke Kelvin: " . (5/4 * $r + 273) . " K
    ";
}

// proses data
$hasil = "";
if (isset($_GET['submit']) && $_GET['suhu'] !== "") {
    if ($_GET['submit'] == "C") Celsius();
    if ($_GET['submit'] == "R") Reamur();
    if ($_GET['submit'] == "F") Fahrenheit();
    if ($_GET['submit'] == "K") Kelvin();

    echo $hasil;
}
?>

<hr>

<form method="GET">
    <label>Masukkan Suhu:</label><br>
    <input type="number" name="suhu" required><br><br>

    <input type="submit" name="submit" value="C">
    <input type="submit" name="submit" value="R">
    <input type="submit" name="submit" value="F">
    <input type="submit" name="submit" value="K">
</form>

<br>
<a href="index.php">
    <button>Bersihkan</button>
</a>

</body>
</html>