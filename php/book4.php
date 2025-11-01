<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
	<?php 
	$bname= $_POST['bname'];
	$cv_fname= $_FILES['cover']['name'];
	$cv_tname= $_FILES['cover']['tmp_name'];
	$cv_fsize= $_FILES['cover']['size'];
	$cn_fname= $_FILES['content']['name'];
	$cn_tname= $_FILES['content']['tmp_name'];
	$cn_fsize= $_FILES['content']['size'];
	$arrors=array();
	/*
	بهدست آوردن پسوند تصویر روی جلد 
	*/
	$arr = explode('.', $cv_fname );
	$cv_ext = end($arr);
	/*
	بهدست آوردن پسوند فایل محتوا //
	*/
	$arr = explode('.', $cn_fname );
	$cn_ext = end($arr);
	/*
	بررسی درستی پسوند و اندازه فایلها //
	*/
	if ( $cv_ext!='jpg' && $cv_ext!='png')
	'فرمت تصویر جلد قابل قبول نیست';
	if($cv_fsize > 100*1024 )
	$errors[]='اندازه تصویر جلد بیش از حد مجاز است';
	if ( $cn_ext!='pdf  ' )
	$errors[]='فرمت فایل محتوا قابل قبول نیست';
	if( $cn_fsize > 500*1024 )
	$errors[]='اندازه فایل محتوا بیش از حد مجاز است';
	if (count($errors)==0) {
	 move_uploaded_file($cv_tname , "covers/$cv_fname");
	 move_uploaded_file($cn_tname,"contents/$cn_fname");
	} else {
	echo "<ul>";
	foreach($errors as $err)
	echo "<li> $err </li>";
	echo "</ul>";
	}
?>
</body>
</html>