<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<form method="get">
		<lable for="name">نام</lable>
		<input type="text" name="name"/>
		<br/>
		<lable for="family">فامیلی</lable>
		<input type="text" name="family"/> 
		<br/>
		<lable for="code">کدملی</lable>
		<input type="text" name="code"/> 
		<br/>
		<lable for="phone">تلفن</lable>
		<input type="text" name="phone"/>
		<br/>
		<lable for="class">کلاس</lable>
		<input type="text" name="class"/>
		<br/>
		<lable for="reshte"> نام رشنه</lable>
		<input type="text" name="reshte"/>
		<br/>
	</form>
	<?php
	$a=$_GET['name'];
	$b=$_GET['family'];
	$c=$_GET['code'];
	$d=$_GET['phone'];
	$e=$_GET['class'];
	$f=$_GET['reshte'];
	
	
	?>
</body>
</html>