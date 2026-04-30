<?php
session_start();
$con=mysql_connect('localhost','root','');
if(!$con){
 die('could not connect'.mysql_error());
}
mysql_select_db("crime_report",$con);
$oldpassword=$_POST['txtoldpassword'];
$newpassword=$_POST['txtnewpassword'];
$uid=$_SESSION['id'];
$query="select * from tbl_user where user_password='$oldpassword'";

$result=mysql_query($query);
$num=mysql_num_rows($result);
 if($num>0){
  $query="update  tbl_user set user_password='$newpassword' where user_id='$uid'";

  
  $reuslt=mysql_query($query);
   header('location:changepassword.php?msg=2');
 }
  else{
   header('location:changepassword.php?msg=1');
  }
?>