<?php
session_start(); 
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

<table border="1" align="center" width="80%">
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


</div>
<div class="clearfix"></div>
</div>
</div>

<?php include('footer.php');?>


</body>
</html>
