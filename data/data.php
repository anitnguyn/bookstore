<?php

// Chủ đề chỉ khai báo một lần; mỗi sách liên kết đến chủ đề bằng ma_chu_de.
// Mã chủ đề và mã sách là khóa trong hai mảng tương ứng.
$data = [
    'chu_de' => [
        'TT' => 'Tiểu thuyết',
        'DK' => 'Du ký',
        'KH' => 'Khoa học',
        'TN' => 'Thiếu nhi',
    ],
    'sach' => [
        'B01' => ['ten' => 'Ngày gió trở về', 'tac_gia' => 'Bảo Ngân', 'gia' => 78000, 'so_luong' => 4, 'ma_chu_de' => 'TT'],
        'B02' => ['ten' => 'Quán nhỏ cuối phố', 'tac_gia' => 'Đình Khôi', 'gia' => 95000, 'so_luong' => 0, 'ma_chu_de' => 'TT'],
        'B03' => ['ten' => 'Dọc miền nắng gió', 'tac_gia' => 'Hồng Phúc', 'gia' => 125000, 'so_luong' => 3, 'ma_chu_de' => 'DK'],
        'B04' => ['ten' => 'Con đường qua núi', 'tac_gia' => 'Hải Yến', 'gia' => 89000, 'so_luong' => 8, 'ma_chu_de' => 'DK'],
        'B05' => ['ten' => 'Vũ trụ trong mắt em', 'tac_gia' => 'Tuấn Minh', 'gia' => 165000, 'so_luong' => 2, 'ma_chu_de' => 'KH'],
        'B06' => ['ten' => 'Bí mật của nước', 'tac_gia' => 'Quỳnh Chi', 'gia' => 72000, 'so_luong' => 0, 'ma_chu_de' => 'KH'],
        'B07' => ['ten' => 'Bạn thỏ và cơn mưa', 'tac_gia' => 'Mộc Lan', 'gia' => 68000, 'so_luong' => 5, 'ma_chu_de' => 'TN'],
        'B08' => ['ten' => 'Hộp màu kỳ diệu', 'tac_gia' => 'An Khang', 'gia' => 112000, 'so_luong' => 1, 'ma_chu_de' => 'TN'],
    ],
];
