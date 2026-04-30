<?php
include('db.php');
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
$gallery=$_POST['g'];
$dis=$_POST['dis'];

$imgname=$_FILES['pfile']['name'];
$path="productimages/".$imgname;
move_uploaded_file($_FILES['pfile']['tmp_name'],$path);
$query1="insert into product(product_category,category_id,product_name,product_image,product_desc,product_cp,product_sp,product_quan,add_2_gallery,discount) values('$pcategory','$cid','$pname','$path','$pdesc','$pcp','$psp','$pquan','$gallery','$dis')";
$result1=mysql_query($query1);
if($result)
{
	header('location:addproduct.php');
}
}
?>