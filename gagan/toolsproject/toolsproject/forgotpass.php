<?php
include('header.php');
include('menu.php');
include('valid.php');

?>
</div>
<div id="banner"><img src="images/banner_forgot_password_img.gif" alt="image" height="180px" width="828px"/></div>
<?php
include('leftcenter.php');
?>
<div id="center_right">
			<div class="product_heading">Recover Your Password.....</div><br />
			<?php 
				if($_REQUEST['msg']=='pass')
				{?>
					<center><font style="color:#FF0000; font-size:24px; font-weight:bold;">Your password has been sent to your mail</font></center><br />
				<?php }
				elseif($_REQUEST['msg']=='wrng')
				{ ?>
					<center><img src="images/1303972248_Stop.png" height="30px" width="30px"/><font style="color:#FF0000; font-size:24px; font-weight:bold;">Fill the correct information </font></center><br />
				<?php }
			?>
			<span class="address_title" style="margin:0px 0px 20px 80px;">Give the following information to recover your password...</span><br />
			<form action="forgetdb.php" method="post">
		<fieldset style="width:300px; color:#660000;padding:10px 0px 5px 20px; margin-left:160px;">
		<legend style="color:#008000; font-weight:bold;">Forgot Password?</legend>
		<table border="0" align="center">
		<tr><th>Email</th><td><input type="text" id="uname" name="uname" /></td></tr>
		<tr><th>Question</th><td> <select id="sque" name="sque" >
						<option>Select One</option>
						<option>Whats your pet name?</option>
						<option>Whats your first car name?</option>
						<option>Name of your sibling?</option>
						</select></td></tr>
		
        <tr><th>Answer</th><td> <input type="text" name="ans" id="ans"/></td></tr>
		<tr><th colspan="2"><input type="submit" value="Submit" onclick="return vforgetpass()" style="color:#660000; font-weight:bold;"/></th></tr>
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
