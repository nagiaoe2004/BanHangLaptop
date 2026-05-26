# Website Bán Hàng Laptop

Dự án website thương mại điện tử chuyên cung cấp các dòng laptop và linh kiện máy tính. Hệ thống được xây dựng dựa trên nền tảng framework **Laravel**, kết hợp với cơ sở dữ liệu **MySQL** và máy chủ **XAMPP**.

## Cấu trúc thư mục và tập tin

Dự án tuân thủ mô hình kiến trúc MVC (Model-View-Controller) của Laravel. Dưới đây là giải thích chi tiết về các thư mục và tập tin quan trọng trong dự án:

### 1. Thư mục `app/` (Chứa logic cốt lõi của ứng dụng)
- **`app/Http/Controllers/`**: Chứa các file điều hướng xử lý yêu cầu (Controllers).
  - `Admin/`: Các controller dành riêng cho trang quản trị (quản lý người dùng, sản phẩm, đơn hàng).
  - `Front/`: Các controller xử lý giao diện hiển thị cho khách hàng (trang chủ, danh mục, chi tiết sản phẩm, giỏ hàng).
  - `Api/`: Các controller cung cấp API dữ liệu.
- **`app/Models/`**: Chứa các lớp Model đại diện cho các bảng trong cơ sở dữ liệu (Ví dụ: `User.php`, `Product.php`, `Order.php`). Định nghĩa các mối quan hệ (ORM) giữa các bảng.
- **`app/Services/`**: Chứa các Business Logic phức tạp, giúp Controller trở nên gọn gàng và dễ bảo trì.

### 2. Thư mục `database/` (Quản lý cơ sở dữ liệu)
- **`database/migrations/`**: Chứa các file script dùng để tạo và cấu hình các bảng trong CSDL. Giúp quản lý phiên bản của cấu trúc CSDL một cách đồng bộ.
- **`database/seeders/`**: Chứa các script để tự động tạo dữ liệu mẫu (sản phẩm, tài khoản admin, bài viết) phục vụ cho quá trình kiểm thử hệ thống.

### 3. Thư mục `resources/` (Chứa tài nguyên giao diện)
- **`resources/views/`**: Chứa toàn bộ các file giao diện (Blade templates) hiển thị ra trình duyệt.
  - `admin/`: Giao diện hệ thống quản trị.
  - `front/`: Giao diện khách hàng.
  - `layouts/`: Các bộ khung giao diện mẫu (header, footer chung).

### 4. Thư mục `public/` (Thư mục công khai)
- Nơi chứa điểm đầu vào của toàn bộ ứng dụng (`index.php`).
- Chứa các tài nguyên tĩnh như CSS, JavaScript, hình ảnh, font chữ (trong thư mục `css`, `js`, `images`).
- **`public/storage/`**: Là một symlink trỏ tới `storage/app/public/`, giúp hiển thị các hình ảnh do người dùng upload lên từ trang quản trị.

### 5. Thư mục `routes/` (Định tuyến)
- **`routes/web.php`**: Định nghĩa tất cả các đường dẫn (URL) cho giao diện web và admin.
- **`routes/api.php`**: Định nghĩa các đường dẫn cung cấp dữ liệu REST API (ví dụ trả về danh sách sản phẩm, tin tức dạng JSON).

### 6. Thư mục `storage/` (Lưu trữ nội bộ)
- **`storage/app/public/uploads/`**: Chứa toàn bộ hình ảnh sản phẩm, banner, biên lai... được upload thông qua hệ thống quản trị.

### 7. Các tập tin cấu hình quan trọng
- **`.env`**: File cấu hình môi trường toàn cục. Chứa các thông tin cực kỳ quan trọng như kết nối Database (`DB_DATABASE`, `DB_USERNAME`), thông tin cấu hình mail, hệ thống cache.
- **`composer.json`**: Tập tin khai báo và quản lý các thư viện, gói phụ thuộc (dependencies) của PHP mà dự án sử dụng.

---

## Hướng dẫn cài đặt và chạy dự án

1. **Khởi tạo cơ sở dữ liệu:**
   - Mở XAMPP (chạy Apache và MySQL).
   - Truy cập phpMyAdmin và tạo một database mới có tên là: `ban_hang_laptop`.

2. **Cấu hình môi trường:**
   - Đảm bảo file `.env` đã được cấu hình đúng thông tin database:
     ```env
     DB_CONNECTION=mysql
     DB_DATABASE=ban_hang_laptop
     DB_USERNAME=root
     DB_PASSWORD=
     ```

3. **Cài đặt thư viện và chuẩn bị dữ liệu:**
   - Mở Terminal/Command Prompt tại thư mục dự án và chạy lần lượt các lệnh sau:
     ```bash
     # Cập nhật các gói thư viện
     composer install
     
     # Tạo liên kết thư mục chứa ảnh
     php artisan storage:link
     
     # Chạy migrations để tạo bảng và seed dữ liệu mẫu
     php artisan migrate --seed
     ```

4. **Khởi chạy ứng dụng:**
   - Chạy server ảo của Laravel:
     ```bash
     php artisan serve
     ```
   - Trang web sẽ hoạt động tại địa chỉ: `http://127.0.0.1:8000`

---

## Tài khoản quản trị mẫu
Hệ thống cung cấp sẵn một số tài khoản quản trị theo vai trò (mật khẩu mặc định đều là `[tên-vai-trò]123`, ví dụ `admin123`):
- Admin tổng: `admin@mail.com`
- Quản lý: `manager@mail.com`
- Nhân viên bán hàng: `staff@mail.com`
- Kế toán: `accountant@mail.com`
- Kỹ thuật: `technician@mail.com`
