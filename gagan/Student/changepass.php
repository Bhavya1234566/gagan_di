
<?php
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->usersession();
//$uname=$_SESSION['st_name'];
	$reg_no=$_GET['reg_no'];
	//include('lib/dbconn.php');
	//include('lib/dbselect.php');
	
//	$dbconnstu = new dbconn();
//	$dbconnstu->dbconnection("localhost","root","","student");
	//$dbconn->query("select * from subject ");
	//$row1=$dbconn->fetchArray();
	
	$dbconn->query("select * from student1 where reg_no=$reg_no ");

	$rowstu =$dbconn->fetchArray();

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Student Information System</title>
<link rel="stylesheet" type="text/css" href="css/style.css" />
<script type="text/javascript">
function admin()
{
	if(document.forms["form1"]["uname"].value=="")
	{
		alert("Please Fill Username");
		return false;
	}
	if(document.forms["form1"]["password"].value=="")
	{
		alert("Please Fill Password");
		return false;
	}
	if(document.forms["form1"]["npassword"].value=="")
	{
		alert("New Password Field Could Not be Empty");
		return false;
	}	
	if(document.forms["form1"]["npassword"].value=="")
	{
		alert("Confirm Password Field Could Not be Empty");
		return false;
	}
							
	
}
</script>
<style type="text/css">
<!--
.style2 {
	font-style: italic;
	font-size: 45px;
	font-weight: bold;
}
-->
</style>
</head>

<body>

<form id="form1" name="form1" method="post" action="userupdatepass.php" onsubmit="return admin()">
  <div id="main">
    <div id="wrapper">
      <div id="container">

      
	    <!-- header start -->
		<div id="header">
			<div id="headleft">
				<!-- <img src="images/images.jpg" /> -->
				
				<?php echo"<div align='right'><a href=codeuserlogin.php?reg_no=".$reg_no."><img src='".$rowstu['uploadedfile']."' style='width:100px;'/> </a></div>"; ?>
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
				<a href=userlogoutin.php><font color='white'> Logout </font></a>
			</div>
			
        </div>
		<!-- Header Ends -->

		
		<!-- Content Starts -->
			<div id="content">
              	
				<div id="leftcon">
			  		<img src="images/aladin.png" />
				</div>
				
              	<div id="rightconchng">
			  		<div id="logtext">
			  			<label>Change Password </label>
					</div>
					
					<div id="signtextchng">
						<div id="signlab">
							<div class="lab">
								<label for="uname"> <font face="Times New Roman, Times, serif" size="3px" >Username: </font> </label>
							</div>
							<div class="lab">	
								<label for="pass"> <font face="Times New Roman, Times, serif" size="3px" > Old Password: </font> </label>
							</div>	
							<div class="lab">	
								<label for="npass"> <font face="Times New Roman, Times, serif" size="3px" > New Password: </font> </label>
							</div>
							<div class="lab">	
								<label for="cpass"> <font face="Times New Roman, Times, serif" size="3px" > Confirm Password: </font></label>
							</div>
						
						</div>
						<div id="signlab1">
							<div class="lab">
								<input type="text" name="st_name" value="<?php echo $_SESSION['st_name']; ?>" id="uname"/>
							</div>
							
							<div class="lab">
								<input type="password" name="password" value="" id="pass"/>
							</div>
							
							<div class="lab">
								<input type="password" name="npassword" value="" id="npass"/>
							</div>
							
							<div class="lab">
								<input type="password" name="cpassword" value="" id="cpass"/>
							</div>
							
						</div>
						
						<div id="but1">
							<input type="submit" name="submit" value="SAVE" />
							<input type="reset" value="Cancel" />
						</div>
						
									
			  		</div>
						
					<!-- <div id="ritedown">
						
					</div> -->					
					
				  </div>
				  
			 </div>
			 
			 <div align='center' id="message">
				<?php
					if(!empty($_GET['submit']))
						{
							echo" Incorrect Username or password / Currently you cannot access ur account ";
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
