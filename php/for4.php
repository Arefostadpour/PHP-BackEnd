<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
	<style>
		.rr::after{
			content: "سلام";
			background-color: cadetblue;
			
		}
	</style>	
</head>

<body>
	<table align="center" width="200" height="100" border="3" style="text-align: center;border-color: aquamarine;">
		<tr>
			<td>ردیف</td>
			<td>امتیاز</td>
		</tr>
		<?php
		for($a=20;$a<=50;$a++)
		{
			echo "<tr><td class='rr'>".$a."</td><td>".($a*$a)."</td></tr>";
		}
		?>
</body>
</html>