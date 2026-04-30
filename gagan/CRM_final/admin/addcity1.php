<?php
include('db.php');
$ci=$_POST['ci'];

$qq="insert into add_city(	city_name)values('$ci')";
$res=mysql_query($qq);
if($res)
{
	header('location:viewcity.php');
}

?>