<?php
// BT4: Máy tính đơn giản dùng GET
// Input: a, b truyền qua URL
// Output: Tổng, hiệu, tích, thương

// Lấy dữ liệu từ URL
$a = $_GET['a'];
$b = $_GET['b'];

// In tiêu đề
echo "<h3>Kết quả tính toán</h3>";

// In kết quả dạng danh sách
echo "<ul>";
echo "<li>Tổng: " . ($a + $b) . "</li>";
echo "<li>Hiệu: " . ($a - $b) . "</li>";
echo "<li>Tích: " . ($a * $b) . "</li>";

// Kiểm tra chia cho 0
if ($b != 0) {
    echo "<li>Thương: " . ($a / $b) . "</li>";
} else {
    echo "<li>Không thể chia cho 0</li>";
}
echo "</ul>";
?>