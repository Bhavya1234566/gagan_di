<?php
include('admin/db.php');
$sn=$_POST['fname'];
$email=$_POST['femail'];
$pno=$_POST['fphn'];
$cmnt=$_POST['fcmnt'];
$q="insert into users_feedback(sender_name,email,phn_no,comment) values('$sn','$email','$pno','$cmnt')";
$result=mysql_query($q);
if($result)
{
	header('location:contactus.php?msg=feed');
}
else
{
	header('location:contactus.php?msg==nfeed');
}
?>