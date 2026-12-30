# MyShop - Website bán hàng (PHP & MySQL, MVC)

## Chức năng khu vực Admin
- Trang tổng quan
- Danh mục, thương hiệu, người dùng: xem, thêm, sửa, xóa
- Sản phẩm: xem danh sách

## Cài đặt
1. Chép project vào `C:\xampp\htdocs`.
2. Bật Apache và MySQL.
3. Tạo CSDL `myshop` (utf8mb4_unicode_ci), import `database/myshop.sql`.
4. Kiểm tra thông tin kết nối trong `config/DatabasePDO.php`.
5. Mở `http://localhost/<tên-thư-mục>/admin/`.

## Cấu trúc
`admin/` điểm vào, `controllers/`, `models/`, `dao/`, `views/`, `config/`, `assets/`, `database/`

## Lưu ý
Chưa có đăng nhập, phân quyền và upload ảnh (Lab 07). Chỉ chạy trên localhost.
