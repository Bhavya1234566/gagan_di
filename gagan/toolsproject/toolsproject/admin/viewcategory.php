<?php 
include('home.php');
include('db.php');
$query="select * from category";
$result=mysql_query($query);

?>
<table border="5" align="center" bordercolor="#006A6A" cellspacing="0">
<tr>
<th>Category Name </th>
<th>Category Banner</th>
<th>Update</th>
<th>Delete</th>
</tr>
<?php while($row=mysql_fetch_array($result))
{ ?>
<tr>
<td><?php echo $row['category_name']; ?></td>
<td><img src="<?php echo $row['category_banner']; ?>" height="30px" width="100px"/></td>
<td><a href="editcategory.php?id=<?php echo $row['category_id']; ?>" >Edit</a></td>
<td><a href="deletecategory.php?id=<?php echo $row['category_id'];?>">Delete</a></td>
</tr>
<?php } ?>
</table>