# Website Quản Lý Bán Sữa (PHP + MySQL)

## Chức năng

- Quản lý thông tin hãng sữa (thêm, sửa, xóa, tìm kiếm).
- Quản lý thông tin khách hàng (thêm, sửa, xóa, tìm kiếm).
- Quản lý danh mục sữa (thêm, sửa, xóa, tìm kiếm, liên kết hãng sữa).

## Cấu trúc dự án

```
quan-li-ban-hang/
├── index.php                 # Trang chủ của hệ thống
├── database.sql              # File SQL để tạo cơ sở dữ liệu
├── README.md                 # Tài liệu hướng dẫn
├── .editorconfig             # Cấu hình editor (EditorConfig)
├── assets/
│   └── style.css             # File CSS tùy chỉnh cho giao diện
├── config/
│   ├── config.php            # Các hằng số cấu hình (BASE_URL, ...)
│   └── database.php          # Kết nối cơ sở dữ liệu (PDO)
├── includes/
│   ├── header.php            # Header chung cho tất cả trang
│   ├── footer.php            # Footer chung cho tất cả trang
│   └── pagination.php        # Class xử lý phân trang
├── modules/
│   ├── hang-sua/
│   │   └── index.php         # Trang quản lý hãng sữa
│   ├── khach-hang/
│   │   └── index.php         # Trang quản lý khách hàng
│   └── sua/
│       ├── index.php         # Trang quản lý sữa
│       └── view.php          # Trang xem chi tiết sữa
├── migrations/
│   └── 001_add_image_to_sua.sql  # File migration để thêm cột hình ảnh cho sữa
└── uploads/
    └── sua/                  # Thư mục lưu trữ hình ảnh sản phẩm sữa
```

### Mô tả chi tiết các thư mục:

- **`index.php`**: Trang chủ của hệ thống, hiển thị 3 thẻ tính năng chính (Hãng sữa, Khách hàng, Sữa).
- **`config/`**: Chứa các file cấu hình hệ thống (kết nối database, hằng số...).
- **`includes/`**: Chứa các file được include chung (header, footer, pagination).
- **`modules/`**: Chứa các module chức năng chính:
  - `hang-sua/`: Quản lý thông tin hãng sữa
  - `khach-hang/`: Quản lý thông tin khách hàng
  - `sua/`: Quản lý danh mục sữa với trang chi tiết
- **`assets/`**: Chứa các file tĩnh (CSS tùy chỉnh).
- **`uploads/`**: Chứa các file được người dùng upload (hình ảnh sản phẩm sữa).
- **`migrations/`**: Chứa các file migration để cập nhật cơ sở dữ liệu.
- **`database.sql`**: File SQL cơ bản để tạo các bảng và dữ liệu mẫu.

## Mô tả trang chủ (Trang index - `index.php`)

- Hiển thị giao diện chính của hệ thống với tiêu đề "Hệ thống quản lý bán sữa".
- Cung cấp mô tả tổng quan về chức năng: quản lý thông tin hãng sữa, khách hàng và danh mục sữa trên một giao diện đơn giản, dễ sử dụng.
- Hiển thị 3 thẻ tính năng chính:
  - **Hãng sữa**: Cho phép thêm, sửa, xóa và tìm kiếm thông tin các hãng sữa.
  - **Khách hàng**: Quản lý hồ sơ khách hàng để phục vụ bán hàng và chăm sóc.
  - **Sữa**: Quản lý danh mục sữa theo hãng, giá bán và thông tin sản phẩm.
- Mỗi thẻ là một liên kết trực tiếp đến các module tương ứng, giúp người dùng dễ dàng truy cập các chức năng chính.
- Thiết kế responsive với hero section bắt mắt và giao diện thân thiện trên cả máy tính và thiết bị di động.

## Mô tả trang hãng sữa (`modules/hang-sua/index.php`)

- Hiển thị danh sách hãng sữa theo dạng bảng (desktop) và dạng thẻ (mobile).
- Hỗ trợ thêm mới hãng sữa với các thông tin: mã hãng, tên hãng, địa chỉ, điện thoại, email.
- Khi thêm mới, nếu để trống mã hãng thì hệ thống tự sinh mã theo định dạng `HS0001`, `HS0002`, ... và kiểm tra trùng trước khi lưu.
- Hỗ trợ cập nhật thông tin hãng sữa; khi cập nhật bắt buộc có mã hãng và không cho phép trùng mã với bản ghi khác.
- Hỗ trợ xóa hãng sữa; nếu hãng đang được liên kết với sản phẩm sữa thì chặn xóa và hiển thị thông báo lỗi.
- Hỗ trợ tìm kiếm theo tên hãng, số điện thoại hoặc email.
- Có phân trang danh sách để dễ theo dõi khi dữ liệu lớn.
- Hiển thị thông báo trạng thái sau thao tác (thêm, sửa, xóa thành công hoặc lỗi dữ liệu).
- Tối ưu trải nghiệm mobile: nút mở/đóng form thêm-sửa riêng trên màn hình nhỏ.

## Mô tả trang quản lý khách hàng (`modules/khach-hang/index.php`)

