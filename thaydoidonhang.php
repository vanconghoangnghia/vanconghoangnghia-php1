<?php
session_start();
include("classtmdt/clsskhachhang.php");

$p = new khachhang();
$iddh = $_GET['id'];

$sl = $p->laygiatri("select soluong from dathang_chitiet where iddh='$iddh'");
?>

<form method="post">
Số lượng:
<input name="sl" value="<?php echo $sl; ?>">

<input type="submit" name="capnhat" value="Cập nhật">
<input type="submit" name="xoa" value="Xóa">
</form>

<?php
if(isset($_POST['capnhat']))
{
	$sl = $_POST['sl'];
	$p->thucthisql("update dathang_chitiet set soluong='$sl' where iddh='$iddh'");
	echo "✔ Đã cập nhật";
}

if(isset($_POST['xoa']))
{
	$p->thucthisql("delete from dathang_chitiet where iddh='$iddh'");
	echo "✔ Đã xóa";
}
?>