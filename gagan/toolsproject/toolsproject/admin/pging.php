<?php
$con=mysql_connect('localhost','root','');
 if(!$con){
  die('could not connect'.mysql_error());
 } 
 mysql_select_db("project",$con);
 $nor=1;
 $pagenum=1;
 if(isset($_GET['page'])){
  $pagenum=$_GET['page'];
 }
 $offset=($pagenum-1)*$nor;
 $query="select * from product limit ".$offset.",".$nor;
 $result=mysql_query($query);
?>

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
    $url="paging.php?page=".$i;
	$nav.='<a href='.$url.'>'.$i.'</a>';
   }
 }

?>
<table>
<tr>
<td  align="center"><?php echo $nav;?></td>
</tr>
</table>