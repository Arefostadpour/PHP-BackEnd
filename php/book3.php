<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body dir="rtl">
	<?php
	$bname=$_POST['name'];
	$cv_fname=$_FILES['cover']['name'];
	$cv_tname=$_FILES['cover']['tmp_name'];
	move_uploaded_file($cv_tname,"cover/$cv_fname");
	$cn_fname=$_FILES['content']['name'];
	$cn_tname=$_FILES['content']['tmp_name'];
	move_uploaded_file($cn_tname,"contents/$cn_fname");
	?>
	
	<h1>نام کتاب <?=$bname?></h1>
	<h3>
		<a href="contents/<?=$cn_fname?>">دانلود متن</a>
	</h3>
	<img src="cover/<?=$cv_fname?>" width="200" height="300" />
	
</body>
</html>