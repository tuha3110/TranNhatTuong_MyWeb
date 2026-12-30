<h2>Quản lý danh mục</h2>
<p>Số lượng danh mục: <?= count($categories) ?></p>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>
