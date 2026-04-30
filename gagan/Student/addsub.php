<?php
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->adminsession();
	$dbconn->query("select * from course");	
	
	
	
?>




<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Student Information System</title>
<link rel="stylesheet" type="text/css" href="css/style.css" />

<style type="text/css">
<!--
.style4 {font-size: 36px}
.style5 {font-size: 24px}
-->
</style>
<script type="text/javascript">
function checkval()
{
	if(document.forms["form1"]["sub_code"].value=="")
	{
		alert("Please Fill Subject Name/Code");
		return false;
	}
	if(document.forms["form1"]["sb_desc"].value=="")
	{
		alert("Please Fill Subject Description");
		return false;
	}

}
</script>

</head>

<body>
<form id="form1" name="form1" method="post" action="codeaddsub.php" onsubmit="return checkval()">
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
										<li><a href='viewsubject.php' class='style3'> Subject </a></li>					
									</ul>
									
					</div>

              	<div id="contsub">
					<div id="conttextup">
						<marquee> <label> Add Subject Details </label>  </marquee>
					</div>
					
						
                        <label><br />
						Course: &nbsp;&nbsp;&nbsp; 
						
						<select name="course_id">
							 <?php 
							 	
							 while($row=$dbconn->fetchArray())
							 		{
									echo'<option value='.$row['course_name'].'>'.$row['course_name'].' </option>';
							 		}
							 ?>
						
						</select>
                        
                        <label><br />
						Semester: &nbsp;&nbsp;&nbsp; 
						
						<select name="sem_id">
							 <?php 
							 	$dbconn->adminsession();
								$dbconn->query("select * from classes");
							 	while($row=$dbconn->fetchArray())
							 		{
										echo'<option value='.$row['sem_id'].'>'.$row['sem_id'].' </option>';
							 		}
							 ?>
						
						</select>
						
						
						<br />
						<br />
						Subject Code:&nbsp;  
                         <input type="text" name="sub_code" size="18"/>
                        <br />
						<br />
						</label>
						Subject Desc :&nbsp; 
						 <label>
						<textarea name="sb_desc" size="90"></textarea>
						</label>
				  <p>&nbsp;</p>
				  <p>
			        <label>
				     <input type="submit" name="Submit" value="Submit" />
			        </label>
				    <label>
				    <input type="reset" name="Submit2" value="Cancel" />
				    </label> </p>
				<a href="viewsubject.php">View All Subjects</a>    
       	  </div>
		</div>	
					<div align='center' id="message">
				<?php
					if(!empty($_GET['submit']))
						{
							echo" <b>Record Added </b>";
						}
							

				?>	
			</div>		
		<!-- Content Ends -->
		
		<!-- Footer Starts -->
			<div id="footer">
				<div id="ftext">
					<label> &copy;  Copyright @ 2016 </label>
				</div>
			
			</div>
		
		<!-- Footer Ends -->			
				
      </div>
    </div>
  </div>

</form>
</body>
</html>
