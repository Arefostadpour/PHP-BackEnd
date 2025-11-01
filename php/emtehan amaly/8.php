<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<?php
	$fp=fopen("Aref.text","w");
	$t="Hello Aref\r\n";
	fwrite($fp,$t);
	$text="How Aref you?\r\n";
	fwrite($fp,$text);
	fclose($fp);
	
	?>
</body>
</html>