<?php
include('db.php');
$id=$_GET['id'];
$cname=$_POST['cname'];
$fname=$_FILES['cfile']['name'];
$path="bannerimages/".$fname;
move_uploaded_file($_FILES['cfile']['tmp_name'],$path);
$query="update category set category_name='$cname',category_banner= '$path' where category_id=$id;";
$result=mysql_query($query);
?>