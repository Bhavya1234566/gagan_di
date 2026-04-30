<?php 
error_reporting('0');

session_start();
$con=mysql_connect('localhost','root','');
if(!$con){
 die('could not connect'.mysql_error());
}
mysql_select_db("crime_report",$con);
$uid=$_SESSION['id'];
$query="select * from tbl_user where user_id='$uid'";
$result=mysql_query($query);
$row=mysql_fetch_array($result);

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


<form name="register" id="register" action="update.php"  method="post">

<table border="" align="center" width="60%">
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
<table border="1" align="center" width="60%">
<tr>
<td colspan="2" align="center">User Information</td>
</tr>
<?php if($_GET['msg']==1){?>
<tr>
<td colspan="2" align="center" style="color:red">Record Update Successfully</td>
</tr>
<?php }?>
<tr>
<td>User Name</td>
<td><input type="text" name="txtuname" id="txtuname" value="<?php echo $row['user_name'];?>" /></td>
</tr>
<tr>
<td>Email Address</td>
<td><input type="text" name="txtmail" id="txtmail"  value="<?php echo $row['user_email'];?>"/></td>
</tr>

<!--<tr>
<td>Password</td>
<td><input type="password" name="txtpassword" id="txtpassword" /></td>
</tr>-->
<tr>
<td>Address</td>
<td><input type="text" name="txtaddress" id="txtaddress"  value="<?php echo $row['user_address'];?>" /></td>
</tr>
<tr>
<td>City</td>
<td><input type="text" name="txtcity" id="txtcity"  value="<?php echo $row['user_city'];?>" /></td>
</tr>
<tr>
<td>Pincode</td>
<td><input type="text" name="txtcity" id="txtcity"  value="<?php echo $row['user_pin'];?>" maxlength=6/></td>
</tr>
<tr>
<td>Phone</td>
<td><input type="text" name="txtph" id="txtph"  value="<?php echo $row['user_contact'];?>" maxlength=10 /></td>
</tr>
<tr>
<td colspan="2" align="center"><input type="submit" name="submit" value="update" /></td>
</tr></table>
</form>

</div>
<div class="clearfix"></div>
</div>
</div>

<?php include('footer.php');?>


</body>
</html>
