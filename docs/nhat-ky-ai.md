## Thành viên 1: Nguyễn Hà Thanh Phong
| Mình hỏi gì | AI sai hoặc thiếu gì | Mình kiểm tra, sửa thế nào |
|---|---|---|
| Sửa banner, đăng nhập, dải hỗ trợ (Codex) | Sửa chồng nhiều lớp làm mất icon tìm kiếm, lỗi phần đăng nhập, lệch khoảng cách chữ | Chụp màn hình báo lỗi, yêu cầu khôi phục rồi kiểm tra lại trang chủ |
| Sửa giao diện trang chủ (Codex) | Mã JavaScript hiện thành chữ trên trang do thẻ script bị lồng nhau | Chụp màn hình gửi lại, yêu cầu bỏ thẻ lồng, mở lại trang thấy banner hiển thị |
| Chỉnh CSS hiển thị trên máy tính bảng và điện thoại (Claude) | Lần đầu viết sai tên lớp CSS (`.shophome` thay vì `.shop-home`) nên không có tác dụng; code sửa khoảng trắng và icon giỏ hàng chưa được thử trên web thật | Kiểm tra trực tiếp trên giao diện/điện thoại, báo lại khoảng trắng dưới 2 ô RAM/SSD và lỗi ẩn icon giỏ hàng để chỉnh lại CSS |

## Thành viên 2: Huỳnh Gia Bảo
| Mình hỏi gì | AI sai hoặc thiếu gì | Mình kiểm tra, sửa thế nào |
|---|---|---|
| Sửa giỏ hàng xem nhanh bị đơ, cập nhật lặp (Claude) | Đoạn mã cập nhật lặp làm giỏ nhanh bị lag hoặc đơ khi mở | Mở kiểm tra trực tiếp trên giỏ nhanh, báo lại hiện tượng để sửa và tải lại trang kiểm tra |
| Kiểm tra nút tăng/giảm số lượng và xóa sản phẩm trong giỏ hàng (Claude) | AI trả lời chưa đầy đủ, chưa giải thích rõ giới hạn số lượng sản phẩm theo tồn kho và chưa kiểm tra hết các nút chức năng trong giỏ hàng | Trực tiếp thao tác với các nút tăng, giảm số lượng và xóa sản phẩm trong giỏ hàng. Đối chiếu số lượng sản phẩm với tồn kho thực tế (chỉ còn 2 sản phẩm) để kiểm tra chức năng giới hạn số lượng. Sau đó, kiểm tra lại giỏ hàng để đảm bảo sản phẩm được xóa hoàn toàn khi nhấn nút xóa |
| Sửa lỗi giỏ hàng nhanh (Claude) | Các bản sửa chưa chạy thử trên web thật; bản v2/v3 gây tắt-bật khung lặp, thêm chữ "Demo" vào tên sản phẩm hoặc tranh vẽ lại giỏ với mã cũ | Dán mã mới, kiểm tra trên web thật, báo lại hiện tượng để nâng bản sửa cho đến khi giỏ hàng hoạt động ổn (xác nhận nút `+` bị mờ là do tồn kho chỉ còn 2) |

## Thành viên 3: Hà Hoàng Tú (MSSV: 126001394)
| Mình hỏi gì | AI sai hoặc thiếu gì | Mình kiểm tra, sửa thế nào |
|---|---|---|
| Gửi form liên hệ nhưng Gmail không nhận thư (Claude) | Ban đầu đoán do hosting, thực tế do plugin mail chưa được cấp quyền gửi qua Gmail | Chuyển sang Other SMTP, tạo mật khẩu ứng dụng, gửi thử lại và kiểm tra hộp thư đã nhận được mail |
| Chỉnh nút liên hệ Zalo/Facebook trên web (Claude) | Chỉ đưa gợi ý chung, chưa kiểm tra trực tiếp hiển thị nút trên giao diện thực tế | Vào kiểm tra trực tiếp trên trang web, chỉnh lại thông số nút và tải lại trang xác nhận |
| Kiểm tra tìm kiếm và bài viết liên quan trên blog (Claude) | Chưa xác nhận được khung bài liên quan đang lọc theo nội dung hay lấy bài mới nhất cùng chuyên mục | Thử gõ "RAM" vào ô Tìm bài viết và mở cuối bài xem khung Bài viết liên quan |
