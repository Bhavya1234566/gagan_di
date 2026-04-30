<?php
include('db.php');
$cc=$_POST['ci'];
$qq="update  add_city  set city_name='$cc' where city_id=".$_REQUEST['xx'];
$res=mysql_query($qq);
if($res)
	
	{
		header('location:viewcity.php?msg=2');
	}
?>