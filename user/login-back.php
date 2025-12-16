<?php
    session_start();
    error_reporting(E_ALL ^ E_DEPRECATED);
    require_once('../model/connect.php'); 

    if (isset($_POST['submit']))
    {
        // Bảo mật cơ bản: Sử dụng mysqli_real_escape_string
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);
        
        $user_data = false;

        // -----------------------------------------------------
        // BƯỚC 1: KIỂM TRA TÀI KHOẢN ADMIN TRONG BẢNG 'admin' 
        // LƯU Ý: Bảng này đang dùng mật khẩu PLAIN TEXT, rất kém bảo mật!
        // -----------------------------------------------------
        $sql_admin = "SELECT id, username FROM admin WHERE username = '$username' AND password = '$password'";
        $res_admin = mysqli_query($conn, $sql_admin);
        
        if (mysqli_num_rows($res_admin) > 0) {
            $user_data = mysqli_fetch_assoc($res_admin);
            // Thiết lập role cứng là 1 (Admin) cho tài khoản này
            $user_data['role'] = 1; 
        }

        // -----------------------------------------------------
        // BƯỚC 2: KIỂM TRA TÀI KHOẢN NGƯỜI DÙNG/STAFF TRONG BẢNG 'users'
        // Bảng này dùng mật khẩu MD5
        // -----------------------------------------------------
        if (!$user_data) {
            $sql_users = "SELECT id, username, role FROM users WHERE username = '$username' AND password = md5('$password')";
            $res_users = mysqli_query($conn, $sql_users);

            if (mysqli_num_rows($res_users) > 0) {
                $user_data = mysqli_fetch_assoc($res_users);
            }
        }


        // -----------------------------------------------------
        // BƯỚC 3: XỬ LÝ KẾT QUẢ ĐĂNG NHẬP
        // -----------------------------------------------------
        if ($user_data) // Nếu tìm thấy người dùng (đăng nhập thành công)
        {
            // Khởi tạo Session
            $_SESSION['username'] = $user_data['username']; 
            $_SESSION['id-user'] = $user_data['id'];
            $_SESSION['user_role'] = $user_data['role']; 

            // Kiểm tra Vai trò (Role)
            if ($user_data['role'] == 1) 
            {
                // ADMIN/STAFF LOGIN: Chuyển hướng đến trang Admin/product-list.php
                header("location:../admin/product-list.php"); 
                exit();
            } 
            else 
            {
                // USER THƯỜNG LOGIN: Chuyển hướng đến trang chủ
                header("location:../index.php?ls=success");
                exit();
            }

        } else {
            // Đăng nhập thất bại
            $_SESSION['error'] = 'Tên đăng nhập hoặc mật khẩu không hợp lệ!';
            
            header("location:../user/login.php?error=wrong");
            exit();
        }
    }
?>