<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<?php
	$e=10;
	function add(){
		
	global $e;
	$e=$e+500;
	}
	echo "Before:$e <br />";
	add();
	echo "After:$e";
	
	?>
</body>
</html>