<?php 

$na=$_POST['txtname'];
$em=$_POST['txtem'];
$co=$_POST['txtco'];
$comm=$_POST['comm'];
$con=mysql_connect('localhost','root','');
if(!$con){
 die('could not connect'.mysql_error());
}
mysql_select_db("crime_report",$con);
$qq="insert into contact(con_name,con_email,con_contact,con_comment)values('$na','$em',$co,'$comm')";
$ress=mysql_query($qq);
if($ress)
{
	header('location:contact.php?msg=1');
}
?>
