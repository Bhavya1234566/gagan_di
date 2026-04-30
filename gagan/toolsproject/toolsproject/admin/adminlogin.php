<?php
session_start();
$con=mysql_connect('localhost','root','');
if(!$con)
{
	die('Could not connect'.mysql_error());
}
mysql_select_db('toolsproject',$con);
$aname=$_POST['aname'];
$apass=$_POST['apass'];
$query="select * from admin where username='$aname' and password='$apass'";
$result=mysql_query($query);
$num=mysql_num_rows($result);

if($num>0)
{
	$row=mysql_fetch_array($result);
	$_SESSION['id']=$row['id'];
	$_SESSION['name']=$row['username'];
	header('location:home.php');
}
else
{
	header('location:index.php?msg=inval');
}
?>