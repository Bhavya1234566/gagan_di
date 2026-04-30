<?php 
session_start();
include('admin/db.php');
$mail=$_POST['uname'];
$sque=$_POST['sque'];
$ans=$_POST['ans'];
$q="select password,fname,que,ans from profile where email='$mail'";
$r=mysql_query($q);
if($row=mysql_fetch_array($r))
{
if($row['que']==$sque && $row['ans']==$ans)
{
$to=$mail;
$subject="Forget password??";
$message="Dear".  $row['fname']."<br>Your Password is :".$row['password'];
header('location:forgotpass.php?msg=pass');
}

else
{
header('location:forgotpass.php?msg=wrng');
}
}
?>