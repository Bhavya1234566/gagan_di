<?php
error_reporting(0);
session_start();
if($_SESSION['id']!='')
{
?>
<table align="center">
<tr>
<td width="120px"><a href="addcategory.php">Add Category</a></td>
<td width="120px"><a href="viewcategory.php">View Category</a></td>
<td width="120px"><a href="addproduct.php">Add Product</a></td>
<td width="120px"><a href="viewproduct.php">View Product</a></td>
<td width="120px"><a href="sitename.php">Site Banner</a></td>
<td width="120px"><a href="viewgallery.php">View Gallery</a></td>
<td width="120px"><a href="feedbackdb.php">View Feedbacks</a></td>
<td width="120px"><a href="contact.php">Contact Page</a></td>
<td width="120px"><a href="signout.php">Sign Out</a></td>

</tr>
</table>
<br /><br />
<?php } ?>