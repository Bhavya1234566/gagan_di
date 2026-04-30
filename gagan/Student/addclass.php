<?php
		
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->adminsession();

	//$count=0;
	$dbconn->query("select * from course");
	
	/*while($row=$dbconn->fetchArray())
	{
		$count++;	
	}*/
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
	if(document.forms["form1"]["sem_id"].value=="")
	{
		alert("Please Fill Class Name");
		return false;
	}
	if(document.forms["form1"]["sub_desc"].value=="")
	{
		alert("Please Fill Class Description");
		return false;
	}

}
</script>
</head>

<body>
<form id="form1" name="form1" method="post" action="codeaddclass.php" onsubmit="return checkval()">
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

       	  <div id="contsubclass">
              	  <div id="conttextupclass">
              	   <marquee> <label> Add Class  </label> </marquee> 
		  		  </div>
				  <label><br />
						&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Course Name: 
						<select name="course_id">
							 <?php 
							 	
							 while($row=$dbconn->fetchArray())
							 		{
									echo'<option value='.$row['course_id'].'>'.$row['course_id'].' </option>';
							 		}
							 ?>
						
						</select>
												<br />
						<br />
						&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Semester:  
                        <input type="text" name="sem_id" maxlength="18" />
                        <br />
						<br />
		    </label>
						&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Semester Desc : 
						<label>
						<textarea name="sub_desc" maxlength="90"></textarea><br/>
						</label> 
				  <p>
			        <label>
				    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="submit" name="Submit" value="Submit" />
			        </label>
				    <label>
				    <input type="reset" name="Submit2" value="Cancel" />
				    </label>
				  <a href="viewclass.php">
				  <label>View All Classes</label>
				  </a></p>
</div>
			  
			    <?php
						
							if(isset($_GET['submit']))
							{
								echo " 1 Record Added ";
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
