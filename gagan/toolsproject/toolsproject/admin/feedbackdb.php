<?php 
include('home.php');
include('db.php');
$nor=5;
 $pagenum=1;
 if(isset($_GET['page'])){
  $pagenum=$_GET['page'];
 }
 $offset=($pagenum-1)*$nor;
$query="select * from users_feedback limit ".$offset.",".$nor;
 $result=mysql_query($query);
?>
<table border="5" align="center" bordercolor="#006A6A" cellspacing="0" cellpadding="2">
<tr>
<th>Name</th>
<th>Email</th>
<th>Phn. No.</th>
<th>Comment</th>
<th>Delete</th>
</tr>
<?php 
$counter=1;
while($row=mysql_fetch_array($result)){?>
<tr>

<td><?php echo $row['sender_name'];?></td>
<td><?php echo $row['email'];?></td>
<td><?php echo $row['phn_no'];?></td>
<td><?php echo $row['comment'];?></td>
<td><a href="deletefeedback.php?msg=<?php echo $row['id'];?> ">Delete</a></td>
</tr>

<?php
$counter++;
}
$sql="select * from users_feedback";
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
    $url="feedbackdb.php?page=".$i;
	$nav.='<a href='.$url.'>'.$i.'</a>';
   }
 }

?>
<tr>
<td colspan="5" align="center"><?php echo $nav;?></td>
</tr>
</table>