<?php
session_start();
require_once('model/connect.php');

// Kiểm tra đăng nhập
if (!isset($_SESSION['id-user'])) {
    echo "Bạn cần đăng nhập để xem lịch sử đơn hàng.";
    exit();
}

$user_id = $_SESSION['id-user'];

// Lấy danh sách đơn hàng của user
$sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY date_order DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Lịch sử đơn hàng</title>
    <style>
    body {
        font-family: Arial;
        margin: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    table,
    th,
    td {
        border: 1px solid #ccc;
    }

    th,
    td {
        padding: 10px;
        text-align: left;
    }

    th {
        background: #eee;
    }
    </style>
</head>

<body>

    <h2>Lịch sử đơn hàng của bạn</h2>

    <?php if ($result->num_rows === 0): ?>
    <p>Bạn chưa có đơn hàng nào.</p>
    <?php else: ?>

    <table>
        <tr>
            <th>ID đơn</th>
            <th>Tổng tiền</th>
            <th>Ngày đặt</th>
            <th>Trạng thái</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= number_format($row['total']) ?> VNĐ</td>
            <td><?= $row['date_order'] ?></td>
            <td>
                <?= ($row['status'] == 1) ? "Đã xử lý" : "Chưa xử lý" ?>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>

    <?php endif; ?>

</body>

</html>