<?php
include('db.php');
$cname=$_POST['cname'];
$fname=$_FILES['cfile']['name'];
$temp=$_FILES['cfile']['tmp_name'];
$path="bannerimages/".$fname;
move_uploaded_file($_FILES['cfile']['tmp_name'],$path);
$query="insert into category(category_name,category_banner) values('$cname','$path')";
$result=mysql_query($query);
if($result)
{
	header('location:addcategory.php');
}
?>