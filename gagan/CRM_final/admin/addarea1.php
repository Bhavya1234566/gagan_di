<?php
include('db.php');
$ci=$_POST['ar'];
$pi=$_POST['pin'];

$qq="insert into add_area(area_name,area_pin)values('$ci',$pi)";
$res=mysql_query($qq);
if($res)
{
	header('location:viewarea.php');
}

?>