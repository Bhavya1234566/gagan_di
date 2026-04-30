<?php
include('home.php');
include('db.php');
$id=$_GET['id'];
$query="select * from news where category_id=$id";
$result=mysql_query($query);
$row=mysql_fetch_array($result);
?>
<form action="editnewsdb.php?id=<?php echo $id; ?>" method="post" enctype="multipart/form-data">
<table border="5" cellspacing="0" cellpadding="6" bordercolor="#4F9D9D" align="center">
<tr>
<th>Category Name</th><td><input type="text" name="cname" id="cname" value="<?php echo $row['news_name']; ?>" /></td>
</tr>
<tr>
<th>Category Banner</th><td><img src="<?php echo $row['news_banner']; ?>" height="40px" width="100px"/><br><input type="file" name="cfile" id="cfile" value="<?php echo $row['news_banner']; ?>" /></td>
</tr>
<tr><th align="center" colspan="2"><input type="submit" value="Update Category" onclick="return chkcat()"></tr>
</table>
</form>
