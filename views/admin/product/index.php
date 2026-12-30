<h2>Quản lý sản phẩm</h2>
<p>Số lượng sản phẩm: <?= count($products) ?></p>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>SKU</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Trạng thái</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $item): ?>
                <tr>
                    <td><?= $item->id ?></td>
                    <td><?= htmlspecialchars($item->sku ?? "") ?></td>
                    <td><?= htmlspecialchars($item->name) ?></td>
                    <td><?= number_format($item->price, 0, ",", ".") ?> đ</td>
                    <td><?= $item->quantity ?></td>
                    <td><?= $item->status == 1 ? "Hoạt động" : "Ngừng hoạt động" ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
