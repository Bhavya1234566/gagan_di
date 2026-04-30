<?php
session_start(); 
error_reporting('0');
$aa=$_SESSION['name'];
$con=mysql_connect('localhost','root','');
if(!$con){
 die('could not connect'.mysql_error());
}
mysql_select_db("crime_report",$con);
$qq="select * from tbl_user where user_name='$aa'";
$ress=mysql_query($qq);
$row=mysql_fetch_array($ress);
?>
<html
><head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Crime Repporting</title>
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

<table border="1" align="center" width="60%">
<tr>
<td  colspan="3" align="left">Welcome:<?php echo $_SESSION['name'];?><img src="upload/<?php echo $row['user_photo'];?>" width=50 align=right></td>
</tr>
<tr>
<td  align="left"><a href="myaccount.php">My Account</a></td>
<td><a href="changepassword.php">Change Password</a></td>
<td><a href="fir.php">FIR Register</a></td>
<td><li><a href="missing.php">Missing Citizen</a></li></td>
<td><a href="logout.php">logout</a></td>

</table>

<form name="changepassword" id="changepassword" action="changepasswordinfo.php" method="post">
<table border="1" align="center" width="50%">
<tr>
<td colspan="2" align="center">Change Password</td>
</tr>
<?php
  if($_GET['msg']==1){?>
  <tr>
<td colspan="2" align="center" style="color:red;">Wrong Old Password </td>
</tr>
  <?php }
?>
<?php
  if($_GET['msg']==2){?>
  <tr>
<td colspan="2" align="center" style="color:red;">Password Changed Successfully </td>
</tr>
  <?php }
?>
<tr>
<td>Old Password</td>
<td><input type="text" name="txtoldpassword" id="txtoldpassword" value="<?php echo $row['user_password'];?>" />
</td>
</tr>
<tr>
<td>New Password</td>
<td><input type="text" name="txtnewpassword" id="txtnewpassword" />
</td>
</tr>

<tr>
<td>Confirm New  Password</td>
<td><input type="text" name="txtconnewpassword" id="txtconnewpassword" />
</td>
</tr>
<tr>
<td colspan="2" align="center"><input type="submit" name="submit" value="ChangePassword" /></td>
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
