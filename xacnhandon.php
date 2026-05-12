<?php
session_start();
include("classtmdt/clsskhachhang.php");

$q = new khachhang();
$idkh = $_SESSION['idkh'];

$data = $q->lichsu($idkh);

echo "<h2 align='center'>LICH SU DON HANG</h2>";

foreach($data as $row)
{
    $ten = $q->laygiatritheodieukien("select tensp from sanpham where idsp=".$row['idsp']);

    echo "$ten | SL: {$row['soluong']}<br>";
}
?>