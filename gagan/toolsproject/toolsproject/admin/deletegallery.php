<?php 
$pid=$_GET['id'];
$gal="no";
include('db.php');
$q="update product set add_2_gallery='$gal' where product_id=$pid";
$re=mysql_query($q);
if($re)
{
	header('location:viewproduct.php');
}
?>