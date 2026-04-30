<?php
session_start();
if($_SESSION['id']=='')
{
header('location:login.php?cart.php');
}
else
{
error_reporting(0);
include('header.php');
include('menu.php');
?>
</div>
<div id="banner"><img src="images/banner2.gif" alt="image" height="180px" width="828px"/></div>
<?php
include('leftcenter.php');
?>
<div id="center_right">
			<div class="product_heading">Welcome to your Account</div><br />
			<?php
			if($_REQUEST['msg']==3)
			{
			?> 
			<img src="images/1303972248_Stop.png" height="30px" width="30px"/><font style="color:#FF0000; font-size:24px; font-weight:bold;">Your Password has been changed....</font> <?php } ?><br />
			<?php include('comnwelcome.php'); ?>
			
		</div>
	
	</div>
<div id="footer">	
<?php 
include('menu.php');
include('footertxt.php');
?>
</div>
</div>
</div>
</body>
</html>
<?php
}


?>
