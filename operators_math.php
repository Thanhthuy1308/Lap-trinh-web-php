<?php
// BT3: Tính chu vi và diện tích hình tròn
// Input: Bán kính r
// Output: Chu vi và diện tích

$r = 5;
$pi = 3.14;

$chuVi = 2 * $pi * $r;
$dienTich = $pi * $r * $r;

echo "<h3>Hình tròn</h3>";
echo "Bán kính: $r <br>";
echo "Chu vi: $chuVi <br>";
echo "Diện tích: $dienTich <br>";
?>