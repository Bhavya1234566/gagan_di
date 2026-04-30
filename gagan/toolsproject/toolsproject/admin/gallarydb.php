<?php
include('db.php');
$q="select * from product where add_2_gallery='yes'";
$result=mysql_query($q);
$row=mysql_fetch_array($result);
echo $row;
?>