<?php
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->adminsession();
	//$uname=$_SESSION['uname'];
	$reg_no=$_GET['reg_no'];
	//echo $reg_no;
	//include('lib/dbconn.php');
	//include('lib/dbselect.php');
	
	//$dbconncrs = new dbconn();
	//$dbconncrs->dbconnection("localhost","root","","student");
	//$dbconncrs->query("select * from course");
	
	//$dbconncls = new dbconn();
	//$dbconncls->dbconnection("localhost","root","","student");
	//$dbconncls->query("select * from classes");
	
	//$dbconn = new dbconn();
	//$dbconn->dbconnection("localhost","root","","student");
	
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
	if(document.forms["form1"]["roll_no"].value=="")
	{
		alert("Please Fill Roll Number");
		return false;
	}
	if(document.forms["form1"]["father_name"].value=="")
	{
		alert("Please Fill Father name");
		return false;
	}
	if(document.forms["form1"]["st_name"].value=="")
	{
		alert("Please Fill Student name");
		return false;
	}
	if(document.forms["form1"]["mother_name"].value=="")
	{
		alert("Please Fill Mother name");
		return false;
	}
	if(document.forms["form1"]["age"].value=="")
	{
		alert("Please Fill Age");
		return false;
	}
	if(document.forms["form1"]["sex"].value=="")
	{
		alert("Please Select Valid Gender Value");
		return false;
	}
	if(document.forms["form1"]["addres"].value=="")
	{
		alert("Please Fill Address");
		return false;
	}
	if(document.forms["form1"]["city"].value=="")
	{
		alert("Please Fill City");
		return false;
	}
	if(document.forms["form1"]["state"].value=="")
	{
		alert("Please Fill State");
		return false;
	}
	if(document.forms["form1"]["father_name"].value=="")
	{
		alert("Please Fill Father name");
		return false;
	}
	if(document.forms["form1"]["password"].value=="")
	{
		alert("Please Fill Password");
		return false;
	}
	

}
</script>


</head>

<body>
<form action="updatestudent.php" method="get" enctype="multipart/form-data" name="form1" id="form1" onsubmit="return checkval()">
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
					
           	  <div id="contstudent">
					<div id="conttextup">
						<marquee> <label> Update Student  </label> </marquee>
					</div>
				  	<?php
						
						echo"<div align='right'><img src='".$row['uploadedfile']."' style='width:100px;'/></div>";
						?>
				  <div id="contbox">
	   				 	
						
					  <p>&nbsp;</p>
					  <p>
					    <label>Roll No: </label>
					    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					    <label>
					    
						<input type="text" name="roll_no" maxlength="5" value="<?php echo $row['roll_no']; ?>"/> 
					    </label>
					  </p>
					  <p>
					    <label>Name: &nbsp;&nbsp;</label>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<label>

<input type="text" name="st_name" maxlength="40" value="<?php echo $row['st_name']; ?>"/> 
</label>
					  </p>
				    <p><label><label>Father's Name:</label>
					  </label>&nbsp; 
					  <label>
					  <input type="text" name="father_name" maxlength="40" value="<?php echo $row['father_name']; ?>"/>
					  </label>
				    </p>
					  <p><label><label>Mother's Name: 
					    <input type="text" name="mother_name" maxlength="40" value="<?php echo $row['mother_name']; ?>"/>
				    </label></label>&nbsp;</p>
					  <div id="div">
					    <p>
					      <label>Age:  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					        <input type="text" name="age" maxlength="2" value="<?php echo $row['age']; ?>"/>
                          </label>
					      </label>
					      &nbsp;</p>
				      </div>
					  <div id="div2">
                        <p>
                          <label>Gender:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
                          <select name="sex">
						  <?php echo'<option value='.$row['sex'].'>'.$row['sex']."</option>";
						  	?>
							<option value="male"> Male </option>
							<option value="female"> Female </option>
                          </select>
                          &nbsp;
                          
                          </label>
                          </label>
                          &nbsp;</p>
				    </div>
					  <div id="div3">
                        <p>
                          <label>Address:  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <textarea name="addres" maxlength="110"><?php echo $row['addres']; ?></textarea>
                          &nbsp;</label>
                          </label>
                          &nbsp;</p>
				    </div>
					  <div id="div4">
                        <p>
                          <label>City&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
                          <input type="text" name="city" maxlength="26" value="<?php echo $row['city']; ?>"/>
                          </label>
                          </label>
                          &nbsp;</p>
				    </div>
					  <div id="div5">
                        <p>
                          <label>State:  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="text" name="state" maxlength="26" value="<?php echo $row['state']; ?>"/>
                          </label>
                          </label>
                          &nbsp;</p>
				    </div>
					  <div id="div6">
                        <p>
                          <label>Pin:  &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="text" name="pin"  maxlength="15" value="<?php echo $row['pin']; ?>"/>
                          </label>
                          </label>
                          &nbsp;</p>
				    </div>
					  <div id="div7">
                        <p>
                          <label>Mobile:  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="text" name="mobile" maxlength="10" value="<?php echo $row['mobile']; ?>"/>
                          </label>
                          </label>
                          &nbsp;</p>
				    </div>
					  <div id="div8">
                        <p>
                          <label>Email:  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="text" name="email" maxlength="40" value="<?php echo $row['email']; ?>"/>
                          </label>
                          </label>
                          &nbsp;</p>
				    </div>
					  <div id="div9">
                        <p>
                          <label>Password:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="text" name="password" maxlength="28" value="<?php echo $row['password']; ?>" />
                          </label>
                          </label>
                          &nbsp;</p>
				    </div>
					  <div id="div10">
                        <p>
                          <label>Course:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <select name="course_id">
							 <?php echo'<option value='.$row['course_id'].'>'.$row['course_id']."</option>"; 							 								
							 		$dbconn->query("select * from course");
									
							 		while($row1=$dbconn->fetchArray())
							 		{
									echo'<option value='.$row1['course_id'].'>'.$row1['course_id'].' </option>';
							 		}
							 ?>
						
						</select>
                          </label>
                          </label>
                          &nbsp;</p>
				    </div>
				    <div id="div11">
                      <p>
                        <label>Class:  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <select name="sem_id">
							 <?php echo"<option value=".$row['sem_id'].">".$row['sem_id']."</option>";
							 	$dbconn->query("select * from classes");
							 	while($row2=$dbconn->fetchArray())
							 		{
									echo'<option value='.$row2['sem_id'].'>'.$row2['sem_id'].' </option>';
							 		}
							 ?>
						</select>
                        </label>
                        </p>
                      <p>Status:  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <select name="status">
							<?php echo"<option value=".$row['status'].">".$row['status']."</option>"; ?>
							<option value="active"> Active </option>
							<option value="inactive"> inactive </option>
							
                          
							 	
							<!--  while($row2=$dbconncls->fetchArray())
							 		{
									echo'<option value='.$row2['status'].'>'.$row2['status'].' </option>';
							 		}
							 ?> -->
                        </select>
                        </label>
                        &nbsp;</p>
                      <p>
                        <label></label>
                      </p>
				    </div>
					  <div id="div12">
                        <p>
                          <label>:<br />  
                          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          
						  <input type="hidden" name="reg_no" value="<?php echo $row['reg_no']; ?>" /> 
						  
						  <input type="submit" name="Submit" value="Update" />
                          </label>
                          </label>
                          <label>
                          <input type="reset" name="Submit2" value="Cancel" />
                          </label>
						  <a href="ViewStudent.php"><label>View All</label></a>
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