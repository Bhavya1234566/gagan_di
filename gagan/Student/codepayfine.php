<?php
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->usersession();
	
	$reg_no=$_REQUEST['reg_no'];
	$roll_no=$_REQUEST['roll_no'];
	$st_name=$_REQUEST['st_name'];
	$sem_id=$_REQUEST['sem_id'];
	$pay_fine=$_REQUEST['pay_fine'];
	$pay_date=$_REQUEST['pay_date'];
	
	$sql="insert into payment(reg_no,roll_no,st_name,sem_id,pay_fine,pay_date) values('$reg_no','$roll_no','$st_name','$sem_id','$pay_fine','$pay_date')";
	

//	$sql2("delete from classes where reg_no='".$reg_no."'");
	
	if(!mysql_query($sql))
	{
		die('Error:'.mysql_error());
	}
	
//	else
//	{
//		header('Location:userlogin.php');
//	}
?>

<?php 
	
	$reg_no=$_REQUEST['reg_no'];
	
	$sql2="update fine set status='0',fine='0',rel_days='0' where reg_no='$reg_no'";
	
	if(!mysql_query($sql2))
	{
		die('Error:'.mysql_error());				
	}
	else
	{
		header('Location:userlogin.php');	
	}

?>