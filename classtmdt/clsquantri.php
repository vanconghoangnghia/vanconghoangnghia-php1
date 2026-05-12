<?php
include("clsstmdt.php");

class quantri extends tmdt
{
	public function themxoasua($sql)
	{
		$link = $this->ketnoi();
		if(mysql_query($sql,$link))
			return 1;
		return 0;
	}

	public function uploadfile($name,$tmp,$folder)
	{
		if($name!="")
		{
			if(move_uploaded_file($tmp,$folder."/".$name))
				return 1;
		}
		return 0;
	}

	public function loadcomboboxcty($sql,$selected=0)
	{
		$link=$this->ketnoi();
		$res=mysql_query($sql,$link);

		echo '<select name="choncty">';
		echo '<option value="0">Mời chọn</option>';

		while($row=mysql_fetch_array($res))
		{
			$id=$row['idcty'];
			$ten=$row['tencty'];

			if($id==$selected)
				echo "<option value='$id' selected>$ten</option>";
			else
				echo "<option value='$id'>$ten</option>";
		}

		echo '</select>';
	}

	public function loadsanpham($sql)
	{
		$link=$this->ketnoi();
		$res=mysql_query($sql,$link);

		echo '<table border="1" align="center" width="800">';
		echo '<tr><td>STT</td><td>Tên</td><td>Giá</td><td>Giảm Giá</td><td>Mô tả</td></tr>';

		$i=1;
		while($row=mysql_fetch_array($res))
		{
			$id=$row['idsp'];

			echo "<tr>
			<td><a href='admin.php?id=$id'>$i</a></td>
			<td><a href='admin.php?id=$id'>{$row['tensp']}</a></td>
			<td>{$row['gia']}</td>
			<td>{$row['giamgia']}</td>
			<td>{$row['mota']}</td>
			</tr>";

			$i++;
		}

		echo '</table>';
	}
}
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Document</title>
</head>
<body>
	
</body>
</html>