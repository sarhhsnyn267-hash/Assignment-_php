
<?php include 'logic.php'; ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>كشف درجات الطلاب</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif;  padding: 40px;}
        .container { padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); max-width: 900px; margin: auto; }
        h2 { text-align: center; border-bottom: 2px  padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        stats-box { margin-top: 30px; padding: 20px; border-right: 5px solid ; border-radius: 5px; }
        
         </style>
</head>
<body>

<div class="container">
    <h2>جدول بيانات الطلاب</h2>

    <table>
        <thead>
            <tr>
                <th>اسم الطالب</th>
                <th>العمر</th>
                <th>الدرجة</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($student as $item): 
                $grade = $item['grade'];
                $status = calculateStatus($grade); 
           
                $total_score += $grade;
                if ($grade > $highest) $highest = $grade;
                if ($grade < $lowest) $lowest = $grade;
                if ($grade >= 60) $passed_count++;
            ?>
                <tr>
                    <td><?php echo $item['name']; ?></td>
                    <td><?php echo $item['age']; ?></td>
                    <td><?php echo $grade; ?></td>
                    <td><strong><?php echo $status; ?></strong></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="stats-box">
        <h3>الإحصائيات العامة:</h3>
        <p><strong>أعلى درجة:</strong> <?php echo $highest; ?></p>
        <p><strong>أقل درجة:</strong> <?php echo $lowest; ?></p>
        <p><strong>معدل درجات المجموعة:</strong> <?php echo number_format($total_score / $student_count, 2); ?></p>
        <p><strong>عدد الطلاب الناجحين (>= 60):</strong> <?php echo $passed_count; ?></p>
    </div>
</div>

</body>
</html>




