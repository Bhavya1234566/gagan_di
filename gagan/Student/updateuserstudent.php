
<?php
	session_start();
		if(empty($_SESSION['st_name']))
		{
		header('location:userlogin.php');
		}
		
		//$uname=$_SESSION['st_name'];
		//$pass=$_SESSION['password'];
		 $reg_no = $_POST['reg_no'];
		//echo "reg no".$reg_no;
		include('lib/dbconn.php');
		$dbconn = new dbconn();
		$dbconn->dbconnection("localhost","root","","student");
		
		echo $sql="update student1 set addres='$_POST[addres]',city='$_POST[city]',state='$_POST[state]',pin='$_POST[pin]',mobile='$_POST[mobile]',email='$_POST[email]' WHERE reg_no='$_POST[reg_no]'";
		
	if(!mysql_query($sql))
		{
	 		die('Error:'.mysql_error());
		}
	else
		{
		header('Location:useraddress.php?submit=1');
		//	echo" 1 Record Updated ";
		//echo"<a href='viewstudent.php'> Goback </a>";
		}
		
mysql_close();

?>


<?php 
	session_start();
	if(empty($_SESSION['st_name']))
	{
		header('location:userlogin.php');
	}
//	$uname=$_SESSION['st_name'];
	//$pass=$_SESSION['password'];
	$reg_no = $_POST['reg_no'];
	
	$target_path="upload/";
	$target_path=$target_path.basename($_FILES['uploadedfile']['name']);
	if(move_uploaded_file($_FILES['uploadedfile']['tmp_name'],$target_path))
	{
	
		include('lib/dbconn.php');
		include('lib/dbselect.php');
		//$dbconn = new dbconn();
		//$dbconn->dbconnection("localhost","root","","student");
		//mysql_connect("localhost","root","");
	
	//mysql_select_db("student");
	
	echo $sql="update student1 set addres='$_POST[addres]',city='$_POST[city]',state='$_POST[state]',pin='$_POST[pin]',mobile='$_POST[mobile]',email='$_POST[email]',password='$_POST[password]',uploadedfile='$target_path' WHERE reg_no='$_POST[reg_no]'";
	
	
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
	
	header('location:codeuserlogin.php?submit=1');
	//echo"Updated";
	//echo"<a href='addstud.php'> Go Back </a>";	
	
	}
	//else
	//{
	//	echo "<div align='center'>There was error in uploadeing the file</div>";
	//}
	
?>	
