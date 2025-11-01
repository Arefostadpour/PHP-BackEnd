<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<?php
	$digit=12;
	switch($digit){
		case 1:$alpha="one";break;
			case 2:$alpha="two";break;
			case 3:$alpha="three";break;
			case 4:$alpha="fuor";break;
			case 5:$alpha="five";break;
			case 6:$alpha="six";break;
			case 7:$alpha="seven";break;
			case 8:$alpha="eight";break;
			case 9:$alpha="nine";break;
			case 10:$alpha="ten";break;	
		default:$alpha="Error";
	}
	echo $alpha;
	
	?>
</body>
</html>