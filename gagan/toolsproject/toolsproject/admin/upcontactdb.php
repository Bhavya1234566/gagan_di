<?php
include('db.php');
$ad=$_POST['adrs'];
$c=$_POST['city'];
$s=$_POST['state'];
$cntry=$_POST['cntry'];
$email=$_POST['email'];
$phn=$_POST['phn_no'];
$q="update contact_info set address='$ad',city='$c',state='$s',country='$cntry',email='$email',phn_no='$phn'";
$result=mysql_query($q);
if($result)
{
	header('location:contact.php');
}
?>