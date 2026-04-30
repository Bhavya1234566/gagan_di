<div id="nav">
			<ul>
			<li><a href="index.php" style="margin-left:30px;" class="nav_top"><strong>Home</strong></a></li>
			<li><strong><a href="aboutus.php" class="nav_top">About Us</a></strong></li>
			<li><strong><a href="latestproduct.php" class="nav_top">Products</a></strong></li>
			<li><a href="specials.php" class="nav_top"><strong>Specials</strong></a></li>
			<?php
			
			session_start();
			if($_SESSION['id']!='')
			{ ?>
			<li><strong><a href="admin/signout.php" class="nav_top">Sign Out</a></strong></li>
			<?php }
			else
			{ ?>
			<li><strong><a href="Login.php" class="nav_top">Sign In</a></strong></li>
			<?php }?>
			<li><a href="contactus.php" style="border-right:none;" class="nav_top"><strong>Contact Us</strong></a></li>
			</ul>
</div>
		
