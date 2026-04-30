<?php
 session_start();
$con=mysql_connect('localhost','root','');
if(!$con){
 die('could not connect'.mysql_error());
}
mysql_select_db("crime_report",$con);
$username=$_POST['txtuname'];
$pasword=$_POST['txtpassword'];
$query="select * from tbl_user where user_name='$username' and user_password='$pasword'";


$result=mysql_query($query);
$num=mysql_num_rows($result);
if($num>0){
 $row=mysql_fetch_array($result);
 $_SESSION['id']=$row['user_id'];
  $_SESSION['ph']=$row['user_photo'];
 $_SESSION['name']=$row['user_name'];
 header('location:welcome.php');

}
else{
 header('location:login.php?msg=1');
}
?>