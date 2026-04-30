<?php
error_reporting(0);
include('home.php');
include('db.php');
$query="select * from sitename";
$result=mysql_query($query);
$row=mysql_fetch_array($result);
?>
<table border="5" align="center" bordercolor="#006A6A" cellspacing="0">
<tr>
<th colspan="2"><h3>Main Content</h3></th>
</tr>
<tr>
<th>Site Banner</th>
<td><img src="<?php echo $row['sitename_banner']; ?>" alt="image" height="100px" width="200px"/></td>
<th><a href="changesitename.php?msg=sitename">Change</a></th><td><input type="file" name="site" id="site"></td>
</tr>
<tr>
<th>Left Side PPT</th>
<td><img src="<?php echo $row['left_ppt']; ?>" alt="image" height="100px" width="100px"/></td><th><a href="changesitename.php?msg=ppt">Change</a></th>
</tr>
</table>
<?php
include('db.php');
$imgname=$_FILES['site']['name'];
$path="sitename/".$imgname;
move_uploaded_file($_FILES['site']['tmp_name'],$path);
$query="update sitename set sitename_banner='$path'";
$result=mysql_query($query);

if($result)
{
	header('location:sitename.php');
}
?>