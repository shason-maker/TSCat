<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h4 class="fw-bold mb-0">
        <i class="fa fa-shield-alt text-danger me-2"></i>Trang Quản Trị (Admin)
    </h4>
    <div class="btn-group btn-group-sm flex-wrap">
        <a href="<?= BASE_URL ?>admin" class="btn <?= ($controller === 'admin' && $action === 'index') ? 'btn-danger' : 'btn-outline-dark' ?>">
            <i class="fa fa-tachometer-alt me-1"></i>Tổng quan
        </a>
        <a href="<?= BASE_URL ?>admin/games" class="btn <?= ($controller === 'admin' && in_array($action, ['games', 'gameForm'])) ? 'btn-danger' : 'btn-outline-dark' ?>">
            <i class="fa fa-gamepad me-1"></i>Game
        </a>
        <a href="<?= BASE_URL ?>admin/translations" class="btn <?= ($controller === 'admin' && in_array($action, ['translations', 'translationForm'])) ? 'btn-danger' : 'btn-outline-dark' ?>">
            <i class="fa fa-language me-1"></i>Bản dịch
        </a>
        <a href="<?= BASE_URL ?>admin/orders" class="btn <?= ($controller === 'admin' && $action === 'orders') ? 'btn-danger' : 'btn-outline-dark' ?>">
            <i class="fa fa-shopping-bag me-1"></i>Đơn hàng
        </a>
        <a href="<?= BASE_URL ?>khach-hang" class="btn <?= ($controller === 'auth' && strpos($action, 'customer') === 0) ? 'btn-danger' : 'btn-outline-dark' ?>">
            <i class="fa fa-user-tag me-1"></i>Khách hàng
        </a>
        <a href="<?= BASE_URL ?>nguoi-dung" class="btn <?= ($controller === 'auth' && strpos($action, 'user') === 0) ? 'btn-danger' : 'btn-outline-dark' ?>">
            <i class="fa fa-users-cog me-1"></i>Người dùng
        </a>
    </div>
</div>
