<?php 
include ("clsstmdt.php");

class khachhang extends tmdt
{
	public function xuatdscongty($sql)
	{
		$link = $this->ketnoi();
		$ketqua = mysql_query($sql, $link);

		while($row = mysql_fetch_array($ketqua))
		{
			echo '<a href="index.php?idsp='.$row['idcty'].'">'.$row['tencty'].'</a><br>';
		}
	}

	public function xemdssanpham($sql)
	{
		$link = $this->ketnoi();
		$ketqua = mysql_query($sql, $link);

		while($row = mysql_fetch_array($ketqua))
		{
			echo '<div id="sanpham">
				<div id="sanpham_ten">
					<a href="chitietsanpham.php?idsp='.$row['idsp'].'">'.$row['tensp'].'</a>
				</div>
				<div>
					<a href="chitietsanpham.php?idsp='.$row['idsp'].'">
						<img src="img/'.$row['hinh'].'" width="150">
					</a>
				</div>
				<div>Giá: '.$row['gia'].'</div>
			</div>';
		}
	}

	public function xemchitietsp($sql)
	{
		$link = $this->ketnoi();
		$kq = mysql_query($sql,$link);

		while($row = mysql_fetch_array($kq))
		{
			echo "
			<h2>{$row['tensp']}</h2>
			<img src='img/{$row['hinh']}' width='200'><br>
			Giá: {$row['gia']}<br>
			Mô tả: {$row['mota']}<br><br>
			";
		}
	}

	// ===== GIỎ HÀNG =====

	public function thucthisql($sql)
	{
		$link = $this->ketnoi();
		return mysql_query($sql,$link) ? 1 : 0;
	}

	public function laygiatri($sql)
	{
		$link = $this->ketnoi();
		$res = mysql_query($sql,$link);
		if($row = mysql_fetch_array($res))
			return $row[0];
		return "";
	}

	public function giohang($idkh)
	{
		$link = $this->ketnoi();
		$sql = "SELECT * FROM dathang 
				JOIN dathang_chitiet ON dathang.iddh=dathang_chitiet.iddh
				WHERE idkh='$idkh' AND trangthai=0";

		$res = mysql_query($sql,$link);
		$data = array();

		while($row=mysql_fetch_array($res))
			$data[]=$row;

		return $data;
	}
	public function lichsu($idkh)
{
	$link = $this->ketnoi();

	$sql = "SELECT * FROM dathang 
			JOIN dathang_chitiet ON dathang.iddh=dathang_chitiet.iddh
			WHERE idkh='$idkh' AND trangthai=1";

	$res = mysql_query($sql,$link);

	$data = array();
	while($row = mysql_fetch_array($res))
		$data[] = $row;

	return $data;
}
}
?>