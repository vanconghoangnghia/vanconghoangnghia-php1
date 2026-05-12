<?php 
session_start();
$_SESSION['idkh'] = 1;

include ("classtmdt/clsskhachhang.php");
$p = new khachhang();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Trang chủ</title>
<link rel="stylesheet" type="text/css" href="css/style.css">
</head>

<body>
<div id="container">
	<div id="banner"><h1>BANNER</h1></div>

    <div id="main">
    	<div id="left">

		<p><a href="index.php">Trang Chủ</a></p>
		<p><a href="giohang.php">Giỏ hàng</a></p>
        <p><a href="lichsudonhang.php">Lịch sử đơn</a></p>

		<p><b>Công Ty</b></p>

        <?php
			$p->xuatdscongty("select idcty, tencty from congty order by tencty asc");
		?>
        </div>

        <div id="right">
        <?php
			$id = isset($_REQUEST['idsp']) ? $_REQUEST['idsp'] : 0;

			if($id > 0)
			{
				$p->xemdssanpham("select * from sanpham where idcty=$id order by gia asc");
			}
			else
			{
				$p->xemdssanpham("select * from sanpham order by gia asc");
			}
		?>
        </div>
    </div>

    <div id="footer"><h2>FOOTER</h2></div>
</div>
</body>
</html>