<?php 
include('home.php');
include('db.php');
$nor=5;
 $pagenum=1;
 if(isset($_GET['page'])){
  $pagenum=$_GET['page'];
 }
 $offset=($pagenum-1)*$nor;

$query="select * from product limit ".$offset.",".$nor;
$result=mysql_query($query);
?>
<table border="5" align="center" bordercolor="#006A6A" cellspacing="0">
<tr>
<th>Category Name</th>
<th>Product Name</th>
<th>Image</th>
<th>Description</th>
<th>Cost Price</th>
<th>Selling Price</th>
<th>Quantity</th>
<th>Update/Delete</th>
<th>Add to Gallary</th>
</tr>
<tr>
<?php 
$counter=1;
while($row=mysql_fetch_array($result))
{
?>
<td><?php echo $row['product_category']; ?></td>
<td><?php echo $row['product_name']; ?></td>
<td><img src="<?php echo $row['product_image']; ?>" height="50px" width="50px" /></td>
<td><textarea cols="15" rows="5"><?php echo $row['product_desc'];?></textarea></td>
<td><?php echo $row['product_cp']; ?></td>
<td><?php echo $row['product_sp']; ?></td>
<td><?php echo $row['product_quan']; ?></td>
<td><a href="editproduct.php?pid=<?php echo $row['product_id']; ?> ">Edit</a>/<a href="deleteproduct.php?pid=<?php echo $row['product_id']; ?> ">Delete</a></td>
<td><a href="add2gallery.php?pid=<?php echo $row['product_id']; ?>">Add to gallery</a></td>
</tr>
<?php
$counter++;
}
$sql="select * from product";
$result_sql=mysql_query($sql);
$num=mysql_num_rows($result_sql);
$max=ceil($num/$nor);
$nav='';
 for($i=1;$i<=$max;$i++){
  if($i==$pagenum)
   {
   $nav.=$i;
   }
   else 
   {
    $url="viewproduct.php?page=".$i;
	$nav.='<a href='.$url.'>'.$i.'</a>';
   }
 }

?>
<tr>
<td colspan="9" align="center"><?php echo $nav;?></td>
</tr>
</table>
