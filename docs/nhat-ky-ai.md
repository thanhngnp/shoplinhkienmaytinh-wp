## Thành viên 1: Nguyễn Hà Thanh Phong
| Mình hỏi gì | AI sai hoặc thiếu gì | Mình kiểm tra, sửa thế nào |
|---|---|---|
| Sửa banner, đăng nhập, dải hỗ trợ (Codex) | Sửa chồng nhiều lớp làm mất icon tìm kiếm, lỗi phần đăng nhập, lệch khoảng cách chữ | Chụp màn hình báo lỗi, yêu cầu khôi phục rồi kiểm tra lại trang chủ |
| Sửa giao diện trang chủ (Codex) | Mã JavaScript hiện thành chữ trên trang do thẻ script bị lồng nhau | Chụp màn hình gửi lại, yêu cầu bỏ thẻ lồng, mở lại trang thấy banner hiển thị |
| Chỉnh CSS hiển thị trên máy tính bảng và điện thoại (Claude) | Lần đầu viết sai tên lớp CSS (`.shophome` thay vì `.shop-home`) nên không có tác dụng; code sửa khoảng trắng và icon giỏ hàng chưa được thử trên web thật | Kiểm tra trực tiếp trên giao diện/điện thoại, báo lại khoảng trắng dưới 2 ô RAM/SSD và lỗi ẩn icon giỏ hàng để chỉnh lại CSS |

## Thành viên 2: Huỳnh Gia Bảo
| Mình hỏi gì | AI sai hoặc thiếu gì | Mình kiểm tra, sửa thế nào |
|---|---|---|
| Sửa lỗi giỏ hàng nhanh (Claude) | AI đưa ra mã sửa lỗi nhưng chưa đảm bảo chạy tốt trên website thật, thậm chí còn phát sinh lỗi mới | đưa mã lên website, kiểm tra, phát hiện lỗi rồi phản hồi cho AI sửa tiếp cho đến khi giỏ hàng hoạt động ổn định. |
| Kiểm tra nút tăng/giảm số lượng và xóa sản phẩm trong giỏ hàng (Claude) | AI trả lời chưa đầy đủ, chưa giải thích rõ giới hạn số lượng sản phẩm theo tồn kho và chưa kiểm tra hết các nút chức năng trong giỏ hàng | Trực tiếp thao tác với các nút tăng, giảm số lượng và xóa sản phẩm trong giỏ hàng. Đối chiếu số lượng sản phẩm với tồn kho thực tế (chỉ còn 2 sản phẩm) để kiểm tra chức năng giới hạn số lượng. Sau đó, kiểm tra lại giỏ hàng để đảm bảo sản phẩm được xóa hoàn toàn khi nhấn nút xóa |
| Kiểm tra dữ liệu giỏ hàng sau khi tải lại trang (Claude) | AI chưa hướng dẫn rõ cách kiểm tra dữ liệu giỏ hàng có được lưu lại hay không | Thêm, sửa hoặc xóa sản phẩm, sau đó tải lại trang và chuyển trang để kiểm tra dữ liệu giỏ hàng có còn chính xác không |

## Thành viên 3: Hà Hoàng Tú (MSSV: 126001394)
| Mình hỏi gì | AI sai hoặc thiếu gì | Mình kiểm tra, sửa thế nào |
|---|---|---|
| Gửi form liên hệ nhưng Gmail không nhận thư (Claude) | Ban đầu đoán do hosting, thực tế do plugin mail chưa được cấp quyền gửi qua Gmail | Chuyển sang Other SMTP, tạo mật khẩu ứng dụng, gửi thử lại và kiểm tra hộp thư đã nhận được mail |
| Chỉnh nút liên hệ Zalo/Facebook trên web (Claude) | Chỉ đưa gợi ý chung, chưa kiểm tra trực tiếp hiển thị nút trên giao diện thực tế | Mở website để kiểm tra, điều chỉnh vị trí và kích thước nút, sau đó tải lại trang để xác nhận nút hiển thị đúng |
| Kiểm tra tìm kiếm và bài viết liên quan trên blog (Claude) | Chưa xác nhận được khung bài liên quan đang lọc theo nội dung hay lấy bài mới nhất cùng chuyên mục | Thử gõ "RAM" vào ô Tìm bài viết và mở cuối bài xem khung Bài viết liên quan |