- Hiển thị danh sách khách hàng theo dạng bảng (desktop) và dạng thẻ (mobile).
- Hỗ trợ thêm mới khách hàng với các thông tin: mã khách hàng, họ tên, giới tính, ngày sinh, địa chỉ, điện thoại, email.
- Khi thêm mới, hệ thống tự động sinh mã khách hàng theo định dạng `KH0001`, `KH0002`, ... và kiểm tra trùng trước khi lưu.
- Hỗ trợ cập nhật thông tin khách hàng; yêu cầu bắt buộc phải nhập họ tên.
- Hỗ trợ xóa khách hàng khỏi danh sách.
- Hỗ trợ tìm kiếm theo họ tên, số điện thoại hoặc email.
- Có phân trang danh sách để dễ theo dõi khi dữ liệu lớn.
- Giới tính có 3 lựa chọn: Nam, Nữ, Khác (mặc định là Khác).
- Ngày sinh và các trường tùy chọn khác có thể để trống.
- Hiển thị thông báo trạng thái sau thao tác (thêm, cập nhật, xóa thành công hoặc lỗi dữ liệu).
- Tối ưu trải nghiệm mobile: nút mở/đóng form thêm-sửa riêng trên màn hình nhỏ.

## Mô tả trang quản lý sữa (`modules/sua/index.php`)

- Hiển thị danh sách sữa theo dạng bảng (desktop) và dạng thẻ (mobile), kèm theo hình ảnh sản phẩm.
- Hỗ trợ thêm mới sản phẩm sữa với các thông tin: mã sữa, tên sữa, hãng sữa (liên kết bắt buộc), loại sữa, trọng lượng (gram), giá bán, hạn sử dụng, mô tả sản phẩm, hình ảnh.
- Khi thêm mới, nếu để trống mã sữa thì hệ thống tự động sinh mã theo định dạng `SUA0001`, `SUA0002`, ... và kiểm tra trùng trước khi lưu.
- Hỗ trợ cập nhật thông tin sữa; bắt buộc phải có tên sữa và hãng sữa.
- Hỗ trợ xóa sữa; khi xóa sẽ tự động xóa hình ảnh sản phẩm tương ứng.
- Hỗ trợ tìm kiếm theo tên sữa, tên hãng sữa hoặc loại sữa.
- Có phân trang danh sách để dễ theo dõi khi dữ liệu lớn.
- Hỗ trợ upload hình ảnh sản phẩm với các định dạng: JPEG, PNG, GIF, WebP; tối đa dung lượng 5MB.
- Trường hãng sữa là bắt buộc; phải tạo ít nhất một hãng sữa trước khi thêm sản phẩm sữa.
- Các trường: loại sữa, trọng lượng, hạn sử dụng, mô tả, hình ảnh là tùy chọn.
- Hiển thị thông báo trạng thái sau thao tác (thêm, cập nhật, xóa thành công; hoặc cảnh báo khi mã sữa trùng hoặc dữ liệu không hợp lệ).
- Tối ưu trải nghiệm mobile: nút mở/đóng form thêm-sửa riêng trên màn hình nhỏ.

## Mô tả trang chi tiết sữa (`modules/sua/view.php`)

- Hiển thị thông tin chi tiết đầy đủ của một sản phẩm sữa cụ thể.
- Bố cục hai cột: cột trái hiển thị hình ảnh sản phẩm, cột phải hiển thị thông tin chi tiết.
- **Hình ảnh sản phẩm**: Nếu có hình ảnh, hiển thị với kích thước tối đa 400px; nếu không có hình ảnh, hiển thị placeholder với biểu tượng hình ảnh.
- **Thông tin hiển thị**:
  - Tên sữa (tiêu đề lớn)
  - Mã sản phẩm
  - Hãng sữa
  - Loại sữa (nếu có)
  - Trọng lượng tính bằng gram (nếu có)
  - Đơn giá định dạng tiền tệ VND với dấu phân cách
  - Hạn sử dụng (nếu có)
  - Mô tả sản phẩm với hỗ trợ xuống dòng (nếu có)
- **Nút hành động**:
  - Nút "Quay lại" để trở về danh sách sữa
  - Nút "Chỉnh sửa" để sửa thông tin sản phẩm
  - Nút "Xóa" để xóa sản phẩm (có xác nhận trước khi xóa)
- Thiết kế responsive: hiển thị tối ưu trên cả máy tính (hai cột) và thiết bị di động (một cột).
- Tự động chuyển hướng nếu ID sản phẩm không hợp lệ hoặc không tồn tại.

## Hướng dẫn chạy với XAMPP

1. Đặt project trong thư mục `htdocs` với tên `quan-li-ban-hang`.
2. Mở phpMyAdmin, tạo CSDL bằng file `database.sql`.
3. Kiểm tra thông tin kết nối trong `config/config.php`.
4. Khởi động Apache + MySQL trong XAMPP.
5. Truy cập: `http://localhost/quan-li-ban-hang/index.php`.

## Ghi chú

- Nếu đổi tên thư mục project, cập nhật `BASE_URL` trong `config/config.php`.
- Mật khẩu MySQL mặc định trong XAMPP thường để trống (`DB_PASS = ''`).
