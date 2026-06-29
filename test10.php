<?php
// TODO 1: تعريف المصفوفة
$people = [
    ["name" => "أحمد", "job" => "مطور ويب", "age" => 25],
    ["name" => "سارة", "job" => "مصممة", "age" => 22],
    ["name" => "خالد", "job" => "مهندس", "age" => 30]
];

// TODO 2: دالة لحساب العدد
function getCount($list) {
    return count($list);
}

// TODO 3: الحصول على التاريخ
$today = date("Y-m-d");

// TODO 4: حلقة التكرار للعرض
foreach ($people as $person) {
    echo "<div class='card'>";
    echo "<h3>" . $person['name'] . "</h3>";
    echo "<p>" . $person['job'] . "</p>";
    echo "</div>";
}

// TODO 5: طباعة العدد
echo "إجمالي الأشخاص: " . getCount($people);

// TODO 6: طباعة التاريخ
echo "<br>التاريخ: " . $today;
?>