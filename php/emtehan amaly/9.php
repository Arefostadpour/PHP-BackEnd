<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<form action="9.php" method="post" enctype="multipart/form-data">
		نام:<br/>
		<input type="text" name="name">
		نام خانوادگی:<br/>
		<input type="text" name="family">
		<input type="submit" value="ارسال">
	</form>
	<?php
	$r=fopen("Aref.text","w");
	$name=$_POST['name'];
	fwrite($r,$name);
	$family=$_POST['family'];
	fwrite($r,$family);
	fclose($r);
	?>
</body>
</html>