<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<?php
	$hour=date("H");
	if($hour<6){
		echo "بگیر بخواب <br/>";
		exit;
	}
	echo "بخواب بسه <br/>";
	echo "بیدار نشو<br/>";

	?>
</body>
</html>