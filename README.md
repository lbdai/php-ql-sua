# Website Quản Lý Bán Sữa (PHP + MySQL)

## Chức năng

- Quản lý thông tin hãng sữa (thêm, sửa, xóa, tìm kiếm).
- Quản lý thông tin khách hàng (thêm, sửa, xóa, tìm kiếm).
- Quản lý danh mục sữa (thêm, sửa, xóa, tìm kiếm, liên kết hãng sữa).

## Hướng dẫn chạy với XAMPP

1. Đặt project trong thư mục `htdocs` với tên `quan-li-ban-hang`.
2. Mở phpMyAdmin, tạo CSDL bằng file `database.sql`.
3. Kiểm tra thông tin kết nối trong `config/config.php`.
4. Khởi động Apache + MySQL trong XAMPP.
5. Truy cập: `http://localhost/quan-li-ban-hang/index.php`.

## Ghi chú

- Nếu đổi tên thư mục project, cập nhật `BASE_URL` trong `config/config.php`.
- Mật khẩu MySQL mặc định trong XAMPP thường để trống (`DB_PASS = ''`).
