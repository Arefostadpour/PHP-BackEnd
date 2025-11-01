<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
		<?php
	$day="Fri";
	$eday="";
	$fday="";
	switch($day){
		case"Sat":$eday='Saturday';$fday="شنبه";break;
			
		case"Sun":$eday="Sunday";$fday="یکشنبه";break;
			
		case"Mon":$eday="Monday";$fday="دوشنبه";break;
			
		case"Tus":$eday="Tusday";$fday="سه شنبه";break;
			
		case"Wed":$eday="Wednsday";$fday="چهارشنبه";break;
			
		case"Tur":$eday="Tursday";$fday="پنجشنبه";break;
			
		case"Fri":$eday="Friday";$fday="جمعه";break;
			
	}
	echo "English:$eday"."<br />"."Farsi	:$fday";
	?>
</body>
</html>