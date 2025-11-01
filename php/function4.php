<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<?php
	function test($y,$t=8,$d=1){
		$date="$y/$t/$d";
		return $date;
	}
	echo test(1403)."<br>";
	echo test(1403,10)."<br>";
	echo test(1403,6,9)."<br>";
	?>
</body>
</html>