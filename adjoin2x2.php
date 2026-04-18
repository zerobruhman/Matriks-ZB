<?php
$hasil = "";
function adjoin2x2($a, $b, $c, $d){
    // Balikkan 11 dan 22
    $temp = $a;
    $a = $d;
    $d = $temp;
    // Kalikan (-) 12 dan 21
    $c *= -1;
    $b *= -1;

    return array(
        '11' => $a,
        '12' => $b,
        '21' => $c,
        '22' => $d
    );
}

if (isset($_POST['kirim'])){
    $a = isset($_POST['1']) && is_numeric($_POST['1']) ? floatval($_POST['1']) : null;
    $b = isset($_POST['2']) && is_numeric($_POST['2']) ? floatval($_POST['2']) : null;
    $c = isset($_POST['3']) && is_numeric($_POST['3']) ? floatval($_POST['3']) : null;
    $d = isset($_POST['4']) && is_numeric($_POST['4']) ? floatval($_POST['4']) : null;

    if($a !== null && $b !== null && $c !== null && $d !== null){
        $hasilfunc = adjoin2x2($a, $b, $c, $d);
        $hasil = "11 = {$hasilfunc['11']}, 12 = {$hasilfunc['12']}, 21 = {$hasilfunc['21']}, 22 = {$hasilfunc['22']}";
    }
    else {
        $hasil = "Harap di isi!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adjoin 2x2</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Kalkulator Adjoin Matriks 2x2</h1>
    <form method="POST">
    <label>Elemen 11:</label>
    <input type="number" name="1">
    <label>Elemen 12:</label>
    <input type="number" name="2">
    <label>Elemen 21:</label>
    <input type="number" name="3">
    <label>Elemen 22:</label>
    <input type="number" name="4">
    <button type="submit" name="kirim">Kalkulasikan</button>
    </form>

    <h2><?php if ($hasil) {echo htmlspecialchars($hasil);}?></h2>
</body>
</html>