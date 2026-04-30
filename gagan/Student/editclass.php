<?php
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->adminsession();
	
	$semid=$_GET['sem_id'];
	//echo $semid;	
	//include('lib/dbconn.php');
	//include('lib/dbselect.php');
	
	//$dbconncrs = new dbconn();
	//$dbconncrs->dbconnection("localhost","root","","student");
	//$dbconncrs->query("select * from course");
	
	//$dbconn = new dbconn();
	//$dbconn->dbconnection("localhost","root","","student");	
	$dbconn->query("select * from classes where sem_id='$_GET[sem_id]'");
	
	while($row=$dbconn->fetcharray())
	{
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

}
</script>
</head>

<body>
<form id="form1" name="form1" method="get" action="updateclass.php" onsubmit="return checkval()">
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
										<li><a href='viewstudent.php' class='style3'> Student</a> </li>
										<li><a href='viewcourse.php' class='style3'> Course  </a></li>
										<li><a href='viewclass.php' class='style3'> Class </a></li>				
										<li><a href='viewsubject.php' class='style3'>Subject </a></li>					
									</ul>
									
					</div>
              	<div id="contsub">
					
					<div id="conttextup1">
						<marquee>  <label> Update Class  </label> </marquee> 
				  	</div>

						<label><br />
						Course Name: 
						
							 <label><?php  echo $row['course_id']; ?> </label> 					
							 	
							
						
						<br />
						<br />
						Class Name:  
                        <label><?php echo $row['sem_id'] ?> </label>
                        <br />
						<br />
						</label>
						Class Desc : 
						<label>
						<textarea name="sub_desc" maxlength="90"> <?php echo $row['sub_desc'] ?></textarea>
						</label>
				  <p>&nbsp;</p>
				  <p>
			        <label>
					<input type="hidden" name="sem_id" value="<?php echo $row['sem_id']; ?>" />
				     <input type="submit" name="Submit" value="Update" />
			        </label>
				    <label>
				    <input type="reset" name="Submit2" value="Cancel" />
				    </label>
				  <a href="viewclass.php">
				  <label>View All Classes</label>
				  </a></p>
<p><br />
						   </label> 
						  
						  
						  
                  </p>
       	  </div>
			  
			    <p class="style5">&nbsp;</p>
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
<?php

}

?>