<?php
session_start();
require_once 'model/connect.php';

// Nếu giỏ hàng trống -> chuyển về trang sản phẩm
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: index.php");
    exit();
}

// Tính tổng
$total = 0;
foreach ($_SESSION['cart'] as $it) {
    $total += $it['price'] * $it['quantity'];
}

// Nếu user đã login và lưu user_id -> bạn có thể dùng $_SESSION['user_id']
$user_id = $_SESSION['user_id'] ?? 0;
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">
        <h2>Thanh toán</h2>

        <div class="row">
            <div class="col-md-6">
                <h4>Thông tin nhận hàng</h4>
                <form action="process_checkout.php" method="post">
                    <div class="mb-3">
                        <label class="form-label">Họ và tên</label>
                        <input type="text" name="fullname" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Địa chỉ</label>
                        <textarea name="address" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ghi chú (không bắt buộc)</label>
                        <textarea name="note" class="form-control" rows="2"></textarea>
                    </div>

                    <!-- Lưu user_id ẩn nếu có -->
                    <input type="hidden" name="user_id" value="<?= htmlspecialchars($user_id) ?>">

                    <button type="submit" class="btn btn-success">Xác nhận đặt hàng (<?= number_format($total) ?>
                        đ)</button>
                </form>
            </div>

            <div class="col-md-6">
                <h4>Đơn hàng (tóm tắt)</h4>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>SL</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['cart'] as $item): 
                        $subtotal = $item['price'] * $item['quantity']; ?>
                        <tr>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td><?= number_format($subtotal) ?> đ</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <h5 class="text-end">Tổng: <strong><?= number_format($total) ?> đ</strong></h5>
            </div>
        </div>
    </div>
</body>

</html>