<?php
$q=$_GET["q"];
include('db.php');
$sql="select * from product where product_name='".$q."'";

$result = mysql_query($sql);
$r=mysql_num_rows($result);
if($r>0)
{
	echo "Product already exits";
}

mysql_close($con); 
?>