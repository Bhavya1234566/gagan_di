<?php
$q=$_GET["q"];

$con=mysql_connect('localhost','root','');
if (!$con)
  {
  die('Could not connect: ' . mysql_error());
  }

mysql_select_db("toolsproject", $con);

$sql="select * from profile where email = '".$q."'";

$result = mysql_query($sql);
$r=mysql_num_rows($result);
if($r>0)
{
	echo "User name already exits";
	
	
}

mysql_close($con); 
?>