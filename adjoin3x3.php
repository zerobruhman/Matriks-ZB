<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adjoin 3x3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Kalkulator Adjoin Matriks 3x3</h1>
    <form method="POST">

    <label>Elemen 11:</label>
    <input type="number" name="1">
    <label>Elemen 12:</label>
    <input type="number" name="2">
    <label>Elemen 13:</label>
    <input type="number" name="3">
    <label>Elemen 21:</label>
    <input type="number" name="4">
    <label>Elemen 22:</label>
    <input type="number" name="5">
    <label>Elemen 23:</label>
    <input type="number" name="6">
    <label>Elemen 31:</label>
    <input type="number" name="7">
    <label>Elemen 32:</label>
    <input type="number" name="8">
    <label>Elemen 33:</label>
    <input type="number" name="9">

    <button type="submit" name="kirim">Kalkulasikan</button>
    </form>

    <h2><?php if ($hasil) {echo htmlspecialchars($hasil);}?></h2>
</body>
</html>