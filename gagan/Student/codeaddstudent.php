<?php 
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->adminsession();
		//$uname=$_SESSION['uname'];
	//$pass=$_SESSION['pass'];
	echo $_POST[course_id];
	$target_path="upload/";
	$target_path=$target_path.basename($_FILES['uploadedfile']['name']);
	if(move_uploaded_file($_FILES['uploadedfile']['tmp_name'],$target_path))
	{
	
		//include('lib/dbconn.php');
		//include('lib/dbselect.php');
		//$dbconn = new dbconn();
		//$dbconn->dbconnection("localhost","root","","student");

		$sql="INSERT INTO student1(roll_no,st_name,father_name,mother_name,age,sex,addres,city,state,pin,mobile,email,password,course_id,sem_id,status,uploadedfile) VALUES ('$_POST[roll_no]','$_POST[st_name]','$_POST[father_name]','$_POST[mother_name]','$_POST[age]','$_POST[sex]','$_POST[addres]','$_POST[city]','$_POST[state]','$_POST[pin]','$_POST[mobile]','$_POST[email]','$_POST[password]','$_POST[course_id]','$_POST[sem_id]','$_POST[status]','$target_path')";
	
	mysql_query($sql);	
	header('location:viewstudent.php?submit=1');	
	}
	//else
	//{
	//	echo "<div align='center'>There was error in uploadeing the file</div>";
	//}
	
?>	

<?php 

/*
	$uname= $_SESSION['uname'];
	
	$allowedexts = array("jpg","jpeg","gif");// 
	//echo $extension = end(explode(".",$_FILES["uploadedfile"]["name"]));
	
		if((( $_FILES["uploadedfile"]["type"]=="image/gif") || ( $_FILES["uploadedfile"]["type"]=="image/jpg") || ( $_FILES["uploadedfile"]["type"]=="image/jpeg") && ( $_FILES["uploadedfile"]["size"] < 200000) && in_array($extension,$allowedexts))))
		{
			if($_FILES["uploadedfile"]["error"]>0)
				{
					echo "Error:" . $_FILES["uploadedfile"]["error"] . "<br/>";
				}
			else
				{
					echo "Upload:". $_FILES["uploadedfile"]["name"]. "<br/>" ;
					echo "Type:". $_FILES["uploadedfile"]["type"]. "<br/>";
					echo "Size:". ($_FILES["uploadedfile"]["size"]/1024)."KB <br>";
					echo "Stored in:". $_FILES["uploadedfile"]["tmp_name"];
				
				}	
		
			if(file_exists("upload/".$_FILES["uploadedfile"]["name"]))
				{
					echo $_FILES["uploadedfile"]["name"]. "Already Exist";
				}
			else
				{
					include('lib/dbconn.php');
					$dbconn = new dbconn();
					$dbconn->dbconnection("localhost","root","","student");

					move_uploaded_file($_FILES["uploadedfile"]["tmp_name"],"upload/".$_FILES["uploadedfile"]["name"]);
					
					$sql="INSERT INTO student1(roll_no,st_name,father_name,mother_name,age,sex,addres,city,state,pin,mobile,email,password,course_id,sem_id,status,uploadedfile) VALUES ('$_POST[roll_no]','$_POST[st_name]','$_POST[father_name]','$_POST[mother_name]','$_POST[age]','$_POST[sex]','$_POST[addres]','$_POST[city]','$_POST[state]','$_POST[pin]','$_POST[mobile]','$_POST[email]','$_POST[password]','$_POST[course_id]','$_POST[sem_id]','$_POST[status]','$target_path')";

					echo "Stored in:"."upload/".$_FILES["uploadedfile"]["tmp_name"];
				
				}		
		
		}
		else
			{
				echo "Invalid File ";
			
			}
	*/

?>