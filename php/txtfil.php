<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Data</title>
</head>
<body>
<?php
// تعریف آرایه داده‌ها
$studs = array(
    array('name' => 'ali', 'family' => 'amini', 'avg' => 17.5),
    array('name' => 'sara', 'family' => 'ahmadi', 'avg' => 18),
    array('name' => 'mitra', 'family' => 'akbari', 'avg' => 19.25)
);

// باز کردن فایل برای نوشتن
$fp = fopen('allstuds.txt', 'w');
if (!$fp) {
    die("خطا در باز کردن فایل برای نوشتن");
}

// نوشتن هدر به فایل
$line = "<b>name</b>,<b>family</b>,<b>avg</b>\r\n";
;
fwrite($fp, $line);

// نوشتن داده‌ها به فایل
foreach ($studs as $row) {
    $line = implode(',', $row);
    $line .= "\r\n"; // افزودن خط جدید
    fwrite($fp, $line);
}

// بستن فایل بعد از نوشتن
fclose($fp);
?>

<!-- نمایش جدول داده‌ها -->
<table width="600" align="center" border="1" cellspacing="0" cellpadding="5">
<!--
    <tr>
        <th>Name</th>
        <th>Family</th>
        <th>Average</th>
    </tr>
-->
    <?php
    // باز کردن فایل برای خواندن
    $fp = fopen('allstuds.txt', 'r');
    if (!$fp) {
        die("خطا در باز کردن فایل برای خواندن");
    }

    // خواندن خط به خط داده‌ها از فایل
    while (!feof($fp)) {
        $line = fgets($fp);
        if (trim($line) == '') {
            continue; // عبور از خطوط خالی
        }

        $row = explode(',', trim($line));
        
        // بررسی تعداد ستون‌ها برای جلوگیری از خطا
        if (count($row) == 3) {
            echo "<tr>";
            echo "<td>{$row[0]}</td>";
            echo "<td>{$row[1]}</td>";
            echo "<td>{$row[2]}</td>";
            echo "</tr>";
        }
    }

    // بستن فایل بعد از خواندن
    fclose($fp);
    ?>
</table>
</body>
</html>
