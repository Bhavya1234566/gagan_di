<html>
<head>
<title>Administration</title>
</head>
<body>
<form action="adminlogin.php" method="post">
<table border="0" align="center">
<?php 
	error_reporting(0);
	if($_GET['msg']==inval)
	{ ?>
		<tr>
		<th>Invalid username or password</th>
		</tr>
<?php  }
?>
<tr>
<th>
AdminName :</th><td><input type="text" name="aname"></td>
<tr><th>Password :</th><td><input type="password" name="apass"></td></tr>
<tr><th><input type="submit" value="LogIn"></th></tr>
</table>
</form>
</body>
</html>