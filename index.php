<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Đề kiểm tra PHP | Tiệm sách Mây</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div class="page">
    <header class="site-header">
      <a class="wordmark" href="index.php" aria-label="Tiệm sách Mây - trang chủ"><span class="wordmark-icon" aria-hidden="true">✳</span><span>TIỆM SÁCH <strong>MÂY</strong></span></a>
      <span class="header-meta">ĐỀ THỰC HÀNH PHP <span aria-hidden="true">/</span> 10 ĐIỂM</span>
    </header>

    <main>
      <section class="welcome" aria-labelledby="welcome-title">
        <div class="welcome-copy">
          <p class="kicker">MỘT GÓC SÁCH NHỎ</p>
          <h1 id="welcome-title">Sách hay cho<br /><em>mỗi ngày mới.</em></h1>
          <p>Khám phá sách theo chủ đề, kiểm tra số lượng còn lại và thêm đầu sách mới vào tiệm.</p>
          <a href="#noi-dung-de" class="text-link">Xem đề kiểm tra <span aria-hidden="true">↗</span></a>
        </div>
      </section>

      <section class="exam" id="noi-dung-de" aria-labelledby="exam-title">
        <div class="exam-heading">
          <div><p class="kicker">THỬ THÁCH LẬP TRÌNH</p><h2 id="exam-title">Nội dung đề kiểm tra Dãy 2</h2></div>
          <span class="score-total">Tổng 10 điểm</span>
        </div>
        <p class="exam-note">Sử dụng mảng <code>$data</code> trong <code>data/data.php</code>. <code>chu_de</code> là danh sách mã và tên chủ đề; <code>sach</code> là danh sách sách theo mã. Mỗi sách liên kết với một chủ đề qua <code>ma_chu_de</code>. Giữ nguyên nội dung đề khi làm bài.</p>
        <ol class="exam-grid">
          <li><span class="exam-number">01</span><h3>Menu chủ đề</h3><p>Tạo menu bên trái từ <code>$data['chu_de']</code>, mỗi chủ đề là một liên kết.</p><strong>3 điểm</strong></li>
          <li><span class="exam-number">02</span><h3>Duyệt sách theo chủ đề</h3><p>Mặc định hiển thị mọi sách trong <code>$data['sach']</code>. Khi chọn một chủ đề, chỉ hiển thị sách có <code>ma_chu_de</code> tương ứng. Mỗi sách cần có mã, tên, tác giả, giá và tình trạng còn/hết hàng dựa trên <code>so_luong</code>.</p><strong>3 điểm</strong></li>
          <li><span class="exam-number">03</span><h3>Thêm sách mới</h3><p>Xử lý biểu mẫu POST để thêm sách vào <code>$data['sach']</code> với mã sách làm khóa và hiển thị sách vừa thêm ngay trong lần tải trang đó. Tạo các lựa chọn chủ đề bằng PHP từ <code>$data['chu_de']</code>.</p><strong>3 điểm</strong></li>
          <li><span class="exam-number">04</span><h3>Kiểm tra dữ liệu</h3><p>Chỉ thêm khi mã sách chưa tồn tại trong <code>$data['sach']</code>, mã chủ đề có trong <code>$data['chu_de']</code>, tên và tác giả không rỗng, giá là số nguyên dương, số lượng là số nguyên không âm. Nếu sai, hiển thị thông báo lỗi.</p><strong>1 điểm</strong></li>
        </ol>
      </section>

      <section class="shop" aria-labelledby="shop-title">
        <div class="shop-heading"><div><p class="kicker">KHÔNG GIAN BÀI LÀM</p><h2 id="shop-title">Kệ sách của tiệm</h2></div><span class="sample-pill">GIAO DIỆN MẪU</span></div>
        <div class="shop-layout">
          <aside class="topic-menu" aria-labelledby="topic-title">
            <h3 id="topic-title">Chủ đề sách</h3>
            <nav aria-label="Danh mục chủ đề">
              <a class="current" href="#danh-sach-sach">Tất cả sách</a>
              <a href="#danh-sach-sach">Tiểu thuyết</a>
              <a href="#danh-sach-sach">Du ký</a>
              <a href="#danh-sach-sach">Khoa học</a>
              <a href="#danh-sach-sach">Thiếu nhi</a>
            </nav>
            <p>Menu mẫu cho câu 1 và câu 2.</p>
          </aside>

          <div class="catalog" id="danh-sach-sach">
            <div class="catalog-heading"><h3>Tất cả sách</h3><span>Mặc định khi chưa chọn chủ đề</span></div>
            <div class="book-grid">
              <article class="book-card"><img src="image/book-placeholder.svg" alt="Bìa minh họa Ngày gió trở về" /><div class="book-info"><span>TIỂU THUYẾT · B01</span><h4>Ngày gió trở về</h4><p>Bảo Ngân</p><div><strong>78.000 đ</strong><small class="in-stock">Còn 4 quyển</small></div></div></article>
              <article class="book-card"><img src="image/book-placeholder.svg" alt="Bìa minh họa Quán nhỏ cuối phố" /><div class="book-info"><span>TIỂU THUYẾT · B02</span><h4>Quán nhỏ cuối phố</h4><p>Đình Khôi</p><div><strong>95.000 đ</strong><small class="sold-out">Hết hàng</small></div></div></article>
              <article class="book-card"><img src="image/book-placeholder.svg" alt="Bìa minh họa Dọc miền nắng gió" /><div class="book-info"><span>DU KÝ · B03</span><h4>Dọc miền nắng gió</h4><p>Hồng Phúc</p><div><strong>125.000 đ</strong><small class="in-stock">Còn 3 quyển</small></div></div></article>
              <article class="book-card"><img src="image/book-placeholder.svg" alt="Bìa minh họa Con đường qua núi" /><div class="book-info"><span>DU KÝ · B04</span><h4>Con đường qua núi</h4><p>Hải Yến</p><div><strong>89.000 đ</strong><small class="in-stock">Còn 8 quyển</small></div></div></article>
              <article class="book-card"><img src="image/book-placeholder.svg" alt="Bìa minh họa Vũ trụ trong mắt em" /><div class="book-info"><span>KHOA HỌC · B05</span><h4>Vũ trụ trong mắt em</h4><p>Tuấn Minh</p><div><strong>165.000 đ</strong><small class="in-stock">Còn 2 quyển</small></div></div></article>
              <article class="book-card"><img src="image/book-placeholder.svg" alt="Bìa minh họa Bí mật của nước" /><div class="book-info"><span>KHOA HỌC · B06</span><h4>Bí mật của nước</h4><p>Quỳnh Chi</p><div><strong>72.000 đ</strong><small class="sold-out">Hết hàng</small></div></div></article>
              <article class="book-card"><img src="image/book-placeholder.svg" alt="Bìa minh họa Bạn thỏ và cơn mưa" /><div class="book-info"><span>THIẾU NHI · B07</span><h4>Bạn thỏ và cơn mưa</h4><p>Mộc Lan</p><div><strong>68.000 đ</strong><small class="in-stock">Còn 5 quyển</small></div></div></article>
              <article class="book-card"><img src="image/book-placeholder.svg" alt="Bìa minh họa Hộp màu kỳ diệu" /><div class="book-info"><span>THIẾU NHI · B08</span><h4>Hộp màu kỳ diệu</h4><p>An Khang</p><div><strong>112.000 đ</strong><small class="in-stock">Còn 1 quyển</small></div></div></article>
            </div>
          </div>

          <aside class="new-book" aria-labelledby="new-book-title">
            <p class="kicker">BIỂU MẪU CÂU 03</p>
            <h3 id="new-book-title">Thêm sách<br />vào tiệm</h3>
            <p>Nhập thông tin của đầu sách mới. Các lựa chọn chủ đề bên dưới là dữ liệu mẫu.</p>
            <form action="index.php" method="post">
              <label for="ma">Mã sách</label><input id="ma" name="ma" type="text" placeholder="Ví dụ: B09" required />
              <label for="ten">Tên sách</label><input id="ten" name="ten" type="text" placeholder="Nhập tên sách" required />
              <label for="tac_gia">Tác giả</label><input id="tac_gia" name="tac_gia" type="text" placeholder="Nhập tên tác giả" required />
              <label for="ma_chu_de">Chủ đề</label><select id="ma_chu_de" name="ma_chu_de" required><option value="">Chọn chủ đề</option><option value="TT">Tiểu thuyết</option><option value="DK">Du ký</option><option value="KH">Khoa học</option><option value="TN">Thiếu nhi</option></select>
              <div class="form-pair"><div><label for="gia">Giá (đ)</label><input id="gia" name="gia" type="number" min="1" step="1" placeholder="99000" required /></div><div><label for="so_luong">Số lượng</label><input id="so_luong" name="so_luong" type="number" min="0" step="1" placeholder="0" required /></div></div>
              <button type="submit">Thêm sách <span aria-hidden="true">↗</span></button>
            </form>
          </aside>
        </div>
      </section>
    </main>
    <footer class="site-footer"><strong>TIỆM SÁCH MÂY</strong><span>Đề kiểm tra lập trình PHP · 10 điểm</span></footer>
  </div>
</body>
</html>
