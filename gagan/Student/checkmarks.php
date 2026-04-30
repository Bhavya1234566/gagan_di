<?php
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->adminsession();
	
	//$uname=$_SESSION['uname'];
	$reg_no=$_GET['reg_no'];
	//echo $reg_no;
	//include('lib/dbconn.php');
	//include('lib/dbselect.php');
	//$dbconn = new dbconn();
	//$dbconn->dbconnection("localhost","root","","student");
	$dbconn->query("select * from marks where reg_no=$reg_no");
	
	$row=$dbconn->fetchArray();
	
?>		


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Student Information System</title>
<link rel="stylesheet" type="text/css" href="css/style.css" />

<style type="text/css">
<!--
.style4 {
	font-family: "Times New Roman", Times, serif;
	font-size: 12px;
}
.style5 {color: #6D3636}
.style13 {font-family: "Times New Roman", Times, serif; font-size: 18px; color: #6D3636;}
.style14 {font-size: 18px; font-family: "Times New Roman", Times, serif;}
-->
</style>
</head>

<body>
<form action="codeaddmarks.php" method="get" enctype="multipart/form-data" name="form1" id="form1">
  <div id="main">
    <div id="wrapper">
      <div id="container">
        <!-- header start -->
		<div id="header">
			<div id="headleft">
				<img src="images/images.jpg" />
			</div>		
			<div id="headcon">
       		  <label> 
                	Student Management System
       		  </label>
		  	</div>
			<div id="headrite">
				<label> Help Teachers to Manage Student Records.... </label>
			
			</div>
			
			<div align='right'>
				<a href=adminlogoutin.php><font color='white'> Logout </font></a>
			</div>
			
			
        </div>
		<!-- Header Ends -->

		<!-- Content Starts -->
			<div id="content">
					
					<div id='contmenu'>
									 <ul class='m-list'> 
										<li><a href='viewstudent.php' class='style3'> Student </a> </li>
										<li><a href='viewcourse.php' class='style3'> Course  </a></li>
										<li><a href='viewclass.php' class='style3'> Class </a></li>				
										<li><a href='viewsubject.php' class='style3'>Subject </a></li>					
									</ul>
									
					</div>
				</div>	
					<!-- <div align='left' id='allmenu'>
						 <ul id='ul' name='menu'> 
							<li><a href='viewstudent.php' class='style3'> Student </a> </li>
							<li><a href='viewcourse.php' class='style3'> Course </a></li>
							<li><a href='viewclass.php' class='style3'> Class </a></li>	
							<li><a href='viewsubject.php' class='style3'> Subject </a></li>					
						</ul>	
					</div>
					
					-->
           	  <div id="contstudent">
				<div id="conttextup">
						<label>  -----Marks Details-----  </label>
				</div>
				  	
				    <div id="contbox" >
					<div id="div2">
                        <p>
                          <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          &nbsp;
                          </label> 
						 </p> 
					</div>
				    
                        

<?php

	$count=0;
	//$dbconn = new dbconn();
	//$dbconn->dbconnection("localhost","root","","student");
	$result=mysql_query("select * from marks where reg_no=$reg_no");
	while($count<=mysql_fetch_array($result))
	{
		$count++;
	}
	//echo"<div align='center'><b> Total number of Records </b>".$count."</div><br/><br/>";
	
		$dbconn->query("select * FROM marks where reg_no=$reg_no ORDER BY exam_period ASC");
		echo"<table border='1' align='center'>
								<tr bgcolor='#6D3636'>";
						echo"<th > <font color='white'>Student Name  </font></th>";
						echo"<th > <font color='white'>Roll No  </font></th>";
						echo"<th > <font color='white'>Class  </font></th>";
								
						echo"<th > <font color='white'>Subject Name  </font></th>";
						echo"<th > <font color='white'>Marks</font></th>";
						echo"<th > <font color='white'>Internal Marks</font></th>";
						echo"<th> <font color='white'>Exam period</font></th>";
						
						echo"</tr>";
				
					while($row=$dbconn->fetchArray())
						{	
							
							echo"<tr>";
							echo"<td>".$row['st_name']."</td>";
							echo"<td>".$row['roll_no']."</td>";
							echo"<td>".$row['sem_id']."</td>";
							echo"<td>".$row['sub_code']."</td>";
							echo"<td>".$row['marks1']."</td>";
							echo"<td>".$row['internalmarks']."</td>";
							echo"<td>".$row['exam_period']."</td>";
							echo"</tr>";
							
						}
					
			echo"</table><br/>";
			echo"<table align='center'>";
		
		mysql_close();	

?>	
				    </div>
					  
			    </div>

           				
				  
			
		<!-- Content Ends -->
		
		<!-- Footer Starts -->
		
		<!-- Footer Ends -->			
				
      </div>
    </div>
  </div>

</form>
</body>
</html>
	
