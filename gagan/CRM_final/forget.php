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
<form name="register" id="register" action="forgot.php"  method="post">
<table border="" align="center" width="60%">

<tr>
<td>User Email</td>
<td><input type="text" name="txtmail" id="txtmail" value="<?php echo $row['user_name'];?>" /></td>
</tr>

<tr>
<td colspan="2" align="center"><input type="submit" name="submit" value="Enter Email" /></td>
</tr></table>
</form>

</div>
<div class="clearfix"></div>
</div>
</div>

<?php include('footer.php');?>


</body>
</html>

