<?php

	session_start();
	
	session_destroy();
	header('Location:index.html?submit=1');
//	unset($_SESSION['password']);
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
	if(document.forms["form1"]["pass"].value=="")
	{
		alert("Please Fill Password");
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
<form id="form1" name="form1" method="post" action="codeuserlogin.php" onsubmit="return admin()">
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
				<a href=index.html><font color='white'> Back </font></a>		
			</div>
			
        </div>
		<!-- Header Ends -->

		
		<!-- Content Starts -->
			<div id="content">
              	
				<div id="leftcon">
			  		<img src="images/aladin.png" />
				</div>
				
              	<div id="rightcon">
			  		<div id="logtext">
			  			<label> Sign in </label>
					</div>
					
					<div id="signtext">
						<div id="signlab">
							<div class="lab">
								<label for="uname"> Username: </label>
							</div>
							<div class="lab">	
								<label for="pass"> Password: </label>
							</div>	
						
						</div>
						<div id="signlab1">
							<div class="lab">
								<input type="text" name="st_name" value="<?php echo $_SESSION['st_name']; ?>" id="uname"/>
							</div>
							
							<div class="lab">
								<input type="password" name="password" value="" id="pass"/>
							</div>
						</div>
						
						<div id="but">
							<input type="submit" name="submit" value="Login" />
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
							echo" Incorrect Username or password  / Currently you cannot access ur account";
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
