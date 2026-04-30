<?php

	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->usersession();
	
//	$uname=$_SESSION['st_name'];
	//$pass=$_SESSION['password'];
	$reg_no = $_POST['reg_no'];
	
	
	$dbconn->query("SELECT DATEDIFF( CURRENT_DATE(),fine_date)DAY , fine,rel_days,status FROM fine WHERE reg_no =".$rowstu['reg_no']);
	$row1=$dbconn->fetchArray();
	
	
	$target_path="upload/";
	$target_path=$target_path.basename($_FILES['uploadedfile']['name']);
	if(move_uploaded_file($_FILES['uploadedfile']['tmp_name'],$target_path))
	{
	
		//include('lib/dbconn.php');
		//include('lib/dbselect.php');
		//$dbconn = new dbconn();
		//$dbconn->dbconnection("localhost","root","","student");
		//mysql_connect("localhost","root","");
	
	//mysql_select_db("student");
	
	$sql="update student1 set uploadedfile='$target_path' WHERE reg_no='$_POST[reg_no]'";
	
	
	// echo $sql="update student1 set(addres,city,state,pin,mobile,email,password,uploadedfile) VALUES ('$_POST[addres]','$_POST[city]','$_POST[state]','$_POST[pin]','$_POST[mobile]','$_POST[email]','$_POST[password]','$target_path') where reg_no='$_POST[reg_no]'";
/*	
	if(!mysql_query($sql))
	{
	 die('Error:'.mysql_error());
	}
	else
	{
	//header('location:addCourse.php?submit=1');
	echo" 1 Record Added ";
	echo"<a href='addstud.php'> Goback </a>";

	}
*/
	
	
	mysql_query($sql);
	
	header('location:codeuserlogin.php?reg_no='.$reg_no.'&status='.($row1['status'])."&fine=".($row1['fine']));
	//echo"Updated";
	//echo"<a href='addstud.php'> Go Back </a>";	
	
	}
	//else
	//{
	//	echo "<div align='center'>There was error in uploadeing the file</div>";
	//}
	
?>	
