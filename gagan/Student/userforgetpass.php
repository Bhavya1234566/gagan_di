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
<!-- <form id="form1" name="form1" method="post" action="<?php $_SERVER['PHP_SELF']; ?>" onsubmit="return admin()">-->

<form id="form1" name="form1" method="post" action="userverfpass.php" onsubmit="return admin()">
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
		<!--	
			<div align='right'>
				<a href=forget.php><font color='white'> Forget Password </font></a>		
			</div>
		-->	

			
        </div>
		<!-- Header Ends -->

		
		<!-- Content Starts -->
			<div id="content">
              	
				<div id="leftcon">
			  		<img src="images/aladin.png" />
				</div>
				
              	<div id="rightcon">
			  		<div id="logtext">
			  			<label> Forget Pass </label>
					</div>
					
					<div id="signtext">
						<div id="signlab">
							<div class="lab1">
								<label for="uname"> Username:  </label>
							</div>
							
							<div class="lab1">
								<label > Or  </label>
							</div>
							
							<div class="lab1">
								<label for="uname"> Email ID: </label>
							</div>	
						
						</div>
						<div id="signlab1">
							<div class="lab1">
								<input type="text" name="st_name" value="" id="uname"/>
							</div> <br/> <br/><br/> 
							<div class="lab1">
								<input type="text" name="email" value="" id="uname"/>
							</div>
							
						</div>
						
						<div id="but">
							<input type="submit" name="submit" value="Reset" />
							<input type="reset" value="Cancel" />
						</div>
						
									
			  		</div>
						
					<!-- <div id="ritedown">
						
					</div> -->					
					
				  </div>
				  
			 </div>
			 
			 <!--<div align='center' id="message">
				<?php
					if(!empty($_GET['submit']))
						{
							echo" No such User in a system.";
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

<?php
/*	
	if(isset($_POST['submit']))
	{
		include('lib/dbconn.php');
		include('lib/dbselect.php');
		$uname= $_POST['st_name'];
		
		$sql="select * from student1 where st_name='$uname'";
		$result=mysql_query($sql);
		
		if(!$result)
		{
			die(mysql_error());
		}
		if(mysql_affected_rows()!=0)
		{
			$row= mysql_fetch_array($result);
			$password=	$row["password"];
			$email= $row["email"];
			$subject= "Your Password";
			$header="from:you@yourdomain.com";
			$content="Your Password is:".$password;
			if(mail($email,$subject,$password))
			{
				echo" An email containing the password has been sent to you";	
			}
			else
			{
				echo "Password changed but unable to send email.";
			}	
		}
		else
		{
			echo" No Such User in the system. Please try again.";
		
		}
	
	}
*/
?>