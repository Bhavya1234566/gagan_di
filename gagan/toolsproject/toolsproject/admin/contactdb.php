<?php 
include('home.php');
include('db.php');
$query="select * from contact_info";
$result=mysql_query($query);
if($row=mysql_fetch_array($result))
{ 
?>
<form action="upcontactdb.php" method="post">
<table border="5" align="center" bordercolor="#006A6A" cellspacing="0">
<tr><th colspan="2"><center><h3>Contact Information</h3></center></th></tr>
<tr>
<th>Address </th><td><textarea name="adrs" cols="18" rows="3"><?php echo $row['address']; ?></textarea></td></tr>
<tr><th>City</th><td><input type="text" name="city" value="<?php echo $row['city']; ?>" /></td></tr>
<tr><th>State</th><td><input type="text" name="state" value="<?php echo $row['state']; ?>"</td></tr>
<tr><th>Country</th><td><input type="text" name="cntry" value="<?php echo $row['country']; ?>"</td></tr>
<tr><th>Email</th><td><textarea name="email" cols="18" rows="3"><?php echo $row['email']; ?></textarea></td></tr>
<tr><th>Phn.No.</th><td><textarea name="phn_no" cols="18" rows="3"><?php echo $row['phn_no']; ?></textarea></td></tr>
<tr><th colspan="2"><input type="submit" value="Change"/></th>
</tr>
<?php } ?>
</table>
</form>