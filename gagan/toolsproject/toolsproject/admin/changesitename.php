
<form action="changesitenamedb.php" method="post" enctype="multipart/form-data">
<table border="0" align="center" bordercolor="#006A6A" cellspacing="0">
<tr>
<th colspan="2"><h3>Main Content</h3></th>
</tr>
<tr>
<td><img src="<?php echo $row['sitename_banner']; ?>" alt="image" height="100px" width="200px"/>
</td>
<td><input type="file" name="sbfile" id="sbfile" /></td>
</tr>
<tr>
<td><img src="<?php echo $row['left_ppt']; ?>" alt="image" height="100px" width="100px"/></td>
<td>
<input type="file" name="pptfile" id="pptfile" />
</td>
</tr>
</table>
<input type="submit" value="Change"/>
</form>