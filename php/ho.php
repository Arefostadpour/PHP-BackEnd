<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<?php
	$t=date("H");
	if($t<"20"){
		echo "روز بخیر";
	}else{
		echo "شب بخیر";
	}
	?>
</body>
</html>
