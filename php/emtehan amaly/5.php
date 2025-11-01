<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<?php
	function aref($a,&$r){
		$a=$a+$a;
		$r=$r*$r;
	}
	$t=20;
	$y=40;
	aref($t,$y);
	echo "A:$t , B:$y";
	
	?>
</body>
</html>