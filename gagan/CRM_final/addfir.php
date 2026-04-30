<?php 

$na=$_POST['na'];
$mid=$_POST['mid'];
$la=$_POST['la'];
$gen=$_POST['ml'];
$dt=$_POST['date'];
$Tm=$_POST['Tm'];
$add=$_POST['ad'];
$cit=$_POST['cii'];
$are=$_POST['ar'];
$pi=$_POST['pin'];
$cc=$_POST['co'];
$emi=$_POST['email'];
$cty=$_POST['ty'];
$loc=$_POST['add'];
$pro=$_POST['pro'];
$nu=$_POST['idpr'];
$bf=$_POST['bf'];
$pho=$_FILES['fo']['name'];
$path="FIRIMAGES/".$pho;
move_uploaded_file($_FILES['fo']['tmp_name'],$path);
$con=mysql_connect('localhost','root','');
if(!$con){
 die('could not connect'.mysql_error());
}
mysql_select_db("crime_report",$con);

$qq="insert into fir(fir_first,fir_mid,fir_last,fir_gender,fir_date,fir_time,fir_add,fir_city,fir_area,fir_pin,fir_cont,fir_email,fir_ctype,fir_cmlocation,fir_idp,	fir_prfno,fir_brief,fir_photo)values('$na','$mid','$la','$gen','$dt','$Tm','$add','$cit','$are',$pi,$cc,'$emi','$cty','$loc','$pro',$nu,'$bf','$pho')";
$ress=mysql_query($qq);
if($ress)
{
	header('location:fir.php?msg=1');
}
?>
