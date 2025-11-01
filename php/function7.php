<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<?php
	$aref=array("ali"=>17,
			   "sara"=>45,
			   "mohammad"=>32);
	$name=array_keys($aref);
	print_r($name);
	echo "<br />".date("Y/m/d")."<br />";
	echo date("Y-m-d/H:i:s")."<br />";
	echo date("D,d,M")."<br />";
	
	
	?>
</body>
</html>