<? php
include('db.php');
include('home.php');
echo $con;
$query="select * from category";
echo $query;
$result=mysql_query($query);
?>