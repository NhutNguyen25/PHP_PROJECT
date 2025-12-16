<?php
session_start();

// Hủy toàn bộ session
session_unset();
session_destroy();

// Nếu logout từ admin -> quay về trang login admin
if (isset($_GET['from']) && $_GET['from'] == 'admin') {
    header("Location: ../index.php?logout=success");
    exit();
}

// Ngược lại: logout user -> quay về trang chủ
header("Location: ../index.php?logout=success");
exit();
?>