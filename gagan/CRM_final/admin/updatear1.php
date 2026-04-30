<?php
include('db.php');
$cc=$_POST['ar'];
$pp=$_POST['pin'];
$qq="update  add_area set area_name='$cc' , area_pin='$pp' where area_id=".$_REQUEST['xx'];
$res=mysql_query($qq);
if($res)
	
	{
		header('location:viewarea.php?msg=2');
	}
?>