<?php 
include('db.php');
$id=$_GET['id'];
$query="delete from category where category_id=$id";
$result=mysql_query($query);
if($result)
{
	header('location:viewcategory.php');
}
?>