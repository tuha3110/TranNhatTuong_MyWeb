<?php
$messages = [
    "created"       => ["success", "Thêm thương hiệu thành công."],
    "updated"       => ["success", "Cập nhật thương hiệu thành công."],
    "deleted"       => ["success", "Xóa thương hiệu thành công."],
    "delete_failed" => ["danger", "Không thể xóa thương hiệu."],
    "in_use"        => ["danger", "Không thể xóa thương hiệu đang chứa sản phẩm."],
    "not_found"     => ["danger", "Thương hiệu không tồn tại."],
    "load_failed"   => ["danger", "Không thể tải dữ liệu thương hiệu."],
];
$message = $messages[$_GET["mess"] ?? ""] ?? null;
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Quản lý thương hiệu</h2>
    <a href="index.php?page=brand&action=create" class="btn btn-primary">Thêm thương hiệu</a>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?= $message[0] ?>"><?= $message[1] ?></div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Tên thương hiệu</th>
                <th>Slug</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($brands as $brand): ?>
                <tr>
                    <td><?= $brand->id ?></td>
                    <td><?= htmlspecialchars($brand->name) ?></td>
                    <td><?= htmlspecialchars($brand->slug ?? "") ?></td>
                    <td><?= $brand->status == 1 ? "Hoạt động" : "Ngừng hoạt động" ?></td>
                    <td>
                        <a href="index.php?page=brand&action=edit&id=<?= $brand->id ?>"
                           class="btn btn-warning btn-sm">Sửa</a>
                        <form method="POST" action="index.php?page=brand&action=delete" class="d-inline"
                              onsubmit="return confirm('Bạn có muốn xóa thương hiệu này?')">
                            <input type="hidden" name="id" value="<?= $brand->id ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
