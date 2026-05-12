<?php
class tmdt
{
	public function ketnoi()
	{
		$con = mysql_connect("localhost", "nghia", "123456");
		if(!$con)
		{
			echo 'Loi Ket Noi.';
		}	
		else
		{
			mysql_select_db("tmdt_db");
			mysql_query("SET NAMES utf8");
			return $con;	
		}
	}	
	public function xuatdscty($sql)
	{
		$link = $this->ketnoi();
		$ketqua = mysql_query($sql, $link);
		$i = mysql_num_rows($ketqua);
		if($i > 0)
		{
			while($row = mysql_fetch_array($ketqua))
			{
				$id = $row['id'];	
				$tencty = $row['tencty'];	
				$diachi = $row['diachi'];	
			}	
		}
		else
		{
			echo 'Khong co du lieu.';	
		}	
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