<html>
<head>

<title>Aref</title>
<style>
.mmm{border-collapse:collapse;border:1px solid;color:black;}
</style>
</head>

<body>
	
	<?php
	$price=23000;//کتاب
	$num=20;//تعداد
	$percent=10;//درصد تخفیف
	$total=$num*$price;//جمع مبلغ
	$discount=$total*$percent/100;//کل تخفیف
	$payble=$total-$discount;//پرداخت
	?>
	<table class="mmm" border="1" width="150" height="80">
	<tr>
	<td>total</td>
	<td>discount</td>
	<td>payble</td>
	</tr>
	<tr>
	<td><?php echo $total?></td>
	<td><?php echo $discount?></td>
	<td><?php echo $payble?></td>
	</table>
</body>
</html>
