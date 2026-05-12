<?php
class login
{
	private function ketnoi()
	{
		$con = mysql_connect("localhost", "nghia", "123456");
		if(!$con)
		{
			echo 'Loi Ket Noi.';
			exit();
		}	
		else
		{
			mysql_select_db("tmdt_db");
			return $con;	
		}
	}	
	public function mylogin($user, $pass)
	{
		$link = $this->ketnoi();
		$pass = md5($pass);
		$sql = "select iduser, username, password, phanquyen from taikhoan where username = '$user' and password = '$pass' limit 1";
		$ketqua = mysql_query($sql, $link);
		$i = mysql_num_rows($ketqua);
		if($i == 1)
		{
			while($row = mysql_fetch_array($ketqua))	
			{
				$id = $row['iduser'];	
				$username = $row['username'];
				$password = $row['password'];
				$phanquyen = $row['phanquyen'];	
				session_start();
				$_SESSION['id'] = $id;
				$_SESSION['user'] = $username;
				$_SESSION['pass'] = $password;
				$_SESSION['phanquyen'] = $phanquyen;
				header('location:../admin/admin.php');
			}	
		}
		else
		{
			return 0;
		}
	}
	public function conformlogin($id, $user, $pass, $phanquyen)
	{
		$link = $this->ketnoi();
		$sql = "select iduser from taikhoan where iduser = '$id' and username = '$user' and password = '$pass' and phanquyen = '$phanquyen'";
		$ketqua = mysql_query($sql, $link);
		$i = mysql_num_rows($ketqua);
		if($i!=1)
		{
			header('location:../login/');	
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