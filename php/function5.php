<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<?php
	function add(&$e,&$r){
		$e=$e+3;
		$r=$r+5;
	}
	$o=40;
	$u=70;
	add($o,$u);
	echo "O:$o<br>U=$u";
	?>
</body>
</html>