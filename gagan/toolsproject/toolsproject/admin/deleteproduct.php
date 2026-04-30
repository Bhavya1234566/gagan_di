<?php 
include('db.php');
$pid=$_GET['pid'];
$query="delete from product where product_id=$pid";
$result=mysql_query($query);
if($result)
{
	header('location:viewproduct.php');
}
?>