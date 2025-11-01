<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<?php
	function Aref($day)
	{
		switch($day)
		{
			case 1:$nameday='شنبه';break;
			case 2:$nameday="یکشنبه";break;
			case 3:$nsmeday="دوشنبه";break;
			case 4:$nameday="سه شنبه";break;
			case 5:$nameday="چهارشنبه";break;
			case 6:$nameday="پنجشنبه";break;
			case 7:$nameday="جمعه";break;
			default:$nameday="نامعتبر";
		}
		return $nameday;
	}
	echo Aref(1)."<br />".Aref(5);
	
	?>
</body>
</html>