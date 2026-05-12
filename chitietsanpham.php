<?php
session_start();
include("classtmdt/clsskhachhang.php");

$p = new khachhang();
$idsp = isset($_GET['idsp']) ? $_GET['idsp'] : 0;
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Chi tiết sản phẩm</title>
<link rel="stylesheet" type="text/css" href="css/style.css">
</head>

<body>
<div id="container">

	<div id="banner"><h1>BANNER</h1></div>

    <div id="main">

    	<!-- LEFT -->
    	<div id="left">
			<p><a href="index.php">Trang Chủ</a></p>
			<p><a href="giohang.php">Giỏ hàng</a></p>
             <p><a href="lichsudonhang.php">Lịch sử đơn</a></p>

			<p><b>Công Ty</b></p>
			<?php
				$p->xuatdscongty("select idcty, tencty from congty order by tencty asc");
			?>
        </div>

        <!-- RIGHT -->
        <div id="right">

        <?php
		if($idsp > 0)
		{
			$p->xemchitietsp("select * from sanpham where idsp=$idsp");
		}
		else
		{
			echo "<p>Không có sản phẩm</p>";
		}
		?>

        <hr>

        <!-- FORM GIỎ HÀNG -->
        <form method="post">
            Số lượng: <input name="sl" value="1">
            <input type="submit" name="add" value="Thêm vào giỏ">
        </form>

        <?php
        if(isset($_POST['add']))
        {
            $idkh = $_SESSION['idkh'];
            $sl = $_POST['sl'];
            $ngay = date("Y-m-d H:i:s");

            $p->thucthisql("insert into dathang(idkh,ngaydathang,trangthai)
            values('$idkh','$ngay',0)");

            $iddh = $p->laygiatri("select iddh from dathang order by iddh desc limit 1");

            $gia = $p->laygiatri("select gia from sanpham where idsp='$idsp'");
            $gg = $p->laygiatri("select giamgia from sanpham where idsp='$idsp'");

            $p->thucthisql("insert into dathang_chitiet(iddh,idsp,soluong,dongia,giamgia)
            values('$iddh','$idsp','$sl','$gia','$gg')");

            echo "<p style='color:green'>✔ Đã thêm vào giỏ</p>";
        }
        ?>

        </div>

    </div>

    <div id="footer"><h2>FOOTER</h2></div>

</div>
</body>
</html>