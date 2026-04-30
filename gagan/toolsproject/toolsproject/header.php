<?php
error_reporting(0);
include('admin/db.php');
$query="select * from sitename";
$result=mysql_query($query);
$row=mysql_fetch_array($result);

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link href="css/style.css" rel="stylesheet" type="text/css" />
<style type="text/css">
<!--
.style2 {font-size: 9px}
#Layer1 {
	position:absolute;
	width:392px;
	height:25px;
	z-index:1;
	left: 615px;
	top: 20px;
}
-->
</style>

</head>

<body>


<div id="main">
<div id="main_container">
	<div id="header">
		<div id="logo_area">
			
			
				<div class="image" style="z-index:1; position:absolute;"><img src="admin/<?php echo $row['sitename_banner'];?>" alt="image" height="110px" width="670px"/></div>
			<div id="Layer1">
			<?php session_start();
			if($_SESSION['id']=='')
			{
			?>
			<font style="font-size:16px; font-weight:bold; color:#063443;">Welcome, Guest&nbsp;&nbsp;<a href="login.php" >SignIn</a></font>
			<?php }
			else
			{ ?>
			<font style="font-size:16px; font-weight:bold; color:#063443;">Welcome, <?php echo $_SESSION['name'];?> &nbsp;&nbsp;<a href="admin/signout.php" >SignOut</a>&nbsp;&nbsp;<a href="account.php">My Account</a></font>
			
			<?php }
			?>
		  </div>
				<div id="search_area">
				<script type="text/javascript">
					function vsearch()
					{
						if(document.getElementById('searchtxt').value=='')
						{
							alert("Nothing to Search");
							document.getElementById('searchtxt').focus();
							return false;
						}
					}
				</script>	
					<div class="search_heading">Search</div>
				<div class="serach_txt">
				<form method="post" action="search.php">
<table border="0" cellpadding="0" cellspacing="0" align="right"><tr><td>
	
<input type="text" name="searchtxt" size="15px" id="searchtxt"/><input type="submit" value="  " style="width:24px; height:30px; background-image:url(images/1304792393_search_button.png); background-color:#d0e8f2; border:#408080 2px;" onclick="return vsearch()"/></td></tr>
				  </table>	</form>
					
				  </div>
				</div>
			
		</div>
		
		
