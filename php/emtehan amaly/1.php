<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<?php
	$price=23000;
	$num=20;
	$percent=10;
	$total=$price*$num;
	$discount=$total*$percent/100;
	$payble=$total-$discount;
	?>
	<table width="100" height="70" align="center" border="1">
		<tr>
		<td>TOTAL</td>
		<td>DISCOUNT</td>
		<td>PAYBLE</td>
		</tr>
		<tr>
			<td><?php echo $total;?></td>
			<td><?php echo $discount;?></td>
			<td><?php echo $payble;?></td>
		</tr>
	
	</table>
</body>
</html>