<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<?php
	$n=8000;
	$hours=($n/3600);
	$remaning=$n%3600;
	$minutes=($remaning/60);
	$secends=$remaning%60;
	?>
	<table align="center" width="50%" height="100px" border="4" style="text-align: center;border-color:darkgreen">
		<tr>
			<td><?php echo round ($hours)?></td>
		</tr>
				<tr>
			<td><?php echo round ($minutes)?></td>
		</tr>
				<tr>
			<td><?php echo round ($secends)?></td>
		</tr>
</body>
</html>