<?php
error_reporting(0);
session_start();

include ("../classtmdt/clslogin.php");
$q = new login();

if(isset($_SESSION['id']))
{
	$q->conformlogin($_SESSION['id'], $_SESSION['user'], $_SESSION['pass'], $_SESSION['phanquyen']);
}
else
{
	header('location:../login/');
}

include ("../classtmdt/clsquantri.php");
$k = new quantri();
?>

<?php
$id = isset($_REQUEST['id']) ? $_REQUEST['id'] : 0;

$tensp = "";
$gia = "";
$mota = "";
$giamgia = "";
$idcty = 0;

if($id > 0)
{
	$sql = "select * from sanpham where idsp=$id limit 1";
	$link = $k->ketnoi();
	$res = mysql_query($sql,$link);

	if($row = mysql_fetch_array($res))
	{
		$tensp = $row['tensp'];
		$gia = $row['gia'];
		$mota = $row['mota'];
		$giamgia = $row['giamgia'];
		$idcty = $row['idcty'];
	}
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin</title>
</head>

<body>
<form method="post" enctype="multipart/form-data">
<table border="1" align="center" width="800">
<tr><td colspan="2" align="center"><b>QUẢN LÝ SẢN PHẨM</b></td></tr>

<tr>
<td>Chọn công ty</td>
<td>
<?php
$k->loadcomboboxcty("select * from congty order by tencty asc",$idcty);
?>
<input type="hidden" name="txtid" value="<?php echo $id; ?>">
</td>
</tr>

<tr>
<td>Tên sản phẩm</td>
<td><input type="text" name="txtten" value="<?php echo $tensp; ?>"></td>
</tr>

<tr>
<td>Giá</td>
<td><input type="text" name="txtgia" value="<?php echo $gia; ?>"></td>
</tr>

<tr>
<td>Mô tả</td>
<td><textarea name="txtmota"><?php echo $mota; ?></textarea></td>
</tr>

<tr>
<td>Giảm giá</td>
<td><input type="text" name="txtgiamgia" value="<?php echo $giamgia; ?>"></td>
</tr>

<tr>
<td>Hình</td>
<td><input type="file" name="myfile"></td>
</tr>

<tr>
<td colspan="2" align="center">
<input type="submit" name="nut" value="Thêm Sản Phẩm">
<input type="submit" name="nut" value="Sửa Sản Phẩm">
<input type="submit" name="nut" value="Xóa Sản Phẩm">
</td>
</tr>
</table>

<div align="center">
<?php
switch($_POST['nut'])
{
case 'Thêm Sản Phẩm':
{
	$tensp=$_POST['txtten'];
	$gia=$_POST['txtgia'];
	$mota=$_POST['txtmota'];
	$giamgia=$_POST['txtgiamgia'];
	$idcty=$_POST['choncty'];

	$filename=$_FILES['myfile']['name'];
	$tmp=$_FILES['myfile']['tmp_name'];

	if($tensp!="" && $gia!="")
	{
		$filename=uniqid()."_".$filename;

		if($k->uploadfile($filename,$tmp,"../img")==1)
		{
			$sql="insert into sanpham(tensp,gia,mota,giamgia,hinh,idcty)
			values('$tensp',$gia,'$mota',$giamgia,'$filename',$idcty)";

			if($k->themxoasua($sql)==1)
				echo "Thêm thành công!";
		}
	}
	break;
}

case 'Sửa Sản Phẩm':
{
	$id=$_POST['txtid'];
	$tensp=$_POST['txtten'];
	$gia=$_POST['txtgia'];
	$mota=$_POST['txtmota'];
	$giamgia=$_POST['txtgiamgia'];
	$idcty=$_POST['choncty'];

	$filename=$_FILES['myfile']['name'];
	$tmp=$_FILES['myfile']['tmp_name'];

	if($id>0)
	{
		if($filename!="")
		{
			$filename=uniqid()."_".$filename;
			$k->uploadfile($filename,$tmp,"../img");

			$sql="update sanpham set tensp='$tensp',gia=$gia,
			mota='$mota',giamgia=$giamgia,hinh='$filename',idcty=$idcty
			where idsp=$id";
		}
		else
		{
			$sql="update sanpham set tensp='$tensp',gia=$gia,
			mota='$mota',giamgia=$giamgia,idcty=$idcty
			where idsp=$id";
		}

		if($k->themxoasua($sql)==1)
			echo "Sửa thành công!";
	}
	break;
}

case 'Xóa Sản Phẩm':
{
	$id=$_POST['txtid'];
	if($id>0)
	{
		if($k->themxoasua("delete from sanpham where idsp=$id")==1)
			echo "Xóa thành công!";
	}
	break;
}
}
?>
</div>

<hr>

<p>
  <?php
$k->loadsanpham("select * from sanpham order by idsp desc");
?>
  
  <span style="text-align: center"></span></p>
</form>
</body>
</html><br>
<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Document</title>
</head>
<body>
	
</body>
</html>