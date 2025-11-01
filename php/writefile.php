<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<?php
	$fp=fopen("myfile.txt","w");
	$txt="Hello\r\n";
	fwrite($fp,$txt);
	$txt="Hello Are You Ready\r\n";
	fwrite($fp,$txt);
	fclose($fp);
	?>
</body>
</html>