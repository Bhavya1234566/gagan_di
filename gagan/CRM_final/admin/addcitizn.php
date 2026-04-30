<?php
include('db.php');
$na=$_POST['na'];
$mi=$_POST['mid'];
$la=$_POST['la'];
$ge=$_POST['ma'];
$add=$_POST['ad'];
$ciy=$_POST['cii'];
$cu=$_POST['clu'];
$ag=$_POST['ag'];

$dat=$_POST['date'];

$photo=$_FILES['fi']['name'];
$temp=$_FILES['fi']['tmp_name'];
$path="missingpic/".$photo;
move_uploaded_file($_FILES['fi']['tmp_name'],$path);

$qq="insert into missing(miss_first,miss_mid,miss_last,miss_age,gander,address,special_clue,miss_photo,city_name,miss_date)values('$na','$mi','$la',$ag,'$ge','$add','$cu','$photo','$ciy','$dat')";
$res=mysql_query($qq);
if($res)
{
	header('location:missing_citizen.php?ms=1');
}

?>