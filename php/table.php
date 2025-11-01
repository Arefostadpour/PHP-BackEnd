<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<table border="1" width="50%" height="100px">
	<tr>
		<td>
		<?php
		for($a=1;$a<=10;$a++)
		{
			echo "Number:$a <br />";
		}
		?></td>
		<td>
			<?php
			for($s=2;$s<=20;$s+=2)
			{
				echo "Number:$s <br />";
			}
			?>
			</td>
			<td>
				<?php
				$d=0;
				if($d+=2)
				{
					if($d+=2){
					echo "عدد زوج";
					}else{
						echo "عدد فرد";
					}
				}

				?>
			</td>
		</tr>

	</table>
</body>
</html>