<?php 
include('home.php');
include('validadmin.php');
?>
<form action="addcategorydb.php" method="post" enctype="multipart/form-data">
<table border="5" align="center" bordercolor="#006A6A" cellspacing="0">
<tr>
<th>Category Name</th><td><input type="text" name="cname" id="cname" onblur="checkcat(this.value)"><div id="chkcat" style="color:#CC0000; font-weight:bold; font-size:18px;" align="center"></div></td>
</tr>
<tr>
<th>Category Banner</th><td><input type="file" name="cfile" id="cfile" ></td>
</tr>
<tr><th align="center" colspan="2"><input type="submit" value="Add Category" onclick="return vcat()"></tr>
</table>
</form>