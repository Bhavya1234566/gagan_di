
<?php	
	
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->adminsession();
	
	$uname=$_SESSION['uname'];
	$un=$_GET['uname'];
	//$dbconn = new dbconn();
	//$dbconn->dbconnection("localhost","root","","student");
	
	$result=mysql_query("select * from login where uname='$un'");
	$row=mysql_fetch_array($result);

//	$count=0;
//	while($row = mysql_fetch_array($result))
//	{
//		$count=1;
//	}
	
//	if($count==1)
//	{ 	 
//	 $_SESSION['uname']=$uname;
//		
 
		echo"<html>
			<head>
			
			<title>Student Information System</title>
			<link rel='stylesheet' type='text/css' href='css/style.css' />
			
			<style type='text/css'>
			<!--
			.style3 {color: #6D3636}
			-->
			</style>
			</head>
			
			<body>
			<form id='form1' name='form1' method='post' action=''>
			  <div id=main'>
				<div id='wrapper'>
				  <div id='container'>
					
					<!-- header start -->
					<div id='header'>
						<div id='headleft'>
							<img src='images/images.jpg' />
						</div>
								
						<div id='headcon'>
						  <label> 
								Student Management System
						  </label>
						</div>
						<div id='headrite'>
							<label> Help Teachers to Manage Student Records.... </label>
						</div>
						<div align='right'>
							<a href=adminlogoutin.php><font color='white'> Logout </font></a>
						</div>
						
					</div>
					<!-- Header Ends -->
			
					<!-- Content Starts -->
						<div id='content'>
							<div id='contmenu'>
									 <ul class='m-list'> 
										<li><a href='viewstudent.php' class='style3'>Student </a> </li>
										<li><a href='viewcourse.php' class='style3'> Course  </a></li>
										<li><a href='viewclass.php' class='style3'> Class </a></li>				
										<li><a href='viewsubject.php' class='style3'>Subject </a></li>					
									</ul>
									
								</div>
						
						  
						</div> 
					<!-- Content Ends -->
					
					<!-- Footer Starts -->
						<div id='footer'>
							<div id='ftext'>
								<label> &copy;  Copyright @ 2016 </label>
							</div>
						
						</div>
					
					<!-- Footer Ends -->			
							
				  </div>
				</div>
			  </div>
			
			</form>
			</body>
			</html>";				
//	}
	
//	else 			
//	{
//		header('Location:admin.php?submit=1');				
//	}
//mysql_close();
?>