<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body dir="rtl">
	<form action="62.php" method="post" enctype="multipart/form-data" align="center">
		<h2>فرم دانش اموز</h2>
		نام<br/>
		<input type="text" name="name"><br/>
		کلمه عبور<br/>
		<input type="password" name="pass"><br/>
		جنسیت<br/>
		<input type="radio" name="gender" value="1" checked>پسر<br/>
		<input type="radio" name="gender" value="2">دختر<br/>
		علاقه مندی ها<br/>
		<input type="checkbox" name="music">موسیقی<br/>
		<input type="checkbox" name="sport">ورزش<br/>
		<input type="checkbox" name="more">سایر<br/>
		تصویر<br/>
		<input type="file" name="photo"><br/>

		<input type="submit" name="btn1" value="ارسال">
		<input type="reset" name="btn2" value="پاک کردن"><br/>
	</form>
</body>
</html>