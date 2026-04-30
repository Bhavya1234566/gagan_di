<?php
	
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->adminsession();	
	//	session_start();
		
	$reg_no=$_GET['reg_no'];
	//	echo $reg_no;
	$sem_id=$_GET['sem_id'];
	//	echo $sem_id;
	//	$sem_id=$_GET['sem_id'];
	//	echo $reg_no;
	//	include('lib/dbconn.php');
	//	include('lib/dbselect.php');
	
	//	$dbconn->query("select * from subject");
	//	$row1=$dbconn->fetchArray();
	//	echo "<pre>";
	//	print_r($row1);
	
	
	//	$dbconn->query("select * from classes");
	//	$row2=$dbconn->fetchArray();
	//	print_r($row2);	
	
	
	//	$dbconn->query("SELECT std.reg_no,std.roll_no,std.st_name,std.sem_id,std.uploadedfile,sub.sub_code FROM student1 std LEFT JOIN subject sub ON std.sem_id = sub.sem_id where std.reg_no = $reg_no"); 

	
	
	$dbconn->query("select * from student1 where reg_no=$reg_no");
	while($row=$dbconn->fetchArray())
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
.style4 {
	font-family: "Times New Roman", Times, serif;
	font-size: 12px;
}
.style5 {color: #6D3636}
.style13 {font-family: "Times New Roman", Times, serif; font-size: 18px; color: #6D3636;}
.style14 {font-size: 18px; font-family: "Times New Roman", Times, serif;}
-->
</style>

<script type="text/javascript">

function checkval()
{
	if(document.forms["form1"]["marks1"].value=="")
	{
		alert("Please Fill Subject marks.");
		return false;
	}
	if(document.forms["form1"]["marks1"].value >"60")
	{
		alert("Cannot Enter More than 60 Marks.");
		return false;
	}
	
}

</script>
</head>

<body>
<form action="codeaddfine.php" method="get" enctype="multipart/form-data" name="form1" id="form1" onsubmit="return checkval()">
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
					
				<!--	<div align='left' id='allmenu'>
						 <ul id='ul' name='menu'> 
							<li><a href='viewstudent.php' class='style3'> Student </a> </li>
					
					 
							<li><a href='viewcourse.php' class='style3'> Course </a></li>

					
							<li><a href='viewclass.php' class='style3'> Class </a></li>		

					
							<li><a href='viewsubject.php' class='style3'> Subject </a></li>
					
					
							<!-- <li><a href='#' class='style3'> Add Marks </a></li> 					
						</ul>
						
					</div>
					
				-->
					
           	  <div id="contstudent">
					<div id="conttextup">
						<label> ...........Add Fine..........   </label>
					</div>
				  	<?php
						
						echo"<div align='right'><img src='".$row['uploadedfile']."' style='width:100px; '/></div>";
						?>
				  <div id="contbox">
	   				 	
						
					  <p>
					    <label name='reg_no'>Reg Number: </label>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<label name='reg_no'> <?php echo $row['reg_no']; ?></label>
<input type="hidden" name="reg_no" value="<?php echo $row['reg_no']; ?>" />
					  </p>
					  <p>
					    <label name='roll_no'>Roll No: </label>
					    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					    
					    
					<label name='roll_no'><?php echo $row['roll_no']; ?>
					    </label>
						<input type="hidden" name="roll_no" value="<?php echo $row['roll_no']; ?>" />
					  </p>
					  <p>
					    <label name='st_name'>Name: &nbsp;&nbsp;</label>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<label>

					<label name='st_name'><?php echo $row['st_name']; ?>
</label>

					<input type="hidden" name="st_name" value="<?php echo $row['st_name']; ?>" />
					  </p>
				    <p><label name='sem_id'>Class:</label>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
					  <label>
					  <label name='sem_id'>	<?php echo $row['sem_id']; ?>					  </label>
					  <label></label>
				      </label>
					  
					  <input type="hidden" name="sem_id" value="<?php echo $row['sem_id']; ?>"
					  
					  
					  </p>
				    <div id="div">
				      <label>Total Fine  :&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                      <input type="text" name="fine" id="fine" />
&nbsp; </label>
                      </label>
</div>
					  
				    <div id="div3">
                        <p>
                          <label></label>
                          <label>Relaxation: :&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="text" name="rel_days" id="fine_date" />
&nbsp; </label>
                          </label>
&nbsp;</p>
                        
				    </div>
					  <div id="div12">
                        <p>
                          <label>:<br />  
                          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          
						  <input type="hidden" name="reg_no" value="<?php echo $reg_no; ?>" /> 
						  
						  <input type="submit" name="Submit" value="ADD" />
                          </label>
                          </label>
                          <label>
                          <input type="reset" name="Submit2" value="Cancel" />
                          </label>
						  <!--<a href="ViewStudent.php"><label>View All</label></a> -->
                          <label> </label>
                        </p>
				    </div>
					  <p>&nbsp;</p>
			    </div>
				
				    <p>&nbsp;</p>
           	  </div>			
				  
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