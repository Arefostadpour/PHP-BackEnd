<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<?php
	function formatDate($r,$t,$y){
		$date2="$r/$t/$y";
		return $date2;
	}
	echo formatDate(1403,9,21);
	$test=formatDate(1403,9,21);
	echo "<br />".$test;
	
	?>
	<?php
	function Aref($d,$h,$s){
		$day="$d,$h,$s";
		return $day;
	}
	echo Aref(8,744,45);
	$test2=Aref(8,744,45);
	echo "<br />".$test2;
	?>
</body>
</html>