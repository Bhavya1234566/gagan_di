<?php
session_start();
$con=mysql_connect('localhost','root','');
if(!$con){
 die('could not connect'.mysql_error());
}
mysql_select_db("crime_report",$con);
$mail=$_POST['txtmail'];
$query="select * from tbl_user where user_email='$mail'";

$result=mysql_query($query);
$row=mysql_fetch_array($result);
$to=$mail;
$subject="Forgot password";
$message='<table border="1" align="Center" width="50%">
  <tr>
  <td>Dear'.$row['user_name'].'</td>
  </tr>
  <tr>
  <td>You password has been send to you are email. please check your email</td>
  </tr>
  <tr>
  <td>You are  password  is='.$row['user_password'].'</td>
  </tr>
  
  </table>';
 
  @mail($to,$subject,$message);
  header('location:login.php');
?>