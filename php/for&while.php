<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<table align="center" width="50%" height="100px" border="4" style="text-align: center;border-color:darkgreen">
		<tr>
			<th>سال</th>
			<th>دانش اموزان</th>
		</tr>
		<?php
		$a=1403;
		$n=8000000;
		while($a<=1411){?>
		<tr>
			<td><?= $a ?></td><td><?= $n+=3000 ?></td>
		</tr>
		<?php $a++; }?>
	</table>
</body>
</html>