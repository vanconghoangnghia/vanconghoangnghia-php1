<?php
session_start();
include("classtmdt/clsskhachhang.php");

$q = new khachhang();
$idkh = $_SESSION['idkh'];
$data = $q->giohang($idkh);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Giỏ hàng</title>
<link rel="stylesheet" type="text/css" href="css/style.css">
</head>

<body>
<div id="container">

	<!-- BANNER -->
	<div id="banner"><h1>BANNER</h1></div>

	<div id="main">

		<!-- LEFT -->
		<div id="left">
			<p><a href="index.php">Trang Chủ</a></p>
			<p><a href="giohang.php">Giỏ hàng</a></p>
            <p><a href="lichsudonhang.php">Lịch sử đơn</a></p>

			<p><b>Công Ty</b></p>
			<?php
			$q->xuatdscongty("select idcty, tencty from congty order by tencty asc");
			?>
		</div>

		<!-- RIGHT -->
		<div id="right">

		<h2 align="center">GIỎ HÀNG</h2>

		<table width="100%" border="1" cellpadding="5" cellspacing="0">
			<tr>
				<td align="center">STT</td>
				<td align="center">Tên SP</td>
				<td align="center">Số lượng</td>
				<td align="center">Đơn giá</td>
				<td align="center">Giảm giá</td>
				<td align="center">Thành tiền</td>
				<td align="center">Chức năng</td>
			</tr>

		<?php
		$tong = 0;
		$i = 1;

		foreach($data as $row)
		{
			$ten = $q->laygiatri("select tensp from sanpham where idsp=".$row['idsp']);

			$tt = ($row['soluong'] * $row['dongia']) - ($row['soluong'] * $row['giamgia']);
			$tong += $tt;

			echo "<tr>
				<td align='center'>$i</td>
				<td>$ten</td>
				<td align='center'>{$row['soluong']}</td>
				<td align='right'>{$row['dongia']}</td>
				<td align='right'>{$row['giamgia']}</td>
				<td align='right'>$tt</td>
				<td align='center'>
					<a href='thaydoidonhang.php?id={$row['iddh']}'>Sửa</a>
				</td>
			</tr>";

			$i++;
		}
		?>

		<tr>
			<td colspan="7" align="right">
				<b>Tổng tiền: <?php echo $tong; ?></b>
			</td>
		</tr>

		<tr>
			<td colspan="7" align="center">
				<form method="post">
					<input type="submit" name="xacnhan" value="Xác nhận đơn hàng">
				</form>
			</td>
		</tr>

		</table>

		<?php
		if(isset($_POST['xacnhan']))
		{
			if($q->thucthisql("update dathang set trangthai=1 where idkh='$idkh' and trangthai=0")==1)
			{
				echo "<p align='center' style='color:green'>✔ Đã xác nhận đơn</p>";
			}
		}
		?>

		</div>

	</div>

	<!-- FOOTER -->
	<div id="footer"><h2>FOOTER</h2></div>

</div>
</body>
</html>