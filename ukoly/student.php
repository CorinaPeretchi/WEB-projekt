<?php
$points = [18, 24, 12, 30, 27, 9, 21, 15];
$points[] = 24;

echo "<h2>Část A </h2>";

echo "Počet žáků: " . count($points) . "<br>";
echo "První výsledek: " . $points[0] . " bodů<br>";
echo "Poslední výsledek: " . $points[count($points) - 1] . " bodů<br>";


echo "<h2>Část B</h2>";

echo "<ol>";

foreach ($points as $point) {
    echo "<li>$point bodů</li>";
}

echo "</ol>";


echo "<h2>Část C</h2>";

$sum = 0;
 foreach ($points as $point) {
    $sum += $point;
 }
 $average = round($sum / count($points), 2);

echo "Celkový součet bodů: $sum<br>";
echo "Průměrný počet bodů: $average<br>";


echo <h2>Část D</h2>";

$passed = 0;
$failed = 0;

foreach ($points as $point) {
    if ($point >= 15) {
        $passed++;
    } else {
        $failed++;
    }
}

echo "Test splnilo: $passed žáků<br>";
echo "Test nesplnilo: $failed žáků<br>";

echo "<h2>Část E</h2>";

