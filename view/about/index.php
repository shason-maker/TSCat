<!-- ===== TRANG GIỚI THIỆU ===== -->
<section class="about-page">
    <div class="container">
        <div class="row gx-3 gx-lg-5 gy-4 justify-content-center">

            <!-- Cột trái: logo -->
            <div class="col-10 col-sm-8 col-lg-4">
                <div class="about-logo">
                    <i class="fa fa-gamepad" aria-hidden="true"></i>
                    <span>RPGViệt</span>
                </div>
            </div>

            <!-- Cột phải: nội dung -->
            <div class="col-lg-6">
                <h1 class="about-title">CHƠI GAME <em>KHÔNG RÀO CẢN</em></h1>

                <p>Chúng tôi là nhóm mèo béo RPG, nơi dành cho những người yêu game RPG Maker và muốn thưởng thức
                trọn vẹn từng câu chuyện bằng tiếng mẹ đẻ.</p>

                <p>Nhiều tựa game indie rất hay chỉ có tiếng Nhật, tiếng Anh hoặc tiếng Trung. Người chơi
                phải vừa đoán nghĩa vừa tra từ điển, dễ bỏ lỡ lời thoại, gợi ý giải đố và cả những khoảnh
                khắc đáng nhớ nhất. Chúng tôi tin rằng không ai phải bỏ dở một trò chơi chỉ vì không hiểu
                ngôn ngữ của nó.</p>

                <p>Mong muốn của chúng tôi là chia sẻ trải nghiệm chơi game thoải mái, không còn lo lắng
                về rào cản ngôn ngữ. Bạn chỉ cần mở game lên, đắm mình vào thế giới bên trong và cảm nhận
                câu chuyện theo cách tự nhiên nhất.</p>

                <p>Với chúng tôi, Việt hóa không chỉ là chuyển chữ. Đó là giữ lại giọng điệu của nhân vật,
                không khí của câu chuyện và cảm xúc mà tác giả muốn gửi gắm, đồng thời chăm chút font chữ
                tiếng Việt và hỗ trợ chơi trên điện thoại qua JoiPlay.</p>

                <p>Dù bạn đã gắn bó với game nhập vai nhiều năm hay mới bắt đầu khám phá, hy vọng mỗi bản
                dịch tại đây sẽ mang đến cho bạn một hành trình thật vui.</p>

                <p>Cảm ơn bạn đã ghé thăm. Hãy cùng chúng tôi đưa thêm nhiều trò chơi hay đến gần hơn với
                người chơi Việt!</p>

                <div class="d-flex flex-wrap gap-3 my-4">
                    <a href="<?= BASE_URL ?>ban-dich" class="btn btn-danger px-5 py-3 fw-semibold">KHÁM PHÁ BẢN DỊCH</a>
                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to=kn6028444@gmail.com" target="_blank" rel="noopener" class="btn btn-outline-light px-5 py-3 fw-semibold">LIÊN HỆ</a>
                </div>

                <div class="about-stats">
                    <div><small>Game</small><strong><?= (int)$totalGames ?></strong></div>
                    <div><small>Bản dịch</small><strong><?= (int)$totalTranslations ?></strong></div>
                    <div><small>Engine hỗ trợ</small><strong><?= (int)$totalEngines ?></strong></div>
                </div>
            </div>

        </div>
    </div>
</section>
