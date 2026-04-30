<?php
error_reporting('0');
include('db.php');
$q="select * from add_city";
$res=mysql_query($q);


?>
 <?php

include('db.php');
$q1="select * from add_area";
$res1=mysql_query($q1);


?>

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
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Crime Reporting System</title>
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
<?php
  if($_GET['ms']==1){?>
  <tr>
<td colspan="2" align="center" style="color:red;">Upload Successfully</td>
</tr>
  <?php }?>
<h1>Fill the following FIR details:</h1>
<form action="addfir.php" method="post" enctype="multipart/form-data">
<table>
<tr>
<td>first Name:</td><td><input type="text" placeholder="Enter Name" name="na" required></td>
</tr>
<tr>
<td>Middle Name:</td><td><input type="text" placeholder="Enter Middle Name" name="mid" required></td></tr>
<tr>
<td>last Name:</td><td><input type="text" placeholder="Enter last Name" name="la" required></td></tr>
<tr>
<td>Gender:</td><td><input type="radio" id="ml" name="ml" value="Male">Male
<input type="radio" id="ml" name="ml" value="Female">Female</td>
</tr>
<tr>
<td>Date of crime:</td><td><input type="text" placeholder="Enter Date of crime" name="date" required></td></tr>

<tr>
<td>Time of crime:</td><td><input type="text" placeholder="Enter Time of crime" name="Tm" required></td></tr>
<tr>
<td>
Address:</td><td><textarea placeholder="Enter Address" name="ad" required></textarea></td></tr>

<tr>
<td>City:</td><td><select name="cii">
<?php while($rrr=mysql_fetch_array($res))
{?>
<option><?php echo $rrr['city_name'];?></option>
<?php }?>
</select>
</td></tr>

<tr>
<td>Name of Area:</td><td><select name="ar">
<?php while($rrr1=mysql_fetch_array($res1))
{?>
<option><?php echo $rrr1['area_name'];?></option>
<?php }?>
</select>
</td></tr>
<tr>
<td>Pincode:</td><td><input type="text" placeholder="Enter Pincode" name="pin"  maxlength="6" required></td></tr>

<tr>
<td>Contact no:</td><td><input type="text" placeholder="Enter Contact" name="co" required maxlength="10" ></td></tr>

<tr>
<td>Email id:</td><td><input type="text" placeholder="Enter Email" name="email" required></td></tr>

<tr>
<td>Crime type:</td><td><select name="ty">
<option>Murder</option>
<option>Theft</option>
<option>Snaching</option>
</select></td></tr>

<tr>
<td>
Crime Location Address:</td><td><textarea placeholder="Enter Crime Location Address" name="add" required></textarea></td></tr>

<tr>
<td>Choose Id-Proof:</td><td><select name="pro">
<option>PAN card</option>
<option>Election Card</option>
<option>License Card</option>
</select>
</td></tr>


<tr>
<td>Number of Id-Proof:</td><td><input type="text" placeholder="Enter Number of Id-Proof" name="idpr" required></td></tr>


<tr>
<td>
Brief description of incident::</td><td><textarea placeholder="Enter Brief description" name="bf" required></textarea></td></tr>


<tr><td>
Photo of crime location:</td><td><input type="file" name="fo"></td></tr>
<tr>
<td colspan="2"><div class="ab"><input type="submit" value="Add"></div></td></tr>
</table>
</form><br>
<br>

</div>
<div class="clearfix"></div>
</div>
</div>

<?php include('footer.php');?>
</body>
</html>
