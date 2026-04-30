<?php 
include('home.php');
include('db.php');
$query="select * from contact_info";
$result=mysql_query($query);
if($row=mysql_fetch_array($result))
{ 
?>
<form action="contactdb.php" method="post">
<table border="5" align="center" bordercolor="#006A6A" cellspacing="0">
<tr><th colspan="2"><center><h3>Contact Information</h3></center></th></tr>
<tr>
<th>Address </th><td><?php echo $row['address']; ?></td></tr>
<tr><th>City</th><td><?php echo $row['city']; ?></td></tr>
<tr><th>State</th><td><?php echo $row['state']; ?></td></tr>
<tr><th>Country</th><td><?php echo $row['country']; ?></td></tr>
<tr><th>Email</th><td><?php echo $row['email']; ?></td></tr>
<tr><th>Phn.No.</th><td><?php echo $row['phn_no']; ?></td></tr>
<tr><th colspan="2"><input type="submit" value="Change"/></th>
</tr>
<?php } ?>
</table>
</form>