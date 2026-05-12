<?php
session_start();
include("classtmdt/clsskhachhang.php");

$q = new khachhang();
$idkh = $_SESSION['idkh'];

$data = $q->lichsu($idkh);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Lịch sử đơn hàng</title>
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
			$q->xuatdscongty("select idcty, tencty from congty order by tencty asc");
			?>
		</div>

		<!-- RIGHT -->
		<div id="right">

		<h2 align="center">LỊCH SỬ ĐƠN HÀNG</h2>

		<table width="100%" border="1" cellpadding="5">
			<tr>
				<td>STT</td>
				<td>Đơn hàng</td>
				<td>Ngày</td>
				<td>Sản phẩm</td>
				<td>Số lượng</td>
				<td>Đơn giá</td>
				<td>Giảm giá</td>
				<td>Thành tiền</td>
			</tr>

		<?php
		$tong = 0;
		$i = 1;

		foreach($data as $row)
		{
			$tensp = $q->laygiatri("select tensp from sanpham where idsp=".$row['idsp']);

			$tt = ($row['soluong'] * $row['dongia']) - ($row['soluong'] * $row['giamgia']);
			$tong += $tt;

			echo "<tr>
				<td>$i</td>
				<td>{$row['iddh']}</td>
				<td>{$row['ngaydathang']}</td>
				<td>$tensp</td>
				<td>{$row['soluong']}</td>
				<td>{$row['dongia']}</td>
				<td>{$row['giamgia']}</td>
				<td>$tt</td>
			</tr>";

			$i++;
		}
		?>

		<tr>
			<td colspan="8" align="right">
				<b>Tổng tiền: <?php echo $tong; ?></b>
			</td>
		</tr>

		</table>

		</div>

	</div>

	<div id="footer"><h2>FOOTER</h2></div>

</div>
</body>
</html>