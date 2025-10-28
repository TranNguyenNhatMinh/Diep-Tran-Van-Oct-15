<?php
// -------------------------------
// Bước 1: Khởi tạo session
// -------------------------------

// Hàm này phải được đặt ở đầu file PHP, trước khi in ra bất kỳ nội dung HTML nào.
// Nó kiểm tra xem session đã được tạo chưa, nếu chưa thì PHP sẽ tự động tạo một session mới.
session_start();


// -------------------------------
// Bước 2: Lấy ID của session
// -------------------------------

// Hàm session_id() trả về ID (mã định danh) của session hiện tại.
// Mỗi người dùng sẽ có một mã ID riêng biệt, PHP tạo ra ngẫu nhiên.
$session_id = session_id();


// -------------------------------
// Bước 3: Hiển thị session ID ra màn hình
// -------------------------------

// Dùng echo để in ra nội dung. 
// Ở đây, mình nối chuỗi bằng dấu chấm (.) để ghép text và biến lại với nhau.
echo "Session ID của bạn là: " . $session_id;

?>
