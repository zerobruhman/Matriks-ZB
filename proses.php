<?php
$hasil = "";
function adjoin4x4($a, $b, $c, $d){
    //tukar untuk 11 dan 22
    $sementara = $a;
    $a = $d;
    $d = $sementara;
    //kalikan negatif antara 12 dan 21  
    $b *= -1;
    $c *= -1;

    return "11 = $a, 12 = $b, 21 = $c, 22 = $d";
}
if (isset($_POST['kirim'])){
    $a = $_POST['1'] ?? null;
    $b = $_POST['2'] ?? null;
    $c = $_POST['3'] ?? null;
    $d = $_POST['4'] ?? null;

    echo adjoin4x4($a, $b, $c, $d);
}
?>