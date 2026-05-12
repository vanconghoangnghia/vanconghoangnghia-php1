<?php 
error_reporting(0);
include ("../classtmdt/clslogin.php");
$p = new login();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post">
  <table width="400" border="1" align="center" cellpadding="5" cellspacing="0">
    <tbody>
      <tr>
        <td colspan="2" align="center" valign="middle">ĐĂNG NHẬP</td>
      </tr>
      <tr>
        <td width="123" align="center" valign="middle">Nhập UserName</td>
        <td width="251" align="left" valign="middle"><input type="text" name="txtuser" id="txtuser"></td>
      </tr>
      <tr>
        <td align="center" valign="middle">Nhập Password</td>
        <td align="left" valign="middle"><input type="password" name="txtpass" id="txtpass"></td>
      </tr>
      <tr>
        <td colspan="2" align="center" valign="middle"><input type="submit" name="nut" id="nut" value="Đăng Nhập"></td>
      </tr>
    </tbody>
  </table>
  <div align="center">
  <?php
  switch($_POST['nut'])
  {
	case 'Đăng Nhập':  
	{
		$user = $_REQUEST['txtuser'];	
		$pass = $_REQUEST['txtpass'];
		if($user != '' && $pass != '')
		{
			if($p->mylogin($user, $pass)==0)
			{
				echo 'Đăng Nhâp Không Thành Công.';
			}
		}
		else
		{
			echo 'Vui Lòng Nhập Đầy Đủ UserName Và Password.';	
		}
		break;
	}
  }
  ?>
  </div>
</form>
</body>
</html>