<?php 
include(admin/db.php);
session_start();
$user=$_SESSION['id'];
$quantity=0;
if($user!='')
{
	$sql="select quantity from cart where user_email='$user'";
	$result=mysql_query($sql);
	while($row=mysql_fetch_array($result))
	{
		$quantity=$quantity+$row['quantity'];
	}
}
?>