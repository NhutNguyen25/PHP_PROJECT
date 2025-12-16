<?php
session_start();
require_once 'model/connect.php';

// Kiểm tra giỏ hàng
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: index.php");
    exit();
}

// Lấy dữ liệu từ form
$fullname = trim($_POST['fullname'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$note = trim($_POST['note'] ?? '');
$user_id = intval($_POST['id-user'] ?? 0);

// Validate cơ bản
if ($fullname === '' || $phone === '' || $address === '') {
    die("Vui lòng nhập đầy đủ thông tin (họ tên, số điện thoại, địa chỉ).");
}

// Tính tổng
$total = 0.0;
foreach ($_SESSION['cart'] as $it) {
    $total += floatval($it['price']) * intval($it['quantity']);
}

$date_order = date("Y-m-d H:i:s");
$status = 0; // trạng thái mặc định mới tạo

// 1) Insert vào bảng orders (theo cấu trúc DB hiện tại)
$sql_order = "INSERT INTO orders (`total`, `date_order`, `status`, `user_id`) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql_order);
if (!$stmt) {
    die("Lỗi chuẩn bị lệnh INSERT orders: " . $conn->error);
}
$stmt->bind_param("dsii", $total, $date_order, $status, $user_id);
$ok = $stmt->execute();
if (!$ok) {
    die("Lỗi INSERT orders: " . $stmt->error);
}
$order_id = $stmt->insert_id;
$stmt->close();

if (!$order_id || $order_id <= 0) {
    die("Không tạo được đơn hàng (order_id = 0). Hãy kiểm tra cấu trúc bảng orders.");
}

// 2) Insert từng sản phẩm vào product_order
// product_order có cấu trúc: (product_id, order_id, quantity)
$sql_item = "INSERT INTO product_order (`product_id`, `order_id`, `quantity`) VALUES (?, ?, ?)";
$stmt_item = $conn->prepare($sql_item);
if (!$stmt_item) {
    die("Lỗi chuẩn bị lệnh INSERT product_order: " . $conn->error);
}

foreach ($_SESSION['cart'] as $it) {
    $product_id = intval($it['id']);    // mình dùng 'id' từ session cart
    $quantity = intval($it['quantity']);
    $stmt_item->bind_param("iii", $product_id, $order_id, $quantity);
    $ok2 = $stmt_item->execute();
    if (!$ok2) {
        // Nếu có lỗi, bạn có thể log, rollback manual, hoặc die
        die("Lỗi INSERT product_order (product_id={$product_id}): " . $stmt_item->error);
    }
}
$stmt_item->close();

// 3) Lưu dữ liệu để order_success hiển thị (orders table không lưu tên/địa chỉ)
$_SESSION['order_success'] = [
    'order_id'   => $order_id,
    'fullname'   => $fullname,
    'phone'      => $phone,
    'address'    => $address,
    'note'       => $note,
    'total'      => $total,
    'date_order' => $date_order
];

// 4) Xóa giỏ hàng (nếu muốn)
unset($_SESSION['cart']);

// 5) Chuyển sang trang thành công
header("Location: order_success.php?id=" . $order_id);
exit();