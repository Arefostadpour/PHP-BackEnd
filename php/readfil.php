<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<?php
	$fp=fopen("myfile.txt","r");
	while(!feof($fp))
	{
		echo fgetc($fp)."<br />";
		
	}
	fclose($fp);
	?>
</body>
</html>