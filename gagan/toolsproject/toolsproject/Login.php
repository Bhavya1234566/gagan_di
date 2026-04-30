<?php
include('header.php');
include('menu.php');

?>
<script language="javascript">
function validform()
{
	if(document.getElementById('uname').value=='')
	{
		alert("Plz fill email");
		document.getElementById('uname').focus();
		return false;
	}
	
	if(document.getElementById('pass').value=='')
	{
		alert("Plz fill password");
		document.getElementById('pass').focus();
		return false;
	}
}	
</script>

</div>
<div id="banner"><img src="images/login_banner.jpg" alt="image" height="180px" width="828px"/></div>
<?php
include('leftcenter.php');
?>
<div id="center_right">
			<div class="product_heading">LogIn</div>
			<form name="login" action="logindb.php" method="post">
            <table border="0px" align="center"><tr><td>
            <?php error_reporting('0');
	 if($_GET['msg']==1)
    {?>
    <img src="images/1303972248_Stop.png" height="30px" width="30px"/><font style="color:#FF0000; font-size:24px; font-weight:bold;">Wrong UserName and Password</font>
    <?php  if($_GET['msg']=='cart')
    {?>
    <img src="images/1303972248_Stop.png" height="30px" width="30px"/><font style="color:#FF0000; font-size:24px; font-weight:bold;">You have to login first</font>
    <?php }?></td></tr></table>

	<?php }?>
		<fieldset style="width:250px; color:#660000;padding:20px 0px 5px 20px; margin-left:190px;">
		<legend style="color:#008000; font-weight:bold;">LogIn</legend>
		<b>User Name<br /><input type="text" id="uname" name="uname" /><br />
		Password<br /><input type="password" id="pass" name="pass" /><br /><br />
		<center><input type="submit" value="LogIn" onclick=" return validform()" style="color:#660000; font-weight:bold;"/>&nbsp;/
		<a href ="Profile.php" style="color:#008000;">Create a new Profile</a><br /><hr />
		<a href="forgotpass.php" style="color:#008000;">Forget your Password?</a></center>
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
