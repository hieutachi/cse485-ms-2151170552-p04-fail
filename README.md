# CSE485 MiniShop — P04 fail fixture

Bài thử autograder chạy được nhưng cố ý không lưu update và không xử lý tên trùng.

1. Import `schema.sql` bằng phpMyAdmin hoặc `mysql -u root < schema.sql`.
2. Kiểm tra cấu hình XAMPP trong `config.php`.
3. Chạy `php -S localhost:8000` và mở `/list.php`.
4. Kiểm tra seed: `SELECT COUNT(*) FROM categories;`.
