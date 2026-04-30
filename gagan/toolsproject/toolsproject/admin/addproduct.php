<?php 
include('home.php');
include('db.php');
include('validadmin.php');
$query="select category_name from category";
$result=mysql_query($query);
?>
<form action="addproductdb.php" method="post" enctype="multipart/form-data">
<table border="5" align="center" bordercolor="#006A6A" cellspacing="0">
<tr>
<th>Category Name</th>
<td>

	<select name="cname">
    <option>--Select One--</option>
    <?php while($row=mysql_fetch_array($result))
	{ ?>
	<option><?php echo $row['category_name']; ?></option>
    <?php } ?> 
	</select>
    
</td>
</tr>
<tr>
<th>Product Name</th>
<td><input type="text" name="pname" id="pname" onblur="checkprod(this.value)"><div id="chkpro" style="color:#CC0000; font-weight:bold; font-size:18px;" align="center"></div></td>
</tr>
<tr>
<th>Product Image</th>
<td><input type="file" name="pfile" id="pfile"></td>
</tr>
<tr>
<th>Product Description</th>
<td><textarea cols="16" rows="5" name="pdesc" id="pdesc"></textarea></td>
</tr>
<tr>
<th>Product Cost Price</th>
<td><input type="text" name="cp" id="cp"></td>
</tr>
<tr>
<th>Product Selling Price</th>
<td><input type="text" name="sp" id="sp"></td>
</tr>
<tr>
<th>Product Quantity</th>
<td><input type="text" name="quan" id="quan"></td>
</tr>
<tr><th>Add to Gallery</th><td><input type="radio" value="yes" name="g" id="g"/>Yes<input type="radio" value="no" checked="checked" name="g" id="g"/>No</td></tr>
<tr>
<tr>
<th>Discount(%)</th>
<td><select name="dis" id="dis"> 
<option>0</option>
<option>10</option>
<option>20</option>
<option>30</option>
</select></td>
</tr>
<th colspan="2"><input type="submit" value="Add Product" onclick="return vprod()"></th>
</tr>

</table>
</form>