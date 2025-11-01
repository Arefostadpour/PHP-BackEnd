<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>نمایش اطلاعات دانش‌آموزان</title>
</head>

<body>
    <?php
    // تعریف داده‌های دانش‌آموزان
    $studs = array(
        array('name' => 'Ali', 'family' => 'Amini', 'avg' => 17.5),
        array('name' => 'Sara', 'family' => 'Ahmadi', 'avg' => 18),
        array('name' => 'Mitra', 'family' => 'Akbari', 'avg' => 19.75)
    );

    // نوشتن داده‌ها در فایل
    $filename = "Students.txt";
    $fp = fopen($filename, 'w');
    if ($fp) {
        // نوشتن هدر فایل
        fwrite($fp, "name,family,average\r\n");
        // نوشتن داده‌های دانش‌آموزان
        foreach ($studs as $row) {
            $line = implode(',', $row) . "\r\n";
            fwrite($fp, $line);
        }
        fclose($fp);
    } else {
        die("خطا: فایل باز نشد.");
    }
    ?>

    <!-- نمایش داده‌ها در جدول -->
    <table width="600" align="center" border="3">
        <tr>
            <th>نام</th>
            <th>نام خانوادگی</th>
            <th>میانگین</th>
        </tr>
        <?php
        // خواندن داده‌ها از فایل
        $fp = fopen($filename, "r");
        if ($fp) {
            // رد کردن خط هدر
            fgets($fp);
            // خواندن و نمایش داده‌ها
            while (($line = fgets($fp)) !== false) {
                $row = explode(',', trim($line));
                if (count($row) === 3) {
                    echo "<tr>
                        <td>{$row[0]}</td>
                        <td>{$row[1]}</td>
                        <td>{$row[2]}</td>
                    </tr>";
                } else {
                    echo "<tr><td colspan='3'>خطا در خواندن خط: $line</td></tr>";
                }
            }
            fclose($fp);
        } else {
            echo "<tr><td colspan='3'>خطا: فایل باز نشد.</td></tr>";
        }
        ?>
    </table>
</body>
</html>

</body>
</html>