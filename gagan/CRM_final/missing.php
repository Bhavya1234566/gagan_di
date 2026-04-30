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

$rrr="select * from missing";
$rp=mysql_query($rrr);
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
<?php while($re=mysql_fetch_array($rp))
{?>
<div>
<div style="float:left;margin-right:30px;"><img src="admin/missingpic/<?php echo $re['miss_photo'];?>" width=70 style="margin:20px 0px 0px 0px;"></div>
<div><h4>Name:<?php echo $re['miss_first']." ".$re['miss_last'];?></h4></div>
<div>Age:<?php echo $re['miss_age'];?></div>
<div>Gender:<?php echo $re['gander'];?></div>
<div>Date of Missing: <?php echo $re['miss_date'];?></div>
<div>special clue:<?php echo $re['special_clue'];?></div>
<div><a href="readmore.php?aa=<?php echo $re['miss_id'];?>" style="margin:0px 0px 0px 400px;">Read More</a>
</div>
</div>
<hr>
<?php }?>


</div>
<div class="clearfix"></div>
</div>
</div>

<?php include('footer.php');?>
</body>
</html>
