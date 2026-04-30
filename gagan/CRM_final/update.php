<?php 

session_start();
$con=mysql_connect('localhost','root','');
if(!$con){
 die('could not connect'.mysql_error());
}
mysql_select_db("crime_report",$con);
$name=$_POST['txtuname'];
$email=$_POST['txtmail'];
$password=$_POST['txtpassword'];
$address=$_POST['txtaddress'];
$city=$_POST['txtcity'];
$ph=$_POST['txtph'];
$uid=$_SESSION['id'];
$query="update tbl_user set user_name='$name',user_email='$email', user_contact='$ph',user_address='$address',user_city='$city' where user_id='$uid'";


$result=mysql_query($query);
 if($result){
  header('location:myaccount.php?msg=1');
 }
 ?>