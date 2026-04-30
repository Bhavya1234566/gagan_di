<?php 
 	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->adminsession();
	
	$reg_no=$_GET['reg_no']; 
	//echo "<br>".$reg_no;
	$roll_no=$_GET['roll_no'];
	//echo "<br>".$roll_no;
	$st_name=$_GET['st_name'];
	//echo "<br>".$st_name;
	$sem_id=$_GET['sem_id'];
	//echo "<br>".$sem_id;
	$fine=$_GET['fine'];
	$fine_date=$_GET['fine_date'];
	$rel_days=$_GET['rel_days'];
	$status=$_GET['status'];
	
	//$exam=$_GET['exam_period'];
	//echo "<br>".$exam;
	
	//$sub_code=$_GET['sub_code'];
	//echo "<br>".$sub_code;
	//$marks1=$_GET['marks1'];
	//echo "<br>".$marks1;
	//$internalmarks=$_GET['internalmarks'];
	
 	//$course= $_['course_id'];
	//$desc=$_['course_desc'];
	//include('lib/dbconn.php');
	//include('lib/dbselect.php');
	//$dbconn = new dbconn();
	//$dbconn->dbconnection("localhost","root","","student");

	 $sql="insert into fine(reg_no,roll_no,st_name,sem_id,fine,rel_days) values('$reg_no','$roll_no','$st_name','$sem_id','$fine','$rel_days')";
	
	
	if(!mysql_query($sql))
	{
	 die('Error:'.mysql_error());
	}
	else
	{
	header('Location:viewstudent.php?submit=1');
	//echo" 1 Record Added ";
	//echo"<a href='a.php'> Goback </a>";

	}
  mysql_close();	

?>
