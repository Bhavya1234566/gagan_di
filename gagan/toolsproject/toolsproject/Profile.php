<?php
include('header.php');
include('menu.php');
include('valid.php');


?>
</div>
<div id="banner"><img src="images/signup-banner.jpg" alt="image" height="180px" width="828px"/></div>
<?php
include('leftcenter.php');
?>
<div id="center_right">
			<div class="product_heading">Create new Profile</div>
			<form action="profiledb.php" method="post" >
				<div id="content" style="color:#CC0000; font-weight:bold; font-size:18px;" align="center"></div>
            	<fieldset style="width:300px;color:#660000;padding:0px 0px 0px 20px; margin-left:150px;">
               	<legend style="color:#008000; font-weight:bold;">Account Information</legend>
				
						<table border="0" align="center">
						
						<tr>
                		<th>Email Id</th><td><input type="text" name="uname" id="uname" onBlur="checkuser(this.value)"/></td></tr>
                        <tr><th>Password</th><td> <input type="password" name="pass" id="pass" onBlur="return validpass()"/></td></tr>
                        <tr><th>Confirm Password</th><td><input type="password" name="cpass" id="cpass"/></td></tr></font></table>
              </fieldset>  
               
               
                
                <fieldset style="width:300px;color:#660000;padding:0px 0px 0px 20px; margin-left:150px;">
               	<legend style="color:#008000; font-weight:bold;">Personal Information</legend>
				<table border="0" align="center">
				<tr><th>Title</th><td><select id="gen" name="gen" id="gen" onFocus="return validcpass()" >
                            <option>Select Gender</option>
							<option >Ms</option>
                            <option>Mr.</option>
                            <option>Mrs.</option>
                        </select></td></tr>
                <tr><th>First Name</th><td> <input type="text" name="fname" id="fname" onKeyUp="validtext()"/></td></tr>
                <tr><th>Last Name</th><td><input type="text" name="lname" id="lname"/></td></tr>
                <tr><th>Mobile No.</th><td><input type="text" name="mno" id="mno" maxlength="10"/></td></tr>
                 <tr><th>Address</th><td><textarea cols="16" rows="3" name="adrs" id="adrs"></textarea></td></tr>
                 <tr><th>City</th><td><input type="text" name="city" id="city"></td></tr>
                <tr><th>State</th><td><input type="text" name="state"  id="state"></td></tr>
                <tr><th>Country</th><td><input type="text" name="cntry" id="cntry"> </td></tr>
                     </table>
                </fieldset>
			
				<fieldset style="width:300px;color:#660000;padding:0px 0px 0px 20px; margin-left:150px;">
               <legend style="color:#008000; font-weight:bold;">Security Information</legend>
				<table border="0">
                        <tr><th>Question</th><td> <select name="sque" id="sque">
						<option>----Select One----</option>
						<option>Whats your pet name?</option>
						<option>Whats your first car name?</option>
						<option>Name of your sibling?</option>
						</select></td></tr>
                        <tr><th>Answer</th><td> <input type="text" name="ans" id="ans"/></td></tr>
						<tr><th>Alternate Email</th><td><input type="text" name="altmail" id="altmail"/></td></tr>
                        </table>
                      	
			    </fieldset>
				
                <fieldset style="width:300px;color:#660000;padding:5px 0px 10px 20px; border:0px; margin:0px 0px  0px 150px;">
				
				<center><input type="submit" value="Submit" style="color:#660000; font-weight:bold;" onClick="return validform()" /></center>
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
