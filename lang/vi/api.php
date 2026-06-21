<?php

return [

    'success' => 'Lấy dữ liệu thành công',

    'created' => 'Đã tạo',

    'updated' => 'Đã cập nhật',

    'deleted' => 'Đã xóa',

    'validation_invalid' => 'Dữ liệu gửi lên không hợp lệ.',

    'not_found' => 'Không tìm thấy tài nguyên.',

    'http_not_found' => 'Không tìm thấy.',

    'unauthenticated' => 'Chưa xác thực.',

    'forbidden' => 'Không có quyền truy cập.',

    'forbidden_action' => 'Hành động này không được phép.',

    'too_many_requests' => 'Quá nhiều yêu cầu.',

    'health' => [
        'ok' => 'Ứng dụng hoạt động bình thường.',
    ],

    'server_error' => 'Có lỗi xảy ra',

    'jwt_secret_missing' => 'JWT chưa được cấu hình. Chạy `php artisan jwt:secret` và đặt JWT_SECRET trong file .env.',

    'auth' => [
        'login_success' => 'Đăng nhập thành công',
        'invalid_credentials' => 'Email hoặc mật khẩu không đúng.',
        'logged_out' => 'Đã đăng xuất',
    ],

];
