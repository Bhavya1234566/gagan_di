<?php
include('db.php');
$pid=$_GET['pid'];
$pcategory=$_POST['cname'];
$query="select category_id from category where category_name='$pcategory'";
$result=mysql_query($query);
if($result)
{
$row=mysql_fetch_array($result);
$cid=$row['category_id'];
$pname=$_POST['pname'];
$pdesc=$_POST['pdesc'];
$pcp=$_POST['cp'];
$psp=$_POST['sp'];
$pquan=$_POST['quan'];
$dis=$_POST['dis'];
$imgname=$_FILES['pfile']['name'];
$path="productimages/".$imgname;
move_uploaded_file($_FILES['pfile']['tmp_name'],$path);
$query1="update product set category_id='$cid',product_category='$pcategory',product_name='$pname',product_image='$path',product_desc='$pdesc',product_cp='$pcp',product_sp='$psp',product_quan='$pquan',discount='$dis' where product_id=$pid";
$result1=mysql_query($query1);


if($result1)
{
	header('location:viewproduct.php');
}
}
?>