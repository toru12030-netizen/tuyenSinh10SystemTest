# THUẬT TOÁN VÀ CƠ CHẾ XÉT TUYỂN VÀO LỚP 10

Hệ thống tích hợp thuật toán xét tuyển tự động dựa trên tổng điểm xét tuyển, thứ tự ưu tiên nguyện vọng ($NV_1, NV_2, NV_3$) và chỉ tiêu tuyển sinh của từng trường THPT ($C$).

## 1. Quy ước ký hiệu toán học
- $C$: Tổng chỉ tiêu tuyển sinh của trường THPT.
- $N_1, N_2, N_3$: Số lượng hồ sơ đăng ký hợp lệ theo thứ tự Nguyện vọng 1 ($NV_1$), Nguyện vọng 2 ($NV_2$), Nguyện vọng 3 ($NV_3$).
- $\text{round}()$: Hàm làm tròn thành số nguyên.

## 2. Chi tiết các trường hợp xét tuyển (Business Logic)

### Trường hợp 1: Nếu $NV_1$ đủ lượng học sinh ($N_1 \ge 0.5 \times C$)
- Hệ thống lấy đủ **50% chỉ tiêu** từ $NV_1$ (Số lượng lấy = $0.5 \times C$).
- Phần chỉ tiêu còn lại ($0.5 \times C$) chuyển sang xét $NV_2$ và $NV_3$:
  - **Xét $NV_2$** (30% chỉ tiêu gốc = $0.3 \times C$):
    - Nếu $N_2 \ge 0.3 \times C$: Lấy đủ $0.3 \times C$ học sinh từ $NV_2$.
    - Nếu $N_2 < 0.3 \times C$: Lấy toàn bộ số lượng thực tế từ $N_2$, phần thiếu $(0.3 \times C - N_2)$ sẽ dồn sang $NV_3$.
  - **Xét $NV_3$** (20% chỉ tiêu gốc + phần thiếu từ $NV_2$):
    - Chỉ tiêu phân bổ cho $NV_3$ = $0.2 \times C + \text{phần thiếu từ } NV_2$.
    - Hệ thống lấy từ $N_3$ từ cao xuống thấp cho đến khi đủ chỉ tiêu (hoặc lấy toàn bộ $N_3$ nếu không đủ).

### Trường hợp 2: Nếu $NV_1$ không đủ chỉ tiêu ($N_1 < 0.5 \times C$)
- Hệ thống lấy toàn bộ số lượng thực tế từ $NV_1$ ($N_1$).
- Tính số lượng chỉ tiêu còn thiếu ở $NV_1$:
  $$\Delta NV_1 = (0.5 \times C) - N_1$$
- Phần thiếu $\Delta NV_1$ này được phân bổ bù đắp vào $NV_2$ và $NV_3$ theo tỷ lệ tương ứng ban đầu ($NV_2$ chiếm 30%, $NV_3$ chiếm 20%, tức tỷ lệ phân chia giữa $NV_2$ và $NV_3$ là $\frac{30}{50} = 60\%$ và $\frac{20}{50} = 40\%$).
- **Xét $NV_2$**:
  - Chỉ tiêu thực tế dành cho $NV_2 = \text{round}(0.3 \times C + \Delta NV_1 \times 0.6)$.
  - So sánh với $N_2$: Nếu $N_2 \ge \text{Chỉ tiêu } NV_2$, lấy đủ; nếu $N_2 < \text{Chỉ tiêu } NV_2$, lấy toàn bộ và phần thiếu tiếp tục dồn sang $NV_3$.

### Trường hợp 3: Vét cạn và hoàn tất chỉ tiêu (Xét $NV_3$)
- Tổng chỉ tiêu dồn về $NV_3 = 0.2 \times C + \text{phần thiếu từ } NV_1 \text{ và } NV_2$.
- Hệ thống xét tuyển từ danh sách đăng ký $NV_3$ dựa trên điểm từ cao xuống thấp.
- Nếu $N_3$ đủ hoặc thừa: Hệ thống tuyển đủ 100% chỉ tiêu $C$ và dừng tuyển sinh.
- Nếu $N_3$ vẫn không đủ ($N_1 + N_2 + N_3 < C$):
  - Ghi nhận tổng chỉ tiêu còn trống: $\text{Chỉ tiêu trống} = C - (N_1 + N_2 + N_3)$.
  - Kích hoạt **Phương án Xét tuyển bổ sung** (mở rộng tuyển sinh hoặc hạ điểm chuẩn theo quy chế Sở GD&ĐT).

## Quy ước thực thi

- Xét lần lượt NV1 cho toàn bộ trường, sau đó NV2 và NV3; thí sinh chỉ trúng tuyển một nguyện vọng.
- Dùng chỉ tiêu diện thường còn hiệu lực của năm hiện tại. Không có chỉ tiêu hoặc chỉ tiêu bằng 0 thì không tuyển tự động.
- Với chỉ tiêu lẻ, làm tròn lên phần NV1 và NV2, đồng thời giới hạn theo số chỗ còn lại; NV3 nhận phần còn lại, bao gồm phần NV2 không dùng hết. Tổng số tuyển không vượt chỉ tiêu.
- Chỉ xét hồ sơ đã duyệt, có đăng ký dự thi và đủ điểm đã khớp của Toán, Văn, Anh. Khi bằng điểm, dùng mã thí sinh tăng dần để kết quả ổn định.
- Điểm chuẩn là điểm thấp nhất thực tế của từng nhóm được tuyển; không tạo điểm chuẩn giả cho nhóm không có thí sinh trúng tuyển.
- Kết quả xét tuyển chính thức và bổ sung phải được công bố bằng thao tác riêng trước khi thí sinh xác nhận nhập học.
