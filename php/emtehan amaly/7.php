<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<?php
	$tool=$_POST['tool'];
	$arz=$_POST['arz'];
	$mas=$tool*$arz;
	$mohit=($tool+$arz)*2;
	echo "مساحت:$mas,محیط:$mohit";
	?>
	
	<form action="7.php" method="post" enctype="multipart/form-data">
		<br/>
		طول<br/>
		<input type="number" name="tool"><br/>
		عرض<br/>
		<input type="number" name="arz"><br/>
		<input type="submit" value="ارسال">
	
	</form>
</body>
</html>