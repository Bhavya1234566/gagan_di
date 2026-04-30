<?php error_reporting('0');
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link href="css/style.css" rel="stylesheet">
</head>
<body>

<?php include('first.php');?>
<?php include('navigation.php');?>

<?php include('slider.php');?>




<div class="main3">
<div class="main3_inner">
<?php include('left.php');?>

<div class="right1">
<form name="login" id="login" action="loginp.php" method="post">
<table border="1" align="center">
<tr>
<td colspan="2" align="center">Login Information</td>
</tr>
<?php if($_GET['msg']==1){?>
<tr>
<td colspan="2" align="center" style="color:red">Invalid Username/password</td>
</tr>
<?php }?>
<tr>
<td>User Name</td>
<td><input type="text" name="txtuname" id="txtuname" /></td>
</tr>
<tr>
<td>Password</td>
<td><input type="password" name="txtpassword" id="txtpassword" /></td>
</tr>
<tr>
<td colspan="2" align="center"><input type="submit" name="submit" value="Login" /></td>
</tr>
<tr>
<td colspan="2" align="left"><a href="registerinfo.php">New User Register here</a></td>
</tr>
<tr>
<td colspan="2" align="left"><a href="forgotpassword.php">Forgot Password?</a></td>
</tr>

</table>
</form>
</div>
<div class="clearfix"></div>
</div>
</div>

<?php include('footer.php');?>
</body>
</html>
