<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
	<style>
		.even{
			text-align: center;
			color:white;
			background-color: darkblue;
		}
		.odd{
			text-align: center;
			color:white;
			background-color: darkred;
		}
		</style>
</head>

<body>
	<table align="center" width="200" height="100" border="3px" style="text-align: center">
		<caption>َAref</caption>
		<tr>
			<td>X</td>
			<td>Y</td>
		</tr>	
		<?php
		for($a=1;$a<=5;$a++){
			$d=($a%2==0)?"even":"odd";
			echo "<tr><td class='$d'>".$a."</td><td class='$d'>".($a+5)."</td></tr>";
		}
		?>
		</table>
</body>
</html>