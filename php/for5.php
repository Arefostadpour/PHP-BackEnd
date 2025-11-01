<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
	<style>
		.box{
			width: 300px;
			height: 190px;
			border:1px solid #16506D;
			float: right;
			margin: 5px;
			padding: 5px;
			text-align: center;
		}
		.box img{
			width: 100px;
			height: 80px;
		}
	
	</style>
</head>

<body>
	<?php
	for($a=1;$a<=8;$a++){?>
	<div class="box">
		<img src="14-عکس-برای-کافی-شاپ-چوبی-9.jpg">
		<h2>کاپوچینو<?=$a ?></h2>
	</div>
	<?php }?>
</body>
</html>