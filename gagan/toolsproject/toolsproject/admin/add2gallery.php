<?php 
$pid=$_GET['pid'];
$gal="yes";
include('db.php');
$q="update product set add_2_gallery='$gal' where product_id=$pid";
$re=mysql_query($q);
if($re)
{
	header('location:viewproduct.php');
}
?>