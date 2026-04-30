<?php

include('db.php');
$q="select * from add_area where area_id=".$_REQUEST['ciii'];
$res=mysql_query($q);
$rr=mysql_fetch_array($res);

?>


<html
><head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Crime Repporting</title>
<link href="css/style1.css" rel="stylesheet">
</head>

<body>

<div class="main21">
<div class="main21_inner">
<div class="left21">
<img src="images/logo.png" width=100>
</div>
<div class="right21"> <h1>welcome to Admin Panel</h1></div>

<div class="clearfix"></div>
</div>
</div>

<?php include('navigation.php');?>
<div class="main12">
<div class="main12_inner">
<div class="center">
<h1>Add City</h1>
<form action="updatear1.php" method="post">
<input type="hidden" name="xx" id="xx" value="<?php echo $rr['area_id'];?>">
Enter Area:<input type="text" placeholder="Enter area" name="ar" value="<?php echo $rr['area_name'];?>"><br>
Enter Area Pincode<input type="text" placeholder="Enter Area pin" name="pin" maxlength=6 value="<?php echo $rr['area_pin'];?>"><br?
<div class="ab"><input type="submit" value="Update"></div>
</form>
</div>
</div>
</div>

<?php include('footer.php');?>

</body>
</html>