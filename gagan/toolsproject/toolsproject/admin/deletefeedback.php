<?php 
include('db.php');
$id=$_GET['msg'];
$query="delete from users_feedback where id=$id";
$result=mysql_query($query);
if($result)
{
	header('location:feedbackdb.php');
}
?>