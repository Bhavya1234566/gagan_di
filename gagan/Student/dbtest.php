<?php
include('dbconn.php');
$dbco=new dbcon();
$dbcon->dbconn('localhost','root',' ','test');
print_r($dbcon);


?>



