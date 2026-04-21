
<?php

$student = [
    ["name" => "ساره", "grade" => 95, "age" => 20],
    ["name" => "شهد", "grade" => 88, "age" => 21],
    ["name" => "رهف", "grade" => 76, "age" => 22],
    ["name" => "لانا", "grade" => 64, "age" => 19],
    ["name" => "خالد", "grade" => 55, "age" => 23]
];

function calculateStatus($grade) {
    if ($grade >= 90) {
        return "ممتاز";
    } elseif ($grade >= 80) {
        return "جيد جداً";
    } elseif ($grade >= 70) {
        return "جيد";
    } elseif ($grade >= 60) {
        return "مقبول";
    } else {
        return "راسب";
    }
}

$total_score = 0;
$passed_count = 0;
$highest = $student[0]['grade'];
$lowest = $student[0]['grade'];
$student_count = count($student);

?>








