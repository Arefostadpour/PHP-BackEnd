<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<?php
	$r=fopen("Aref.text","r");
	while(!feof($r)){
		echo fgets($r);
	}
	fclose($r);
	?>
</body>
</html>