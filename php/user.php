<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<?php
	$User="aref";
	$Password="1234";
	if($User=="aref" && $Password=="1234"){ ?>
	<div style="background-color: darkgreen;color: aliceblue;" align="center">
		<p>خوش امدید</p>	
	</div>
	<?php }else{?>
	<div style="background-color:red;color: aliceblue;" align="center">رمز عبور یا نام کاربری اشتباه است.</div>
	<?php }?>
</body>
</html>