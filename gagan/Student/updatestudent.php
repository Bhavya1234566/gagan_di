<?php
	session_start();
	if(empty($_SESSION['uname']))
	{
		header('location:admin.php');
	}
	
		//$uname=$_SESSION['uname'];
		 $reg_no = $_GET['reg_no'];
		echo "reg no".$reg_no;
		include('lib/dbconn.php');
		include('lib/dbselect.php');
//		$dbconn = new dbconn();
//		$dbconn->dbconnection("localhost","root","","student");
		
		echo $sql="update student1 set roll_no='$_GET[roll_no]', st_name='$_GET[st_name]',father_name='$_GET[father_name]',mother_name='$_GET[mother_name]',age='$_GET[age]',sex='$_GET[sex]',addres='$_GET[addres]',city='$_GET[city]',state='$_GET[state]',pin='$_GET[pin]',mobile='$_GET[mobile]',email='$_GET[email]',password='$_GET[password]',course_id='$_GET[course_id]',sem_id='$_GET[sem_id]',status='$_GET[status]' WHERE reg_no='$_GET[reg_no]'";
		
	if(!mysql_query($sql))
		{
	 		die('Error:'.mysql_error());
		}
	else
		{
		header('Location:viewstudent.php?submit=1');
		//	echo" 1 Record Updated ";
		//echo"<a href='viewstudent.php'> Goback </a>";
		}
mysql_close();


?>