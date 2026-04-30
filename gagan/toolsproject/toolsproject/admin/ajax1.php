<?php
$q=$_GET["q"];
include('db.php');
$sql="select * from category where category_name='".$q."'";

$result = mysql_query($sql);
$r=mysql_num_rows($result);
if($r>0)
{
	echo "Category name already exits";
	
}

mysql_close($con); 
?>