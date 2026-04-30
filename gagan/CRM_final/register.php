<?php
$con=mysql_connect('localhost','root','');
if(!$con){
 die('could not connect'.mysql_error());
}
mysql_select_db("crime_report",$con);

$photo=$_FILES['photo']['name'];
$temp=$_FILES['photo']['tmp_name'];
$path="upload/".$photo;
move_uploaded_file($_FILES['photo']['tmp_name'],$path);

$name=$_POST['txtuname'];
$mid=$_POST['txtmiuname'];
$la=$_POST['txtlauname'];
$pin=$_POST['txtpin'];
$cont=$_POST['txtcon'];
$email=$_POST['txtmail'];
$gen=$_POST['123'];
$password=$_POST['txtpassword'];
$address=$_POST['txtaddress'];
$city=$_POST['txtcity'];
$query="insert into tbl_user set user_gend='$gen',user_photo='$photo', user_name='$name',user_mid='$mid', user_last='$la',user_email='$email',user_password='$password',user_contact=$cont,user_address='$address',user_city='$city',user_pin='$pin'";
$result=mysql_query($query);
 if($result){
  header('location:login.php');
 }
?>