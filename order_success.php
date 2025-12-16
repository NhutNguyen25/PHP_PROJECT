<?php
session_start();
require_once 'model/connect.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$order_id = intval($_GET['id']);

// Lấy thông tin order từ DB
$sql = "SELECT * FROM orders WHERE id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Lỗi prepare select order: " . $conn->error);
}
$stmt->bind_param("i", $order_id);
$stmt->execute();
$res = $stmt->get_result();
$order = $res->fetch_assoc();
$stmt->close();

if (!$order) {
    echo "<p>Đơn hàng không tồn tại!</p>";
    exit();
}

// Lấy sản phẩm thuộc đơn (join products để có tên, hình)
$sql_items = "
    SELECT po.product_id, po.quantity, p.name, p.price, p.image
    FROM product_order po
    LEFT JOIN products p ON p.id = po.product_id
    WHERE po.order_id = ?
";
$stmt2 = $conn->prepare($sql_items);
if (!$stmt2) {
    die("Lỗi prepare select items: " . $conn->error);
}
$stmt2->bind_param("i", $order_id);
$stmt2->execute();
$res2 = $stmt2->get_result();
$items = $res2->fetch_all(MYSQLI_ASSOC);
$stmt2->close();

// Lấy thông tin bổ sung được lưu trong session (fullname, phone, address)
$info = $_SESSION['order_success'] ?? null;
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <title>Đặt hàng thành công</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
    .cart-img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 6px;
    }
    </style>
</head>

<body>
    <div class="container mt-4">
        <div class="alert alert-success">
            <h4>🎉 Đặt hàng thành công!</h4>
            <p>Mã đơn hàng: <strong>#<?= $order_id ?></strong></p>
        </div>

        <div class="row">
            <div class="col-md-6">
                <h5>Thông tin người nhận</h5>
                <?php if ($info): ?>
                <p><strong>Họ tên:</strong> <?= htmlspecialchars($info['fullname']) ?></p>
                <p><strong>Điện thoại:</strong> <?= htmlspecialchars($info['phone']) ?></p>
                <p><strong>Địa chỉ:</strong> <?= nl2br(htmlspecialchars($info['address'])) ?></p>
                <?php if (!empty($info['note'])): ?>
                <p><strong>Ghi chú:</strong> <?= nl2br(htmlspecialchars($info['note'])) ?></p>
                <?php endif; ?>
                <?php else: ?>
                <p>(Không có thông tin khách lưu trong session)</p>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <h5>Chi tiết đơn hàng</h5>
                <p><strong>Tổng tiền (orders.total):</strong> <?= number_format($order['total']) ?> đ</p>
                <p><strong>Ngày đặt:</strong> <?= $order['date_order'] ?></p>
                <p><strong>Trạng thái:</strong> <?= $order['status'] == 0 ? 'Mới' : $order['status'] ?></p>
            </div>
        </div>

        <hr>

        <h5>Sản phẩm</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Hình</th>
                    <th>Sản phẩm</th>
                    <th>Số lượng</th>
                    <th>Giá</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $it): 
                $price = $it['price'] ?: 0;
                $subtotal = $price * $it['quantity'];
            ?>
                <tr>
                    <td>
                        <?php if (!empty($it['image'])): ?>
                        <img src="<?= htmlspecialchars($it['image']) ?>" class="cart-img">
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($it['name'] ?? 'Sản phẩm #'.$it['product_id']) ?></td>
                    <td><?= $it['quantity'] ?></td>
                    <td><?= number_format($price) ?> đ</td>
                    <td><?= number_format($subtotal) ?> đ</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="text-end">
            <a href="index.php" class="btn btn-primary">Quay về trang chủ</a>
            <a href="orders_history.php" class="btn btn-outline-secondary">Xem lịch sử đơn hàng</a>
        </div>
    </div>
</body>

</html>