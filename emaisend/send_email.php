<?php
// Bật hiển thị lỗi
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Import PHPMailer thủ công
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Khởi tạo biến
$message = "";

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    // Lấy dữ liệu từ form
    $to_email = $_POST['to_email'] ?? '';
    $to_name = $_POST['to_name'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $body = $_POST['body'] ?? '';
    

    
    try {
        // Tạo đối tượng PHPMailer
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        // Cấu hình server (ví dụ Gmail)
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'lacvn2468@gmail.com'; // Thay bằng email của bạn
        $mail->Password = 'jtyg tcvy kaze octk';    // Thay bằng mật khẩu ứng dụng
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        
        // Thiết lập ngôn ngữ (tùy chọn)
        if (file_exists('PHPMailer/language/phpmailer.lang-vi.php')) {
            $mail->setLanguage('vi', 'PHPMailer/language/');
        }
        
        // Thiết lập người gửi/nhận
        $mail->setFrom('lacvn2468@gmail.com', "buitienlac");
        $mail->addAddress($to_email, $to_name);
        $mail->addReplyTo('lacvn2468@gmail.com', "buitienlac");
        
        // Nội dung email
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->AltBody = strip_tags($body);
        
        // Gửi email
        if ($mail->send()) {
            $message = 'Email đã được gửi thành công!';
        } else {
            $message = 'Không thể gửi email. Lỗi: ' . $mail->ErrorInfo;
        }
        
    } catch (Exception $e) {
        $message = "Có lỗi xảy ra: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Gửi Email</title>
</head>
<body>
    <h2>Form Gửi Email</h2>
    
    <?php if(!empty($message)): ?>
        <div style="color: <?php echo strpos($message, 'thành công') !== false ? 'green' : 'red'; ?>;">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div>
            <label>Email người gửi:</label><br>
            <input type="email" name="from_email" required>
        </div>
        
        <div>
            <label>Tên người gửi:</label><br>
            <input type="text" name="from_name">
        </div>
        
        <div>
            <label>Email người nhận:</label><br>
            <input type="email" name="to_email" required>
        </div>
        
        <div>
            <label>Tên người nhận:</label><br>
            <input type="text" name="to_name">
        </div>
        
        <div>
            <label>Tiêu đề:</label><br>
            <input type="text" name="subject" required>
        </div>
        
        <div>
            <label>Nội dung:</label><br>
            <textarea name="body" rows="5" required></textarea>
        </div>
        
        <br>
        <button type="submit">Gửi Email</button>
    </form>
</body>
</html>