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
<form action="addarea1.php" method="post">
Enter Area Name<input type="text" placeholder="Enter Area Name" name="ar" required><br>
Enter Area Pincode<input type="text" placeholder="Enter Area pin" name="pin" maxlength=6 required><br>
<div class="ab"><input type="submit" value="Add"></div>
</form>
</div>
</div>
</div>

<?php include('footer.php');?>

</body>
</html>