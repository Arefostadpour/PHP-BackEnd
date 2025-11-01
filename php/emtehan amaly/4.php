<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<table width="100" height="70" border="1" align="center">
		<?php
		for($i=1;$i<=10;$i++)
			echo "<tr><td>".$i."</td><td>".($i*$i)."</td></tr>";
		?>
	</table>
</body>
</html>