<?php
include('header.php');
include('menu.php');
include('valid.php');
if($_SESSION['id']!='')
{


?>
</div>
<div id="banner"><img src="images/password-reset-banner_old.jpg" alt="image" height="180px" width="828px"/></div>
<?php
include('leftcenter.php');
?>
<div id="center_right">
			<div class="product_heading">Change Your Password</div><br />
            <table align="center" border="0px" >
            <tr><td >
            <?php error_reporting(0);
		   if($_GET['msg']==2)
            {?>
            	<img src="images/1303972248_Stop.png" height="30px" width="30px"/><font style="color:#FF0000; font-size:24px; font-weight:bold;">  Current password doesn't match</font><br /><br />
            <?php } ?></td></tr></table>
			<?php include('comnwelcome.php'); ?>
      <span class="address_title" style="margin:0px 0px 20px 80px;">Fill the following information to Change your password...</span><br />
		<form action="changepassdb.php" method="post">
           
		<fieldset style="width:300px; color:#660000;padding:10px 0px 5px 20px; margin-left:160px;">
		<legend style="color:#008000; font-weight:bold;">Change Your Password?</legend>
		<table border="0" align="center">
		<tr><th>Old Password</th><td> <input type="password" name="oldpass" id="oldpass"/></td></tr>
		<tr><th>New Password</th><td> <input type="password" name="pass" id="pass" onBlur="return validpass()"/></td></tr>
		<tr><th>Confirm Password</th><td> <input type="password" name="cpass" id="cpass" onblur="return validcpass()"/></td></tr>
		<tr><th colspan="2"><input type="submit" value="Save" onclick="return vchngepas()" style="color:#660000; font-weight:bold;"/></th></tr>
		</table>
	</fieldset>	
		</form>	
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
else
{
	header('location:login.php?msg=cart');
}
?>
